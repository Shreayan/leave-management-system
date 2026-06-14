<?php

namespace App\Services;

use App\Exceptions\BusinessException;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\LeaveTransaction;
use App\Models\LeaveType;
use App\Models\User;
use App\Utils\WorkingDays;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class LeaveRequestService
{
    /**
     * Submit a new leave request for an employee.
     *
     * days_count is ALWAYS computed server-side via WorkingDays::calculate();
     * nothing the caller passes is trusted. Pending requests lock balance, so
     * the balance check subtracts days already requested-but-undecided.
     *
     * Throws:
     *  - BusinessException EMP_NOT_FOUND (404)        — employee does not exist.
     *  - BusinessException EMP_INACTIVE (400)         — employee is deactivated.
     *  - BusinessException LEAVE_TYPE_NOT_FOUND (404) — leave type missing or inactive.
     *  - BusinessException NO_WORKING_DAYS (400)      — range contains only weekends.
     *  - BusinessException DATE_IN_PAST (400)         — start date before today.
     *  - BusinessException OVERLAP (409)              — clashes with a PENDING/APPROVED request.
     *  - BusinessException INSUFFICIENT_BALANCE (409) — not enough available balance.
     */
    public function submit(int $employeeId, int $leaveTypeId, Carbon $startDate, Carbon $endDate, ?string $reason): LeaveRequest
    {
        $employee = Employee::find($employeeId);
        if (! $employee) {
            throw new BusinessException('Employee not found', 'EMP_NOT_FOUND', 404);
        }
        if (! $employee->is_active) {
            throw new BusinessException('Employee is inactive', 'EMP_INACTIVE', 400);
        }

        $leaveType = LeaveType::where('id', $leaveTypeId)->where('is_active', true)->first();
        if (! $leaveType) {
            throw new BusinessException('Leave type not found', 'LEAVE_TYPE_NOT_FOUND', 404);
        }

        $days = WorkingDays::calculate($startDate, $endDate);
        if ($days === 0) {
            throw new BusinessException('Selected date range contains no working days', 'NO_WORKING_DAYS', 400);
        }

        if ($startDate->copy()->startOfDay()->lt(now()->startOfDay())) {
            throw new BusinessException('Start date cannot be in the past', 'DATE_IN_PAST', 400);
        }

        // Two ranges overlap iff each starts before the other ends.
        $overlaps = LeaveRequest::where('employee_id', $employeeId)
            ->whereIn('status', ['PENDING', 'APPROVED'])
            ->where('start_date', '<=', $endDate->toDateString())
            ->where('end_date', '>=', $startDate->toDateString())
            ->exists();
        if ($overlaps) {
            throw new BusinessException('Leave request overlaps with an existing request', 'OVERLAP', 409);
        }

        // Balance only applies to allocating types (e.g. Unpaid with allocation 0 is uncapped).
        if ($leaveType->annual_allocation > 0 && $days > $this->availableBalance($employeeId, $leaveTypeId)) {
            throw new BusinessException('Insufficient leave balance', 'INSUFFICIENT_BALANCE', 409);
        }

        return LeaveRequest::create([
            'employee_id'   => $employeeId,
            'leave_type_id' => $leaveTypeId,
            'start_date'    => $startDate->toDateString(),
            'end_date'      => $endDate->toDateString(),
            'days_count'    => $days,
            'reason'        => $reason,
            'status'        => 'PENDING',
            'created_at'    => now(),
        ]);
    }

    /**
     * Approve a pending request and write the DEDUCTION ledger row.
     *
     * Runs entirely inside a transaction with the request row locked
     * (lockForUpdate) so two managers approving simultaneously cannot both
     * succeed — the second sees status != PENDING and gets NOT_PENDING.
     * Balance is re-verified inside the lock because it may have changed
     * since submission.
     *
     * Throws:
     *  - BusinessException NOT_FOUND (404)             — request id does not exist.
     *  - BusinessException NOT_PENDING (409)           — already decided/cancelled.
     *  - BusinessException SELF_APPROVAL (403)         — manager approving their own request.
     *  - BusinessException INSUFFICIENT_BALANCE (409)  — balance no longer sufficient.
     */
    public function approve(int $requestId, User $decidingManager): LeaveRequest
    {
        return DB::transaction(function () use ($requestId, $decidingManager) {
            $request = LeaveRequest::lockForUpdate()->find($requestId);

            if (! $request) {
                throw new BusinessException('Request not found', 'NOT_FOUND', 404);
            }

            if ($request->status !== 'PENDING') {
                throw new BusinessException('Request is no longer pending', 'NOT_PENDING', 409);
            }

            if ($decidingManager->employee_id === $request->employee_id) {
                throw new BusinessException('A manager cannot approve their own request', 'SELF_APPROVAL', 403);
            }

            // Re-check balance inside the lock. This request's own days are still
            // counted as "pending lock", so exclude it — otherwise a request that
            // exactly consumes the remaining balance could never be approved.
            $leaveType = LeaveType::find($request->leave_type_id);
            if ($leaveType->annual_allocation > 0) {
                $available = $this->availableBalance($request->employee_id, $request->leave_type_id, excludeRequestId: $request->id);
                if ($request->days_count > $available) {
                    throw new BusinessException('Insufficient leave balance', 'INSUFFICIENT_BALANCE', 409);
                }
            }

            $request->update([
                'status'     => 'APPROVED',
                'decided_by' => $decidingManager->id,
                'decided_at' => now(),
            ]);

            // The deduction that actually consumes balance — approval without this
            // row would leave the ledger (the source of truth) unchanged.
            LeaveTransaction::create([
                'employee_id'      => $request->employee_id,
                'leave_type_id'    => $request->leave_type_id,
                'leave_request_id' => $request->id,
                'delta'            => -$request->days_count,
                'txn_type'         => 'DEDUCTION',
                'note'             => 'Approved leave #' . $request->id,
                'created_at'       => now(),
            ]);

            return $request;
        });
    }

    /**
     * Reject a pending request with a mandatory comment. Single write, so no
     * transaction; no ledger row because balance was never deducted.
     *
     * Throws:
     *  - BusinessException COMMENT_REQUIRED (400) — empty/whitespace comment.
     *  - BusinessException NOT_FOUND (404)        — request id does not exist.
     *  - BusinessException NOT_PENDING (409)      — already decided/cancelled.
     *  - BusinessException SELF_APPROVAL (403)    — manager rejecting their own request.
     */
    public function reject(int $requestId, User $decidingManager, string $comment): LeaveRequest
    {
        if (trim($comment) === '') {
            throw new BusinessException('Rejection comment is required', 'COMMENT_REQUIRED', 400);
        }

        $request = LeaveRequest::find($requestId);

        if (! $request) {
            throw new BusinessException('Request not found', 'NOT_FOUND', 404);
        }

        if ($request->status !== 'PENDING') {
            throw new BusinessException('Request is no longer pending', 'NOT_PENDING', 409);
        }

        if ($decidingManager->employee_id === $request->employee_id) {
            throw new BusinessException('A manager cannot approve their own request', 'SELF_APPROVAL', 403);
        }

        $request->update([
            'status'           => 'REJECTED',
            'decided_by'       => $decidingManager->id,
            'decided_at'       => now(),
            'decision_comment' => $comment,
        ]);

        return $request;
    }

    /**
     * Cancel the employee's own pending request. No ledger row: a pending
     * request never deducted balance, so there is nothing to restore.
     *
     * Throws:
     *  - BusinessException NOT_FOUND (404)   — request missing OR belongs to another
     *    employee (same code so we never reveal other employees' requests exist).
     *  - BusinessException NOT_PENDING (409) — request already decided.
     */
    public function cancel(int $requestId, int $requestingEmployeeId): LeaveRequest
    {
        $request = LeaveRequest::where('id', $requestId)
            ->where('employee_id', $requestingEmployeeId)
            ->first();

        if (! $request) {
            throw new BusinessException('Not found', 'NOT_FOUND', 404);
        }

        if ($request->status !== 'PENDING') {
            throw new BusinessException('Only pending requests can be cancelled', 'NOT_PENDING', 409);
        }

        $request->update(['status' => 'CANCELLED']);

        return $request;
    }

    /**
     * The employee's full request history, newest first, with leaveType and
     * decidedBy loaded. Optional filters: status, leave_type_id.
     * Throws nothing.
     */
    public function getHistory(int $employeeId, array $filters = []): Collection
    {
        return LeaveRequest::where('employee_id', $employeeId)
            ->with(['leaveType', 'decidedBy'])
            ->when(isset($filters['status']), fn ($q) => $q->where('status', $filters['status']))
            ->when(isset($filters['leave_type_id']), fn ($q) => $q->where('leave_type_id', $filters['leave_type_id']))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();
    }

    /**
     * All PENDING requests across the company, oldest first so the
     * longest-waiting request tops the manager's queue. Employee and
     * leaveType are eager-loaded. Throws nothing.
     */
    public function getPending(): Collection
    {
        return LeaveRequest::pending()
            ->with(['employee', 'leaveType'])
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();
    }

    /**
     * Per-leave-type balance summary for one employee, computed entirely in
     * SQL (no PHP loops):
     *   total_allocated = SUM of positive ledger deltas
     *   used            = |SUM of negative ledger deltas|
     *   pending_days    = SUM of days_count on PENDING requests (locked balance)
     *   available       = total_allocated - used - pending_days
     * One row per active leave type. Throws nothing.
     */
    public function getBalances(int $employeeId): Collection
    {
        return collect(DB::select(<<<'SQL'
            SELECT
                lt.id   AS leave_type_id,
                lt.code,
                lt.name,
                COALESCE(tx.allocated, 0) AS total_allocated,
                COALESCE(tx.used, 0)      AS used,
                COALESCE(pr.pending_days, 0) AS pending_days,
                COALESCE(tx.allocated, 0) - COALESCE(tx.used, 0) - COALESCE(pr.pending_days, 0) AS available
            FROM leave_types lt
            LEFT JOIN (
                SELECT leave_type_id,
                       SUM(CASE WHEN delta > 0 THEN delta ELSE 0 END)  AS allocated,
                       SUM(CASE WHEN delta < 0 THEN -delta ELSE 0 END) AS used
                FROM leave_transactions
                WHERE employee_id = ?
                GROUP BY leave_type_id
            ) tx ON tx.leave_type_id = lt.id
            LEFT JOIN (
                SELECT leave_type_id, SUM(days_count) AS pending_days
                FROM leave_requests
                WHERE employee_id = ? AND status = 'PENDING'
                GROUP BY leave_type_id
            ) pr ON pr.leave_type_id = lt.id
            WHERE lt.is_active = 1
            ORDER BY lt.id
            SQL, [$employeeId, $employeeId]));
    }

    /**
     * Available balance for one employee + leave type:
     * SUM(ledger deltas) minus days locked by PENDING requests of that type.
     * $excludeRequestId lets approve() skip the request being approved itself,
     * since its days are about to convert from "pending lock" to a real deduction.
     */
    private function availableBalance(int $employeeId, int $leaveTypeId, ?int $excludeRequestId = null): int
    {
        $ledger = (int) LeaveTransaction::where('employee_id', $employeeId)
            ->where('leave_type_id', $leaveTypeId)
            ->sum('delta');

        $pendingLocked = (int) LeaveRequest::where('employee_id', $employeeId)
            ->where('leave_type_id', $leaveTypeId)
            ->where('status', 'PENDING')
            ->when($excludeRequestId !== null, fn ($q) => $q->where('id', '!=', $excludeRequestId))
            ->sum('days_count');

        return $ledger - $pendingLocked;
    }
}
