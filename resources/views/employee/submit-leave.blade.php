@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Submit Leave Request</h1>
            <p class="page-desc">Working days are calculated automatically — weekends are excluded.</p>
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

        <form method="POST" action="/employee/leave">
            @csrf
            <div class="field">
                <label for="leave_type_id">Leave Type</label>
                <select id="leave_type_id" name="leave_type_id" required class="input">
                    <option value="">— select —</option>
                    @foreach ($leaveTypes as $type)
                        <option value="{{ $type->id }}" @selected(old('leave_type_id') == $type->id)>{{ $type->name }}</option>
                    @endforeach
                </select>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
                <div class="field">
                    <label for="start_date">Start Date</label>
                    <input type="date" id="start_date" name="start_date" value="{{ old('start_date') }}" required class="input">
                </div>
                <div class="field">
                    <label for="end_date">End Date</label>
                    <input type="date" id="end_date" name="end_date" value="{{ old('end_date') }}" required class="input">
                </div>
            </div>
            <div class="field">
                <label for="reason">Reason</label>
                <textarea id="reason" name="reason" rows="3" maxlength="500" class="input">{{ old('reason') }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Submit Request</button>
        </form>
    </div>
@endsection
