@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Manager Dashboard</h1>
            <p class="page-desc">Company-wide leave activity at a glance.</p>
        </div>
        <a href="/manager/pending" class="btn btn-primary">Review pending requests</a>
    </div>

    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-top">
                <span class="type-dot" style="background:var(--accent)"></span>
                <span class="stat-label">Total Employees</span>
            </div>
            <div class="stat-value mono">{{ $summary['total_employees'] }}</div>
            <div class="stat-hint">Active staff on record</div>
        </div>
        <a href="/manager/pending" class="stat-card">
            <div class="stat-top">
                <span class="type-dot" style="background:var(--amber-dot)"></span>
                <span class="stat-label">Pending Requests</span>
            </div>
            <div class="stat-value mono">{{ $summary['pending_requests'] }}</div>
            <div class="stat-hint">Awaiting your decision →</div>
        </a>
        <div class="stat-card">
            <div class="stat-top">
                <span class="type-dot" style="background:var(--green-dot)"></span>
                <span class="stat-label">Approved Requests</span>
            </div>
            <div class="stat-value mono">{{ $summary['approved_requests'] }}</div>
            <div class="stat-hint">All time</div>
        </div>
        <div class="stat-card">
            <div class="stat-top">
                <span class="type-dot" style="background:var(--red-dot)"></span>
                <span class="stat-label">Rejected Requests</span>
            </div>
            <div class="stat-value mono">{{ $summary['rejected_requests'] }}</div>
            <div class="stat-hint">All time</div>
        </div>
        <div class="stat-card">
            <div class="stat-top">
                <span class="type-dot" style="background:var(--slate-dot)"></span>
                <span class="stat-label">Cancelled Requests</span>
            </div>
            <div class="stat-value mono">{{ $summary['cancelled_requests'] }}</div>
            <div class="stat-hint">Withdrawn by employees</div>
        </div>
        <div class="stat-card">
            <div class="stat-top">
                <span class="type-dot" style="background:var(--accent)"></span>
                <span class="stat-label">Requests This Month</span>
            </div>
            <div class="stat-value mono">{{ $summary['requests_this_month'] }}</div>
            <div class="stat-hint">Submitted in {{ now()->format('F Y') }}</div>
        </div>
    </div>
@endsection
