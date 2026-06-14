@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Add Employee</h1>
            <p class="page-desc">A temporary password will be generated and shown once.</p>
        </div>
    </div>

    <div class="form-card">
        @if ($errors->any())
            <ul class="error-list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form method="POST" action="/manager/employees">
            @csrf
            <div class="field">
                <label for="employee_code">Employee Code</label>
                <input type="text" id="employee_code" name="employee_code" value="{{ old('employee_code') }}" required maxlength="20" class="input">
            </div>
            <div class="field">
                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name" value="{{ old('full_name') }}" required maxlength="100" class="input">
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required class="input">
            </div>
            <div class="field">
                <label for="department_id">Department</label>
                <select id="department_id" name="department_id" required class="input">
                    <option value="">— select —</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" @selected(old('department_id') == $department->id)>{{ $department->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="date_of_joining">Date of Joining</label>
                <input type="date" id="date_of_joining" name="date_of_joining" value="{{ old('date_of_joining') }}" required class="input">
            </div>
            <button type="submit" class="btn btn-primary btn-block">Create Employee</button>
        </form>
    </div>
@endsection
