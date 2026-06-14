@extends('layouts.app')

@section('content')
    {{--
    Modernized leave dashboard (Linear/Vercel style, data-dense).
    Styles are self-contained and scoped under .lyra so they won't collide
    with the rest of your app. Dark mode follows whichever hook your layout
    uses on <html>: [data-theme="dark"], the Tailwind ".dark" class, or the
    OS preference as a default. Wire your topbar toggle to one of those.
    --}}
    <link
        href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&family=Geist+Mono:wght@400;500;600&display=swap"
        rel="stylesheet">
    <style>
        .lyra {
            --bg: #f6f6f7;
            --surface: #fff;
            --surface-2: #fbfbfc;
            --surface-hover: #f7f7f8;
            --border: #e9e9ec;
            --border-strong: #dededf;
            --text: #18181b;
            --text-2: #65656d;
            --text-3: #9b9ba3;
            --accent: #5b5bd6;
            --accent-soft: #ecedfb;
            --accent-fg: #fff;
            --shadow: 0 1px 2px rgba(24, 24, 27, .04), 0 1px 3px rgba(24, 24, 27, .06);
            --meter-track: #ececef;
            --amber: #b25e09;
            --amber-soft: #fbf0dd;
            --amber-dot: #e08c1a;
            --green: #1a7f50;
            --green-soft: #e1f3e9;
            --green-dot: #29a266;
            --red: #c0392f;
            --red-soft: #fbe6e4;
            --red-dot: #e0564b;
            --slate: #5a5a63;
            --slate-soft: #ededf0;
            --slate-dot: #9b9ba3;
            font-family: "Geist", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: var(--text);
            -webkit-font-smoothing: antialiased;
            font-feature-settings: "cv01", "cv03", "ss01";
        }

        html[data-theme="dark"] .lyra,
        html.dark .lyra {
            --bg: #08080a;
            --surface: #101012;
            --surface-2: #141417;
            --surface-hover: #18181b;
            --border: rgba(255, 255, 255, .07);
            --border-strong: rgba(255, 255, 255, .12);
            --text: #f4f4f5;
            --text-2: #a0a0a8;
            --text-3: #65656d;
            --accent: #8989f0;
            --accent-soft: rgba(123, 123, 240, .13);
            --accent-fg: #0a0a0c;
            --shadow: 0 1px 2px rgba(0, 0, 0, .3);
            --meter-track: rgba(255, 255, 255, .08);
            --amber: #e9b872;
            --amber-soft: rgba(224, 140, 26, .13);
            --amber-dot: #e0a24a;
            --green: #5cc98e;
            --green-soft: rgba(41, 162, 102, .14);
            --green-dot: #34b877;
            --red: #f0938a;
            --red-soft: rgba(224, 86, 75, .14);
            --red-dot: #e8675c;
            --slate: #a0a0a8;
            --slate-soft: rgba(255, 255, 255, .07);
            --slate-dot: #65656d;
        }

        @media (prefers-color-scheme:dark) {
            html:not([data-theme="light"]):not(.light) .lyra {
                --bg: #08080a;
                --surface: #101012;
                --surface-2: #141417;
                --surface-hover: #18181b;
                --border: rgba(255, 255, 255, .07);
                --border-strong: rgba(255, 255, 255, .12);
                --text: #f4f4f5;
                --text-2: #a0a0a8;
                --text-3: #65656d;
                --accent: #8989f0;
                --accent-soft: rgba(123, 123, 240, .13);
                --accent-fg: #0a0a0c;
                --shadow: 0 1px 2px rgba(0, 0, 0, .3);
                --meter-track: rgba(255, 255, 255, .08);
                --amber: #e9b872;
                --amber-soft: rgba(224, 140, 26, .13);
                --amber-dot: #e0a24a;
                --green: #5cc98e;
                --green-soft: rgba(41, 162, 102, .14);
                --green-dot: #34b877;
                --red: #f0938a;
                --red-soft: rgba(224, 86, 75, .14);
                --red-dot: #e8675c;
                --slate: #a0a0a8;
                --slate-soft: rgba(255, 255, 255, .07);
                --slate-dot: #65656d;
            }
        }

        .lyra * {
            box-sizing: border-box;
        }

        .lyra .mono {
            font-family: "Geist Mono", ui-monospace, monospace;
            font-feature-settings: "tnum";
        }

        .lyra .page-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 24px;
        }

        .lyra .page-title {
            font-size: 21px;
            font-weight: 600;
            letter-spacing: -.02em;
            margin: 0;
        }

        .lyra .page-desc {
            font-size: 13.5px;
            color: var(--text-2);
            margin: 3px 0 0;
        }

        .lyra .btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 34px;
            padding: 0 14px;
            border-radius: 7px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            border: 1px solid transparent;
            text-decoration: none;
            transition: all .12s ease;
            white-space: nowrap;
        }

        .lyra .btn svg {
            width: 15px;
            height: 15px;
        }

        .lyra .btn-primary {
            background: var(--accent);
            color: var(--accent-fg);
        }

        .lyra .btn-primary:hover {
            filter: brightness(1.07);
        }

        .lyra .section-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 0 0 12px;
        }

        .lyra .section-title {
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
            letter-spacing: -.01em;
        }

        .lyra .section-meta {
            font-size: 12px;
            color: var(--text-3);
        }

        .lyra .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 30px;
        }

        .lyra .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 18px;
            box-shadow: var(--shadow);
            transition: border-color .15s ease;
        }

        .lyra .card:hover {
            border-color: var(--border-strong);
        }

        .lyra .card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 14px;
        }

        .lyra .card-type {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
        }

        .lyra .type-dot {
            width: 8px;
            height: 8px;
            border-radius: 3px;
            flex-shrink: 0;
        }

        .lyra .card-name {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-2);
            text-transform: uppercase;
            letter-spacing: .05em;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .lyra .card-tag {
            font-size: 11px;
            font-weight: 500;
            color: var(--text-3);
            white-space: nowrap;
        }

        .lyra .balance-row {
            display: flex;
            align-items: baseline;
            gap: 7px;
            margin-bottom: 14px;
        }

        .lyra .balance-num {
            font-size: 38px;
            font-weight: 600;
            letter-spacing: -.03em;
            line-height: 1;
        }

        .lyra .balance-unit {
            font-size: 12.5px;
            color: var(--text-2);
            font-weight: 500;
        }

        .lyra .meter {
            height: 7px;
            border-radius: 6px;
            background: var(--meter-track);
            overflow: hidden;
            display: flex;
            margin-bottom: 6px;
        }

        .lyra .meter-used {
            height: 100%;
        }

        .lyra .meter-pending {
            height: 100%;
            background-color: var(--accent-soft);
        }

        .lyra .meter-legend {
            display: flex;
            gap: 14px;
            font-size: 11px;
            color: var(--text-3);
            margin-bottom: 16px;
        }

        .lyra .meter-legend span {
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .lyra .lg-dot {
            width: 7px;
            height: 7px;
            border-radius: 2px;
        }

        .lyra .card-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            border-top: 1px solid var(--border);
            padding-top: 13px;
        }

        .lyra .stat {
            display: flex;
            flex-direction: column;
            gap: 2px;
            padding: 0 2px;
        }

        .lyra .stat+.stat {
            border-left: 1px solid var(--border);
            padding-left: 14px;
        }

        .lyra .stat-num {
            font-size: 15px;
            font-weight: 600;
            letter-spacing: -.01em;
        }

        .lyra .stat-label {
            font-size: 11px;
            color: var(--text-3);
            font-weight: 500;
        }

        .lyra .panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .lyra .panel-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 18px;
            border-bottom: 1px solid var(--border);
        }

        .lyra .panel-title {
            font-size: 13.5px;
            font-weight: 600;
        }

        .lyra .link {
            font-size: 13px;
            font-weight: 500;
            color: var(--accent);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .lyra .link:hover {
            text-decoration: underline;
        }

        .lyra .link svg {
            width: 13px;
            height: 13px;
        }

        .lyra table {
            width: 100%;
            border-collapse: collapse;
        }

        .lyra thead th {
            text-align: left;
            font-size: 11px;
            font-weight: 600;
            color: var(--text-3);
            text-transform: uppercase;
            letter-spacing: .05em;
            padding: 10px 18px;
            background: var(--surface-2);
            border-bottom: 1px solid var(--border);
        }

        .lyra thead th.num,
        .lyra tbody td.num {
            text-align: right;
        }

        .lyra tbody td {
            padding: 13px 18px;
            font-size: 13.5px;
            border-bottom: 1px solid var(--border);
            color: var(--text);
        }

        .lyra tbody tr:last-child td {
            border-bottom: none;
        }

        .lyra tbody tr {
            transition: background .1s ease;
        }

        .lyra tbody tr:hover td {
            background: var(--surface-hover);
        }

        .lyra .td-type {
            display: flex;
            align-items: center;
            gap: 9px;
            font-weight: 500;
        }

        .lyra .td-dates {
            color: var(--text-2);
        }

        .lyra .td-days {
            font-weight: 500;
        }

        .lyra .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 3px 9px 3px 7px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 600;
        }

        .lyra .badge .b-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
        }

        .lyra .badge.pending {
            background: var(--amber-soft);
            color: var(--amber);
        }

        .lyra .badge.pending .b-dot {
            background: var(--amber-dot);
        }

        .lyra .badge.approved {
            background: var(--green-soft);
            color: var(--green);
        }

        .lyra .badge.approved .b-dot {
            background: var(--green-dot);
        }

        .lyra .badge.rejected {
            background: var(--red-soft);
            color: var(--red);
        }

        .lyra .badge.rejected .b-dot {
            background: var(--red-dot);
        }

        .lyra .badge.default {
            background: var(--slate-soft);
            color: var(--slate);
        }

        .lyra .badge.default .b-dot {
            background: var(--slate-dot);
        }

        .lyra .empty {
            padding: 44px;
            text-align: center;
            color: var(--text-3);
            font-size: 13.5px;
        }

        @media (max-width:920px) {
            .lyra .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>

    @php
        // Stable accent per leave type, with a fallback palette for unknown names.
        $lyraPalette = [
            'Annual Leave' => '#5b5bd6',
            'Sick Leave' => '#29a266',
            'Personal' => '#e08c1a',
        ];
        $lyraFallback = ['#5b5bd6', '#29a266', '#e08c1a', '#c0392f', '#0ea5e9'];
    @endphp

    <div class="lyra">
        <div class="page-head">
            <div>
                <h1 class="page-title">My Dashboard</h1>
                <p class="page-desc">Your leave balances and recent activity at a glance.</p>
            </div>
            {{-- Core action — remove if your topbar already provides it. --}}
            <a href="{{ url('/employee/leave/create') }}" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                Request leave
            </a>
        </div>

        {{-- Leave balance cards: one per leave type --}}
        <div class="section-bar">
            <div class="section-title">Leave balances</div>
            <div class="section-meta">Accrual year {{ now()->year }}</div>
        </div>
        <div class="cards">
            @foreach ($balances as $balance)
                @php
                    $color = $lyraPalette[$balance->name] ?? $lyraFallback[$loop->index % count($lyraFallback)];
                    $total = max((float) $balance->total_allocated, 0);
                    $usedPct = $total > 0 ? min(100, ($balance->used / $total) * 100) : 0;
                    $pendPct = $total > 0 ? min(100, ($balance->pending_days / $total) * 100) : 0;
                @endphp
                <div class="card">
                    <div class="card-top">
                        <div class="card-type">
                            <span class="type-dot" style="background:{{ $color }}"></span>
                            <span class="card-name">{{ $balance->name }}</span>
                        </div>
                        <span class="card-tag">{{ $balance->total_allocated }} day allowance</span>
                    </div>
                    <div class="balance-row">
                        <span class="balance-num mono">{{ $balance->available }}</span>
                        <span class="balance-unit">days available</span>
                    </div>
                    <div class="meter">
                        <div class="meter-used" style="width:{{ $usedPct }}%;background:{{ $color }}"></div>
                        <div class="meter-pending"
                            style="width:{{ $pendPct }}%;background-image:repeating-linear-gradient(45deg,{{ $color }} 0 3px,transparent 3px 6px)">
                        </div>
                    </div>
                    <div class="meter-legend">
                        <span><span class="lg-dot" style="background:{{ $color }}"></span>Used</span>
                        <span><span class="lg-dot"
                                style="background:repeating-linear-gradient(45deg,{{ $color }} 0 2px,transparent 2px 4px)"></span>Pending</span>
                        <span><span class="lg-dot" style="background:var(--meter-track)"></span>Available</span>
                    </div>
                    <div class="card-stats">
                        <div class="stat"><span class="stat-num mono">{{ $balance->total_allocated }}</span><span
                                class="stat-label">Allocated</span></div>
                        <div class="stat"><span class="stat-num mono">{{ $balance->used }}</span><span
                                class="stat-label">Used</span></div>
                        <div class="stat"><span class="stat-num mono">{{ $balance->pending_days }}</span><span
                                class="stat-label">Pending</span></div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Recent requests --}}
        <div class="panel">
            <div class="panel-head">
                <div class="panel-title">Recent requests</div>
                <a href="/employee/history" class="link">View full history
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg>
                </a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Dates</th>
                        <th class="num">Days</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recent as $req)
                        @php
                            $badge = match ($req->status) {
                                'PENDING' => 'pending',
                                'APPROVED' => 'approved',
                                'REJECTED' => 'rejected',
                                default => 'default',
                            };
                            $rowColor = $lyraPalette[$req->leaveType->name] ?? $lyraFallback[$loop->index % count($lyraFallback)];
                        @endphp
                        <tr>
                            <td>
                                <span class="td-type">
                                    <span class="type-dot" style="background:{{ $rowColor }}"></span>{{ $req->leaveType->name }}
                                </span>
                            </td>
                            <td class="td-dates mono">{{ $req->start_date->format('d M Y') }} –
                                {{ $req->end_date->format('d M Y') }}</td>
                            <td class="num td-days mono">{{ $req->days_count }}</td>
                            <td><span class="badge {{ $badge }}"><span class="b-dot"></span>{{ $req->status }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty">No leave requests yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection