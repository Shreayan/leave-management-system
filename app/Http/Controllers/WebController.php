<?php

namespace App\Http\Controllers;

use App\Exceptions\BusinessException;
use App\Models\Department;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\User;
use App\Services\AuthService;
use App\Services\DashboardService;
use App\Services\EmployeeService;
use App\Services\LeaveRequestService;
use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * Web UI controller. Calls the same services as the API directly (no HTTP
 * round-trips). The authenticated user lives in the session:
 *   auth_user  — ['employee_id', 'full_name', 'role', 'must_change_password']
 *   auth_token — the Sanctum token issued at login (kept for parity/debugging)
 */
class WebController extends Controller
{
    public function __construct(
        private AuthService $auth,
        private EmployeeService $employees,
        private LeaveRequestService $leaveRequests,
        private DashboardService $dashboard,
    ) {
    }

    // -----------------------------------------------------------------
    // Helpers
    // -----------------------------------------------------------------

    /** Resolve the Eloquent User for the session user (needed by services that take a User). */
    private function sessionUser(): User
    {
        return User::where('employee_id', session('auth_user.employee_id'))->firstOrFail();
    }

    /** The dashboard URL for the session user's role. */
    private function dashboardUrl(): string
    {
        return session('auth_user.role') === 'MANAGER' ? '/manager/dashboard' : '/employee/dashboard';
    }

    // -----------------------------------------------------------------
    // Auth
    // -----------------------------------------------------------------

    public function showLogin()
    {
        if (session()->has('auth_user')) {
            return redirect($this->dashboardUrl());
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        try {
            $result = $this->auth->login($request->input('email'), $request->input('password'));
        } catch (BusinessException $e) {
            return back()->withInput($request->only('email'))->with('error', $e->getMessage());
        }

        session([
            'auth_user' => [
                'employee_id'          => $result['employee_id'],
                'full_name'            => $result['full_name'],
                'role'                 => $result['role'],
                'must_change_password' => $result['must_change_password'],
            ],
            'auth_token' => $result['token'],
        ]);

        if ($result['must_change_password']) {
            return redirect('/change-password');
        }

        return redirect($this->dashboardUrl());
    }

    public function showChangePassword()
    {
        return view('auth.change-password');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'new_password'     => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        try {
            $this->auth->changePassword(
                $this->sessionUser(),
                $request->input('current_password'),
                $request->input('new_password'),
            );
        } catch (BusinessException $e) {
            return back()->with('error', $e->getMessage());
        }

        session(['auth_user.must_change_password' => false]);

        return redirect($this->dashboardUrl())->with('success', 'Password changed successfully.');
    }

    public function logout()
    {
        $this->auth->logout($this->sessionUser());
        session()->flush();

        return redirect('/login');
    }

    // -----------------------------------------------------------------
    // Employee pages
    // -----------------------------------------------------------------

    public function employeeDashboard()
    {
        $employeeId = session('auth_user.employee_id');

        return view('employee.dashboard', [
            'balances' => $this->leaveRequests->getBalances($employeeId),
            'recent'   => $this->leaveRequests->getHistory($employeeId)->take(5),
        ]);
    }

    public function showSubmitLeave()
    {
        return view('employee.submit-leave', [
            'leaveTypes' => LeaveType::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function submitLeave(Request $request)
    {
        $request->validate([
            'leave_type_id' => ['required', 'integer'],
            'start_date'    => ['required', 'date_format:Y-m-d'],
            'end_date'      => ['required', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'reason'        => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $this->leaveRequests->submit(
                session('auth_user.employee_id'),
                (int) $request->input('leave_type_id'),
                Carbon::createFromFormat('Y-m-d', $request->input('start_date')),
                Carbon::createFromFormat('Y-m-d', $request->input('end_date')),
                $request->input('reason'),
            );
        } catch (BusinessException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect('/employee/history')->with('success', 'Leave request submitted.');
    }

    public function employeeHistory()
    {
        return view('employee.history', [
            'requests' => $this->leaveRequests->getHistory(session('auth_user.employee_id')),
        ]);
    }

    public function cancelLeave(Request $request, int $id)
    {
        try {
            $this->leaveRequests->cancel($id, session('auth_user.employee_id'));
        } catch (BusinessException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Leave request cancelled.');
    }

    // -----------------------------------------------------------------
    // Manager pages
    // -----------------------------------------------------------------

    public function managerDashboard()
    {
        return view('manager.dashboard', ['summary' => $this->dashboard->getSummary()]);
    }

    public function pendingQueue()
    {
        $pending = $this->leaveRequests->getPending();
        $pending->loadMissing('employee.department');

        return view('manager.pending', ['requests' => $pending]);
    }

    public function approveLeave(Request $request, int $id)
    {
        try {
            $this->leaveRequests->approve($id, $this->sessionUser());
        } catch (BusinessException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Request approved.');
    }

    public function rejectLeave(Request $request, int $id)
    {
        $request->validate([
            'comment' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        try {
            $this->leaveRequests->reject($id, $this->sessionUser(), $request->input('comment'));
        } catch (BusinessException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Request rejected.');
    }

    public function employeeList()
    {
        return view('manager.employees', ['employees' => $this->employees->list()]);
    }

    public function showCreateEmployee()
    {
        return view('manager.create-employee', [
            'departments' => Department::orderBy('name')->get(),
        ]);
    }

    public function createEmployee(Request $request)
    {
        $request->validate([
            'employee_code'   => ['required', 'string', 'max:20'],
            'full_name'       => ['required', 'string', 'max:100'],
            'email'           => ['required', 'email'],
            'department_id'   => ['required', 'integer', 'exists:departments,id'],
            'date_of_joining' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
        ]);

        try {
            $result = $this->employees->create($request->only(
                'employee_code', 'full_name', 'email', 'department_id', 'date_of_joining',
            ));
        } catch (BusinessException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        // temp_password is flashed exactly once — the employees page shows it in
        // a prominent alert; after the next request it is gone for good.
        return redirect('/manager/employees')
            ->with('success', 'Employee ' . $result['employee']->full_name . ' created.')
            ->with('temp_password', $result['temp_password']);
    }

    public function managerHistory(Request $request)
    {
        // Company-wide history is a manager-only read; no dedicated service
        // method exists, so query the model directly with the same eager loads
        // the per-employee history uses.
        $requests = LeaveRequest::with(['employee', 'leaveType', 'decidedBy.employee'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return view('manager.history', [
            'requests' => $requests,
            'status'   => $request->input('status'),
        ]);
    }
}
