@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Pending Leave Requests</h1>
            <p class="page-desc">Oldest first — rejections require a comment.</p>
        </div>
    </div>

    <div class="panel">
        <table>
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Department</th>
                    <th>Type</th>
                    <th>Start</th>
                    <th>End</th>
                    <th class="num">Days</th>
                    <th>Reason</th>
                    <th>Submitted</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($requests as $req)
                    <tr>
                        <td style="font-weight:500">{{ $req->employee->full_name }}</td>
                        <td class="td-muted">{{ $req->employee->department->name }}</td>
                        <td>{{ $req->leaveType->name }}</td>
                        <td class="td-muted mono">{{ $req->start_date->format('d M Y') }}</td>
                        <td class="td-muted mono">{{ $req->end_date->format('d M Y') }}</td>
                        <td class="num mono">{{ $req->days_count }}</td>
                        <td class="td-muted td-clip" title="{{ $req->reason }}">{{ $req->reason ?: '—' }}</td>
                        <td class="td-muted mono">{{ $req->created_at?->format('d M Y') }}</td>
                        <td>
                            <div class="actions-cell">
                                <form method="POST" action="/manager/leave/{{ $req->id }}/approve"
                                      onsubmit="return confirm('Approve this leave request?');">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">Approve</button>
                                </form>
                                <button type="button" class="btn btn-danger btn-sm"
                                        onclick="document.getElementById('reject-form-{{ $req->id }}').classList.toggle('hidden')">
                                    Reject
                                </button>
                            </div>
                            {{-- Inline reject form, hidden until the Reject button is clicked --}}
                            <form method="POST" action="/manager/leave/{{ $req->id }}/reject"
                                  id="reject-form-{{ $req->id }}" class="reject-inline hidden">
                                @csrf
                                <input type="text" name="comment" required minlength="5" maxlength="500"
                                       placeholder="Rejection comment (required)" class="input">
                                <button type="submit" class="btn btn-danger btn-sm">Confirm</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="empty">No pending requests. All caught up!</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
