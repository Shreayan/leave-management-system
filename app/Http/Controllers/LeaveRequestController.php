<?php

namespace App\Http\Controllers;

use App\Exceptions\BusinessException;
use App\Http\Requests\LeaveRequest\RejectLeaveRequest;
use App\Http\Requests\LeaveRequest\SubmitLeaveRequest;
use App\Services\LeaveRequestService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LeaveRequestController extends Controller
{
    public function __construct(private LeaveRequestService $leaveRequests)
    {
    }

    /**
     * POST /api/leave-requests — any authenticated employee submits for
     * themselves; employee_id always comes from the token, never the payload.
     */
    public function store(SubmitLeaveRequest $request): JsonResponse
    {
        try {
            $leaveRequest = $this->leaveRequests->submit(
                auth()->user()->employee_id,
                (int) $request->input('leave_type_id'),
                Carbon::createFromFormat('Y-m-d', $request->input('start_date')),
                Carbon::createFromFormat('Y-m-d', $request->input('end_date')),
                $request->input('reason'),
            );

            return response()->json($leaveRequest, 201);
        } catch (BusinessException $e) {
            return response()->json([
                'error' => ['code' => $e->errorCode, 'message' => $e->getMessage()],
            ], $e->httpStatus);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'error' => ['code' => 'NOT_FOUND', 'message' => 'Resource not found'],
            ], 404);
        }
    }

    /**
     * GET /api/leave-requests/mine — the caller's own history, newest first.
     * Optional ?status= and ?leave_type_id= filters.
     */
    public function mine(Request $request): JsonResponse
    {
        try {
            $history = $this->leaveRequests->getHistory(
                auth()->user()->employee_id,
                $request->only('status', 'leave_type_id'),
            );

            return response()->json($history, 200);
        } catch (BusinessException $e) {
            return response()->json([
                'error' => ['code' => $e->errorCode, 'message' => $e->getMessage()],
            ], $e->httpStatus);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'error' => ['code' => 'NOT_FOUND', 'message' => 'Resource not found'],
            ], 404);
        }
    }

    /**
     * GET /api/leave-requests/balances — the caller's per-type balance summary.
     */
    public function balances(): JsonResponse
    {
        try {
            return response()->json(
                $this->leaveRequests->getBalances(auth()->user()->employee_id),
                200,
            );
        } catch (BusinessException $e) {
            return response()->json([
                'error' => ['code' => $e->errorCode, 'message' => $e->getMessage()],
            ], $e->httpStatus);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'error' => ['code' => 'NOT_FOUND', 'message' => 'Resource not found'],
            ], 404);
        }
    }

    /**
     * POST /api/leave-requests/{id}/cancel — caller cancels their own pending
     * request; ownership is enforced by the service.
     */
    public function cancel(int $id): JsonResponse
    {
        try {
            $leaveRequest = $this->leaveRequests->cancel($id, auth()->user()->employee_id);

            return response()->json($leaveRequest, 200);
        } catch (BusinessException $e) {
            return response()->json([
                'error' => ['code' => $e->errorCode, 'message' => $e->getMessage()],
            ], $e->httpStatus);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'error' => ['code' => 'NOT_FOUND', 'message' => 'Resource not found'],
            ], 404);
        }
    }

    /**
     * GET /api/leave-requests — MANAGER only: pending queue, oldest first.
     */
    public function pending(): JsonResponse
    {
        try {
            return response()->json($this->leaveRequests->getPending(), 200);
        } catch (BusinessException $e) {
            return response()->json([
                'error' => ['code' => $e->errorCode, 'message' => $e->getMessage()],
            ], $e->httpStatus);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'error' => ['code' => 'NOT_FOUND', 'message' => 'Resource not found'],
            ], 404);
        }
    }

    /**
     * POST /api/leave-requests/{id}/approve — MANAGER only.
     */
    public function approve(int $id): JsonResponse
    {
        try {
            $leaveRequest = $this->leaveRequests->approve($id, auth()->user());

            return response()->json($leaveRequest, 200);
        } catch (BusinessException $e) {
            return response()->json([
                'error' => ['code' => $e->errorCode, 'message' => $e->getMessage()],
            ], $e->httpStatus);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'error' => ['code' => 'NOT_FOUND', 'message' => 'Resource not found'],
            ], 404);
        }
    }

    /**
     * POST /api/leave-requests/{id}/reject — MANAGER only, comment mandatory.
     */
    public function reject(int $id, RejectLeaveRequest $request): JsonResponse
    {
        try {
            $leaveRequest = $this->leaveRequests->reject($id, auth()->user(), $request->input('comment'));

            return response()->json($leaveRequest, 200);
        } catch (BusinessException $e) {
            return response()->json([
                'error' => ['code' => $e->errorCode, 'message' => $e->getMessage()],
            ], $e->httpStatus);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'error' => ['code' => 'NOT_FOUND', 'message' => 'Resource not found'],
            ], 404);
        }
    }
}
