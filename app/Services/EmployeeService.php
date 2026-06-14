<?php

namespace App\Services;

use App\Exceptions\BusinessException;
use App\Models\Employee;
use App\Models\LeaveTransaction;
use App\Models\LeaveType;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class EmployeeService
{
    /**
     * Create an employee plus their login account and opening leave balance.
     *
     * In one transaction: inserts the employee, creates a user with a random
     * 10-char temp password (role EMPLOYEE, must_change_password = true), and
     * writes one ALLOCATION ledger row per active leave type with a positive
     * annual_allocation — the ledger IS the balance, so without these rows the
     * employee would start at zero.
     *
     * Returns ['employee' => Employee, 'temp_password' => string]. The plain
     * temp password is returned exactly once here and never stored.
     *
     * Throws:
     *  - BusinessException EMP_CODE_DUPLICATE (409) — employee_code already taken.
     *  - BusinessException EMP_EMAIL_DUPLICATE (409) — email already taken.
     */
    public function create(array $data): array
    {
        $tempPassword = Str::random(10);

        try {
            $employee = DB::transaction(function () use ($data, $tempPassword) {
                $employee = Employee::create([
                    'employee_code'   => $data['employee_code'],
                    'full_name'       => $data['full_name'],
                    'email'           => $data['email'],
                    'department_id'   => $data['department_id'],
                    'date_of_joining' => $data['date_of_joining'],
                    'is_active'       => true,
                ]);

                User::create([
                    'employee_id'          => $employee->id,
                    'email'                => $data['email'],
                    'password_hash'        => Hash::make($tempPassword),
                    'role'                 => 'EMPLOYEE',
                    'must_change_password' => true,
                    'is_active'            => true,
                ]);

                // Opening balance: the ledger is the single source of truth, so each
                // active allocating leave type gets one ALLOCATION row.
                $types = LeaveType::where('is_active', true)->where('annual_allocation', '>', 0)->get();
                foreach ($types as $type) {
                    LeaveTransaction::create([
                        'employee_id'      => $employee->id,
                        'leave_type_id'    => $type->id,
                        'leave_request_id' => null,
                        'delta'            => $type->annual_allocation,
                        'txn_type'         => 'ALLOCATION',
                        'note'             => 'Opening balance for ' . $type->name,
                        'created_at'       => now(),
                    ]);
                }

                return $employee;
            });
        } catch (QueryException $e) {
            // Distinguish which unique key collided. Match on the index names
            // (e.g. "for key 'employees_employee_code_unique'") rather than bare
            // column names — the exception message embeds the full SQL, which
            // contains every column name and would mis-match.
            $message = $e->getMessage();
            if (str_contains($message, 'employee_code_unique')) {
                throw new BusinessException('Employee code already exists', 'EMP_CODE_DUPLICATE', 409);
            }
            if (str_contains($message, 'email_unique')) {
                throw new BusinessException('Email already exists', 'EMP_EMAIL_DUPLICATE', 409);
            }
            throw $e;
        }

        return ['employee' => $employee, 'temp_password' => $tempPassword];
    }

    /**
     * List active employees with their department, optionally filtered by
     * department_id. Throws nothing.
     */
    public function list(array $filters = []): Collection
    {
        return Employee::active()
            ->with('department')
            ->when(isset($filters['department_id']), fn ($q) => $q->where('department_id', $filters['department_id']))
            ->orderBy('full_name')
            ->get();
    }

    /**
     * Fetch one employee with department loaded.
     *
     * Throws:
     *  - BusinessException EMP_NOT_FOUND (404) — no employee with that id.
     */
    public function getById(int $id): Employee
    {
        $employee = Employee::with('department')->find($id);

        if (! $employee) {
            throw new BusinessException('Employee not found', 'EMP_NOT_FOUND', 404);
        }

        return $employee;
    }

    /**
     * Soft-deactivate an employee and their login in one transaction
     * (is_active = false on both; nothing is ever hard-deleted).
     *
     * Throws:
     *  - BusinessException EMP_NOT_FOUND (404) — no employee with that id.
     */
    public function deactivate(int $id): void
    {
        $employee = $this->getById($id);

        DB::transaction(function () use ($employee) {
            $employee->update(['is_active' => false]);
            $employee->user?->update(['is_active' => false]);
        });
    }

    /**
     * Issue a fresh 10-char temp password for the employee's login and force a
     * change on next sign-in. Returns the plain temp password — shown once,
     * never stored.
     *
     * Throws:
     *  - BusinessException EMP_NOT_FOUND (404) — no employee, or employee has no login.
     */
    public function resetPassword(int $id): string
    {
        $employee = $this->getById($id);
        $user = $employee->user;

        if (! $user) {
            throw new BusinessException('Employee not found', 'EMP_NOT_FOUND', 404);
        }

        $tempPassword = Str::random(10);

        $user->update([
            'password_hash'        => Hash::make($tempPassword),
            'must_change_password' => true,
        ]);

        return $tempPassword;
    }
}
