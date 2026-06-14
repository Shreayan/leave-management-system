<?php

use App\Http\Controllers\WebController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes (Blade UI)
|--------------------------------------------------------------------------
| Middleware:
|   web.auth         — session must contain auth_user, else redirect /login
|   web.role:X       — session role must match, else redirect /login
*/

Route::get('/', fn () => redirect('/login'));

// ---- Public --------------------------------------------------------------
Route::get('/login', [WebController::class, 'showLogin']);
Route::post('/login', [WebController::class, 'login']);

// ---- Authenticated (any role) ---------------------------------------------
Route::middleware(['web.auth'])->group(function () {
    Route::post('/logout', [WebController::class, 'logout']);
    Route::get('/change-password', [WebController::class, 'showChangePassword']);
    Route::post('/change-password', [WebController::class, 'changePassword']);
});

// ---- Employee pages --------------------------------------------------------
Route::middleware(['web.auth', 'web.role:EMPLOYEE'])->group(function () {
    Route::get('/employee/dashboard', [WebController::class, 'employeeDashboard']);
    Route::get('/employee/leave/create', [WebController::class, 'showSubmitLeave']);
    Route::post('/employee/leave', [WebController::class, 'submitLeave']);
    Route::get('/employee/history', [WebController::class, 'employeeHistory']);
    Route::post('/employee/leave/{id}/cancel', [WebController::class, 'cancelLeave']);
});

// ---- Manager pages ----------------------------------------------------------
Route::middleware(['web.auth', 'web.role:MANAGER'])->group(function () {
    Route::get('/manager/dashboard', [WebController::class, 'managerDashboard']);
    Route::get('/manager/pending', [WebController::class, 'pendingQueue']);
    Route::post('/manager/leave/{id}/approve', [WebController::class, 'approveLeave']);
    Route::post('/manager/leave/{id}/reject', [WebController::class, 'rejectLeave']);
    Route::get('/manager/employees', [WebController::class, 'employeeList']);
    Route::get('/manager/employees/create', [WebController::class, 'showCreateEmployee']);
    Route::post('/manager/employees', [WebController::class, 'createEmployee']);
    Route::get('/manager/history', [WebController::class, 'managerHistory']);
});
