@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">My Leave History</h1>
            <p class="page-desc">All your leave requests, newest first.</p>
        </div>
        <a href="/employee/leave/create" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
            Request leave
        </a>
    </div>

    <div class="panel">
        <table>
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Start</th>
                    <th>End</th>
                    <th class="num">Days</th>
                    <th>Reason</th>
                    <th>Status</th>
                    <th>Decided</th>
                    <th>Comment</th>
                    <th></th>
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
                        <td style="font-weight:500">{{ $req->leaveType->name }}</td>
                        <td class="td-muted mono">{{ $req->start_date->format('d M Y') }}</td>
                        <td class="td-muted mono">{{ $req->end_date->format('d M Y') }}</td>
                        <td class="num mono">{{ $req->days_count }}</td>
                        <td class="td-muted td-clip" title="{{ $req->reason }}">{{ $req->reason ?: '—' }}</td>
                        <td><span class="badge {{ $badge }}"><span class="b-dot"></span>{{ $req->status }}</span></td>
                        <td class="td-muted mono">{{ $req->decided_at?->format('d M Y') ?? '—' }}</td>
                        <td class="td-muted td-clip" title="{{ $req->decision_comment }}">
                            {{ $req->status === 'REJECTED' ? ($req->decision_comment ?: '—') : '—' }}
                        </td>
                        <td>
                            @if ($req->status === 'PENDING')
                                <form method="POST" action="/employee/leave/{{ $req->id }}/cancel"
                                      onsubmit="return confirm('Cancel this leave request?');">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm">Cancel</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="empty">No leave requests yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
