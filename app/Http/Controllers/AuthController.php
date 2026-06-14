<?php

namespace App\Http\Controllers;

use App\Exceptions\BusinessException;
use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\AuthService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    public function __construct(private AuthService $auth)
    {
    }

    /**
     * POST /api/auth/login — public. Returns token + role + must_change_password
     * + employee identity on success.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $result = $this->auth->login($request->input('email'), $request->input('password'));

            return response()->json($result, 200);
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
     * POST /api/auth/logout — auth.token only. Revokes all of the user's tokens.
     */
    public function logout(): JsonResponse
    {
        try {
            $this->auth->logout(auth()->user());

            return response()->json(['message' => 'Logged out'], 200);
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
     * POST /api/auth/change-password — auth.token only. Deliberately NOT behind
     * password.changed: this is the endpoint that satisfies that middleware.
     */
    public function changePassword(ChangePasswordRequest $request): JsonResponse
    {
        try {
            $this->auth->changePassword(
                auth()->user(),
                $request->input('current_password'),
                $request->input('new_password'),
            );

            return response()->json(['message' => 'Password changed'], 200);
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
