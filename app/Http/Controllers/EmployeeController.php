<?php

namespace App\Http\Controllers;

use App\Exceptions\BusinessException;
use App\Http\Requests\Employee\CreateEmployeeRequest;
use App\Services\EmployeeService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * All routes are MANAGER-only (auth.token + password.changed + role:MANAGER).
 */
class EmployeeController extends Controller
{
    public function __construct(private EmployeeService $employees)
    {
    }

    /**
     * POST /api/employees — create employee + login + opening leave allocations.
     *
     * IMPORTANT: this response is the ONLY place temp_password is ever returned.
     * It is never stored in plain text and cannot be retrieved again — the
     * manager must share it with the employee now (a reset generates a new one).
     */
    public function store(CreateEmployeeRequest $request): JsonResponse
    {
        try {
            $result = $this->employees->create($request->validated());

            return response()->json([
                'employee'      => $result['employee'],
                'temp_password' => $result['temp_password'],
            ], 201);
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
     * GET /api/employees — active employees, optional ?department_id= filter.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $filters = $request->only('department_id');

            return response()->json($this->employees->list($filters), 200);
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
     * GET /api/employees/{id} — one employee with department.
     */
    public function show(int $id): JsonResponse
    {
        try {
            return response()->json($this->employees->getById($id), 200);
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
     * POST /api/employees/{id}/deactivate — soft-deactivate employee + login.
     */
    public function deactivate(int $id): JsonResponse
    {
        try {
            $this->employees->deactivate($id);

            return response()->json(['message' => 'Employee deactivated'], 200);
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
     * POST /api/employees/{id}/reset-password — issue a fresh temp password
     * (returned once, never stored; forces change on next login).
     */
    public function resetPassword(int $id): JsonResponse
    {
        try {
            $tempPassword = $this->employees->resetPassword($id);

            return response()->json(['temp_password' => $tempPassword], 200);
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
