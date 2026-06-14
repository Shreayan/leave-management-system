@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Leave History — All Employees</h1>
            <p class="page-desc">Every leave request across the company, newest first.</p>
        </div>
    </div>

    {{-- Filter bar --}}
    <form method="GET" action="/manager/history" class="filter-bar">
        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status" class="input">
                <option value="">All</option>
                @foreach (['PENDING', 'APPROVED', 'REJECTED', 'CANCELLED'] as $option)
                    <option value="{{ $option }}" @selected($status === $option)>{{ ucfirst(strtolower($option)) }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Filter</button>
    </form>

    <div class="panel">
        <table>
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Type</th>
                    <th>Start</th>
                    <th>End</th>
                    <th class="num">Days</th>
                    <th>Status</th>
                    <th>Decided By</th>
                    <th>Decision Date</th>
                    <th>Comment</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($requests as $req)
                    @php
                        $badge = match ($req->status) {
                            'PENDING'  => 'pending',
                            'APPROVED' => 'approved',
                            'REJECTED' => 'rejected',
                            default    => 'default',
                        };
                    @endphp
                    <tr>
                        <td style="font-weight:500">{{ $req->employee->full_name }}</td>
                        <td>{{ $req->leaveType->name }}</td>
                        <td class="td-muted mono">{{ $req->start_date->format('d M Y') }}</td>
                        <td class="td-muted mono">{{ $req->end_date->format('d M Y') }}</td>
                        <td class="num mono">{{ $req->days_count }}</td>
                        <td><span class="badge {{ $badge }}"><span class="b-dot"></span>{{ $req->status }}</span></td>
                        <td class="td-muted">{{ $req->decidedBy?->employee?->full_name ?? '—' }}</td>
                        <td class="td-muted mono">{{ $req->decided_at?->format('d M Y') ?? '—' }}</td>
                        <td class="td-muted td-clip" title="{{ $req->decision_comment }}">{{ $req->decision_comment ?: '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="empty">No leave requests found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
