<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LeaveRequestController;
use Illuminate\Support\Facades\Route;


// ---- Tier 1: public ------------------------------------------------------
Route::post('/auth/login', [AuthController::class, 'login']);

// ---- Tier 2: authenticated, password change NOT yet required --------------
// change-password is deliberately outside password.changed — it is the
// endpoint that satisfies that middleware for first-login users.
Route::middleware(['auth.token'])->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::post('/auth/change-password', [AuthController::class, 'changePassword']);
});

// ---- Tier 3: any authenticated employee (self-service) --------------------
Route::middleware(['auth.token', 'password.changed'])->group(function () {
    Route::post('/leave-requests', [LeaveRequestController::class, 'store']);
    // Literal paths BEFORE any {id} routes: Laravel matches top-down, and a
    // /leave-requests/{id} route would otherwise swallow "mine"/"balances".
    Route::get('/leave-requests/mine', [LeaveRequestController::class, 'mine']);
    Route::get('/leave-requests/balances', [LeaveRequestController::class, 'balances']);
    Route::post('/leave-requests/{id}/cancel', [LeaveRequestController::class, 'cancel']);
});

// ---- Tier 4: manager-only (admin portal) -----------------------------------
Route::middleware(['auth.token', 'password.changed', 'role:MANAGER'])->group(function () {
    Route::post('/employees', [EmployeeController::class, 'store']);
    Route::get('/employees', [EmployeeController::class, 'index']);
    Route::get('/employees/{id}', [EmployeeController::class, 'show']);
    Route::post('/employees/{id}/deactivate', [EmployeeController::class, 'deactivate']);
    Route::post('/employees/{id}/reset-password', [EmployeeController::class, 'resetPassword']);

    Route::get('/leave-requests', [LeaveRequestController::class, 'pending']);
    Route::post('/leave-requests/{id}/approve', [LeaveRequestController::class, 'approve']);
    Route::post('/leave-requests/{id}/reject', [LeaveRequestController::class, 'reject']);

    Route::get('/dashboard', [DashboardController::class, 'summary']);
});
