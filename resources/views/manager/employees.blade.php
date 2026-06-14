@extends('layouts.app')

@section('content')
    {{-- Temp password alert: shown exactly once after creating an employee —
         visually loud so the manager cannot miss it. --}}
    @if (session('temp_password'))
        <div id="temp-password-alert" class="alert-temp">
            <div>
                <div class="alert-title">⚠ Temporary password — share it with the employee now</div>
                <p>It will <strong>not be shown again</strong>:</p>
                <code>{{ session('temp_password') }}</code>
            </div>
            <button type="button" class="alert-close" aria-label="Dismiss"
                    onclick="document.getElementById('temp-password-alert').remove()">&times;</button>
        </div>
    @endif

    <div class="page-head">
        <div>
            <h1 class="page-title">Employees</h1>
            <p class="page-desc">All active employees.</p>
        </div>
        <a href="/manager/employees/create" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
            Add Employee
        </a>
    </div>

    <div class="panel">
        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Department</th>
                    <th>Date of Joining</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($employees as $employee)
                    <tr>
                        <td class="mono">{{ $employee->employee_code }}</td>
                        <td style="font-weight:500">{{ $employee->full_name }}</td>
                        <td class="td-muted">{{ $employee->email }}</td>
                        <td class="td-muted">{{ $employee->department->name }}</td>
                        <td class="td-muted mono">{{ $employee->date_of_joining->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty">No active employees.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
