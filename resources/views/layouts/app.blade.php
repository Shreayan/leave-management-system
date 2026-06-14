<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Management System</title>

    {{-- Apply persisted theme before paint to avoid a flash --}}
    <script>
        (function () {
            try {
                var t = localStorage.getItem('lms-theme') || 'light';
                document.documentElement.setAttribute('data-theme', t);
                if (t === 'dark') document.documentElement.classList.add('dark');
            } catch (e) {}
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&family=Geist+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg:#f6f6f7; --surface:#fff; --surface-2:#fbfbfc; --surface-hover:#f7f7f8;
            --border:#e9e9ec; --border-strong:#dededf;
            --text:#18181b; --text-2:#65656d; --text-3:#9b9ba3;
            --accent:#5b5bd6; --accent-soft:#ecedfb; --accent-fg:#fff;
            --shadow:0 1px 2px rgba(24,24,27,.04),0 1px 3px rgba(24,24,27,.06);
            --green:#1a7f50; --green-soft:#e1f3e9; --green-dot:#29a266;
            --red:#c0392f; --red-soft:#fbe6e4; --red-dot:#e0564b;
            --amber:#b25e09; --amber-soft:#fbf0dd; --amber-dot:#e08c1a;
            --slate:#5a5a63; --slate-soft:#ededf0; --slate-dot:#9b9ba3;
            --meter-track:#ececef;
        }
        html[data-theme="dark"] {
            --bg:#08080a; --surface:#101012; --surface-2:#141417; --surface-hover:#18181b;
            --border:rgba(255,255,255,.07); --border-strong:rgba(255,255,255,.12);
            --text:#f4f4f5; --text-2:#a0a0a8; --text-3:#65656d;
            --accent:#8989f0; --accent-soft:rgba(123,123,240,.13); --accent-fg:#0a0a0c;
            --shadow:0 1px 2px rgba(0,0,0,.3);
            --green:#5cc98e; --green-soft:rgba(41,162,102,.14); --green-dot:#34b877;
            --red:#f0938a; --red-soft:rgba(224,86,75,.14); --red-dot:#e8675c;
            --amber:#e9b872; --amber-soft:rgba(224,140,26,.13); --amber-dot:#e0a24a;
            --slate:#a0a0a8; --slate-soft:rgba(255,255,255,.07); --slate-dot:#65656d;
            --meter-track:rgba(255,255,255,.08);
        }

        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh;
            font-family: "Geist", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: var(--bg); color: var(--text);
            -webkit-font-smoothing: antialiased; text-rendering: optimizeLegibility;
            font-feature-settings: "cv01","cv03","ss01";
        }
        .mono { font-family: "Geist Mono", ui-monospace, monospace; font-feature-settings: "tnum"; }

        .shell { display: grid; grid-template-columns: 248px 1fr; min-height: 100vh; }

        /* ---- Sidebar ---- */
        .sidebar {
            border-right: 1px solid var(--border); background: var(--surface);
            display: flex; flex-direction: column; padding: 18px 14px;
            position: sticky; top: 0; height: 100vh;
        }
        .brand { display: flex; align-items: center; gap: 10px; padding: 6px 8px 18px; text-decoration: none; }
        .brand-mark { width: 26px; height: 26px; border-radius: 7px; background: var(--accent); display: grid; place-items: center; color: var(--accent-fg); font-weight: 700; font-size: 14px; flex-shrink: 0; }
        .brand-name { font-weight: 600; font-size: 14.5px; letter-spacing: -.01em; color: var(--text); }
        .brand-sub { font-size: 11.5px; color: var(--text-3); margin-top: 1px; }

        .nav-group-label { font-size: 11px; font-weight: 500; color: var(--text-3); text-transform: uppercase; letter-spacing: .06em; padding: 8px 8px 6px; }
        .nav { display: flex; flex-direction: column; gap: 1px; }
        .nav-item { display: flex; align-items: center; gap: 10px; padding: 7px 8px; border-radius: 7px; color: var(--text-2); font-size: 13.5px; font-weight: 500; text-decoration: none; cursor: pointer; transition: background .12s ease, color .12s ease; }
        .nav-item:hover { background: var(--surface-hover); color: var(--text); }
        .nav-item.active { background: var(--accent-soft); color: var(--accent); }
        .nav-item svg { width: 16px; height: 16px; flex-shrink: 0; }
        .nav-spacer { flex: 1; }

        .user { display: flex; align-items: center; gap: 10px; padding: 8px; border-radius: 8px; margin-top: 8px; border: 1px solid var(--border); }
        .avatar { width: 28px; height: 28px; border-radius: 50%; background: linear-gradient(135deg, var(--accent), #8b6dd6); color: #fff; display: grid; place-items: center; font-size: 12px; font-weight: 600; flex-shrink: 0; }
        .user-name { font-size: 13px; font-weight: 600; line-height: 1.2; color: var(--text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .role-badge { display: inline-block; margin-top: 2px; font-size: 10.5px; font-weight: 600; letter-spacing: .03em; text-transform: uppercase; color: var(--accent); background: var(--accent-soft); padding: 1px 6px; border-radius: 999px; }

        /* ---- Main ---- */
        .main { display: flex; flex-direction: column; min-width: 0; }
        .topbar {
            display: flex; align-items: center; justify-content: space-between; gap: 12px;
            padding: 14px 28px; border-bottom: 1px solid var(--border);
            background: color-mix(in srgb, var(--bg) 80%, transparent);
            backdrop-filter: blur(8px); position: sticky; top: 0; z-index: 10;
        }
        .top-context { font-size: 13.5px; color: var(--text-2); font-weight: 500; }
        .top-actions { display: flex; align-items: center; gap: 8px; }

        .icon-btn { width: 32px; height: 32px; border-radius: 7px; border: 1px solid var(--border); background: var(--surface); color: var(--text-2); display: grid; place-items: center; cursor: pointer; transition: all .12s ease; }
        .icon-btn:hover { background: var(--surface-hover); color: var(--text); border-color: var(--border-strong); }
        .icon-btn svg { width: 16px; height: 16px; }

        .btn { display: inline-flex; align-items: center; gap: 7px; height: 32px; padding: 0 13px; border-radius: 7px; font-family: inherit; font-size: 13px; font-weight: 600; cursor: pointer; border: 1px solid transparent; text-decoration: none; transition: all .12s ease; white-space: nowrap; }
        .btn svg { width: 15px; height: 15px; }
        .btn-ghost { background: var(--surface); color: var(--text); border-color: var(--border); }
        .btn-ghost:hover { background: var(--surface-hover); border-color: var(--border-strong); }

        .content { padding: 26px 28px 48px; max-width: 1180px; width: 100%; margin: 0 auto; }

        /* ---- Flash messages ---- */
        .flash { display: flex; align-items: center; gap: 10px; margin-bottom: 18px; border-radius: 9px; padding: 11px 14px; font-size: 13.5px; font-weight: 500; border: 1px solid; }
        .flash svg { width: 16px; height: 16px; flex-shrink: 0; }
        .flash-success { background: var(--green-soft); color: var(--green); border-color: color-mix(in srgb, var(--green-dot) 35%, transparent); }
        .flash-error { background: var(--red-soft); color: var(--red); border-color: color-mix(in srgb, var(--red-dot) 35%, transparent); }

        /* ---- Shared page components (used by all content pages) ---- */
        .page-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 16px; margin-bottom: 24px; }
        .page-title { font-size: 21px; font-weight: 600; letter-spacing: -.02em; margin: 0; }
        .page-desc { font-size: 13.5px; color: var(--text-2); margin: 3px 0 0; }

        .btn-primary { background: var(--accent); color: var(--accent-fg); }
        .btn-primary:hover { filter: brightness(1.07); }
        .btn-success { background: var(--green-dot); color: #fff; }
        .btn-success:hover { filter: brightness(1.07); }
        .btn-danger { background: var(--red-dot); color: #fff; }
        .btn-danger:hover { filter: brightness(1.07); }
        .btn-sm { height: 27px; padding: 0 10px; font-size: 12px; border-radius: 6px; }
        .btn-block { width: 100%; justify-content: center; }

        .panel { background: var(--surface); border: 1px solid var(--border); border-radius: 12px; box-shadow: var(--shadow); overflow: hidden; }
        .panel-head { display: flex; align-items: center; justify-content: space-between; padding: 14px 18px; border-bottom: 1px solid var(--border); }
        .panel-title { font-size: 13.5px; font-weight: 600; }
        .panel table { width: 100%; border-collapse: collapse; }
        .panel thead th { text-align: left; font-size: 11px; font-weight: 600; color: var(--text-3); text-transform: uppercase; letter-spacing: .05em; padding: 10px 18px; background: var(--surface-2); border-bottom: 1px solid var(--border); }
        .panel tbody td { padding: 13px 18px; font-size: 13.5px; border-bottom: 1px solid var(--border); color: var(--text); vertical-align: top; }
        .panel tbody tr:last-child td { border-bottom: none; }
        .panel tbody tr { transition: background .1s ease; }
        .panel tbody tr:hover td { background: var(--surface-hover); }
        .panel th.num, .panel td.num { text-align: right; }
        .td-muted { color: var(--text-2); }
        .td-clip { max-width: 15rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .empty { padding: 44px; text-align: center; color: var(--text-3); font-size: 13.5px; }
        .link { font-size: 13px; font-weight: 500; color: var(--accent); text-decoration: none; display: inline-flex; align-items: center; gap: 4px; }
        .link:hover { text-decoration: underline; }
        .link svg { width: 13px; height: 13px; }

        .badge { display: inline-flex; align-items: center; gap: 6px; padding: 3px 9px 3px 7px; border-radius: 999px; font-size: 11.5px; font-weight: 600; }
        .badge .b-dot { width: 6px; height: 6px; border-radius: 50%; }
        .badge.pending { background: var(--amber-soft); color: var(--amber); }
        .badge.pending .b-dot { background: var(--amber-dot); }
        .badge.approved { background: var(--green-soft); color: var(--green); }
        .badge.approved .b-dot { background: var(--green-dot); }
        .badge.rejected { background: var(--red-soft); color: var(--red); }
        .badge.rejected .b-dot { background: var(--red-dot); }
        .badge.default { background: var(--slate-soft); color: var(--slate); }
        .badge.default .b-dot { background: var(--slate-dot); }

        /* Forms */
        .form-card { background: var(--surface); border: 1px solid var(--border); border-radius: 12px; box-shadow: var(--shadow); padding: 24px; max-width: 480px; }
        .field { margin-bottom: 16px; }
        .field label { display: block; font-size: 12.5px; font-weight: 600; color: var(--text-2); margin-bottom: 6px; }
        .input { width: 100%; height: 36px; padding: 0 11px; border-radius: 7px; border: 1px solid var(--border-strong); background: var(--surface); color: var(--text); font-family: inherit; font-size: 13.5px; transition: border-color .12s ease, box-shadow .12s ease; }
        textarea.input { height: auto; padding: 9px 11px; resize: vertical; }
        .input:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 3px var(--accent-soft); }
        .error-list { margin: 0 0 16px; border: 1px solid color-mix(in srgb, var(--red-dot) 35%, transparent); background: var(--red-soft); color: var(--red); border-radius: 9px; padding: 11px 14px 11px 30px; font-size: 13px; font-weight: 500; }
        .error-list li { margin: 2px 0; }

        /* Stat cards (manager dashboard) */
        .stat-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
        .stat-card { background: var(--surface); border: 1px solid var(--border); border-radius: 12px; padding: 18px; box-shadow: var(--shadow); display: block; text-decoration: none; color: var(--text); transition: border-color .15s ease; }
        .stat-card:hover { border-color: var(--border-strong); }
        .stat-card .stat-top { display: flex; align-items: center; gap: 8px; margin-bottom: 12px; }
        .stat-card .type-dot { width: 8px; height: 8px; border-radius: 3px; flex-shrink: 0; }
        .stat-card .stat-label { font-size: 12px; font-weight: 600; color: var(--text-2); text-transform: uppercase; letter-spacing: .05em; }
        .stat-card .stat-value { font-size: 32px; font-weight: 600; letter-spacing: -.03em; line-height: 1; }
        .stat-card .stat-hint { font-size: 12px; color: var(--text-3); margin-top: 8px; }

        /* Temp password alert — must be impossible to miss */
        .alert-temp { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; margin-bottom: 20px; border: 1px solid var(--amber-dot); background: var(--amber-soft); color: var(--amber); border-radius: 10px; padding: 14px 16px; }
        .alert-temp .alert-title { font-size: 14px; font-weight: 700; }
        .alert-temp p { margin: 4px 0 0; font-size: 13px; }
        .alert-temp code { display: inline-block; margin-top: 8px; background: var(--surface); border: 1px solid var(--amber-dot); border-radius: 7px; padding: 5px 12px; font-family: "Geist Mono", ui-monospace, monospace; font-size: 17px; font-weight: 600; letter-spacing: .08em; color: var(--text); }
        .alert-close { background: none; border: none; color: var(--amber); font-size: 20px; font-weight: 700; line-height: 1; cursor: pointer; padding: 0 2px; }

        .filter-bar { display: flex; align-items: flex-end; gap: 10px; margin-bottom: 16px; }
        .filter-bar .field { margin-bottom: 0; }
        .filter-bar .input { width: auto; min-width: 160px; }

        .actions-cell { display: flex; align-items: flex-start; gap: 6px; }
        .reject-inline { display: flex; gap: 6px; margin-top: 8px; }
        .reject-inline .input { height: 28px; font-size: 12px; width: 13rem; }
        .hidden { display: none; }

        .type-dot { width: 8px; height: 8px; border-radius: 3px; display: inline-block; flex-shrink: 0; }
        .td-type { display: flex; align-items: center; gap: 9px; font-weight: 500; }

        @media (max-width: 920px) { .stat-grid { grid-template-columns: 1fr; } }

        @media (max-width: 860px) {
            .shell { grid-template-columns: 1fr; }
            .sidebar { position: static; height: auto; flex-direction: row; align-items: center; flex-wrap: wrap; gap: 8px; }
            .sidebar .brand { padding: 6px 8px; }
            .sidebar .nav { flex-direction: row; flex-wrap: wrap; }
            .nav-group-label, .nav-spacer, .sidebar .user { display: none; }
            .content { padding: 20px 18px 40px; }
            .topbar { padding: 12px 18px; }
        }
    </style>
</head>
<body>
    @php
        $fullName = session('auth_user.full_name', 'User');
        $parts    = preg_split('/\s+/', trim($fullName));
        $initials = strtoupper(substr($parts[0] ?? 'U', 0, 1) . (count($parts) > 1 ? substr(end($parts), 0, 1) : ''));
        $role     = session('auth_user.role', 'EMPLOYEE');
        $isManager = $role === 'MANAGER';
    @endphp

    <div class="shell">
        {{-- Sidebar: links depend on the session role --}}
        <aside class="sidebar">
            <a href="{{ $isManager ? '/manager/dashboard' : '/employee/dashboard' }}" class="brand">
                <span class="brand-mark">L</span>
                <span>
                    <span class="brand-name">Leave System</span>
                    <span class="brand-sub">Time &amp; Absence</span>
                </span>
            </a>

            <div class="nav-group-label">Workspace</div>
            <nav class="nav">
                @if ($isManager)
                    <a href="/manager/dashboard" class="nav-item {{ request()->is('manager/dashboard') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>
                        Dashboard
                    </a>
                    <a href="/manager/pending" class="nav-item {{ request()->is('manager/pending') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                        Pending Requests
                    </a>
                    <a href="/manager/employees" class="nav-item {{ request()->is('manager/employees*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        Employees
                    </a>
                    <a href="/manager/history" class="nav-item {{ request()->is('manager/history') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M9 13h6M9 17h4"/></svg>
                        Leave History
                    </a>
                @else
                    <a href="/employee/dashboard" class="nav-item {{ request()->is('employee/dashboard') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>
                        Dashboard
                    </a>
                    <a href="/employee/leave/create" class="nav-item {{ request()->is('employee/leave/create') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18M12 14v4M10 16h4"/></svg>
                        Submit Leave
                    </a>
                    <a href="/employee/history" class="nav-item {{ request()->is('employee/history') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M9 13h6M9 17h4"/></svg>
                        My History
                    </a>
                @endif
            </nav>

            <div class="nav-spacer"></div>

            <div class="user">
                <span class="avatar">{{ $initials }}</span>
                <span style="min-width:0">
                    <span class="user-name">{{ $fullName }}</span>
                    <span class="role-badge">{{ $role }}</span>
                </span>
            </div>
        </aside>

        {{-- Main --}}
        <div class="main">
            <header class="topbar">
                <div class="top-context">{{ $isManager ? 'Manager workspace' : 'Employee workspace' }}</div>
                <div class="top-actions">
                    <button type="button" class="icon-btn" id="themeToggle" aria-label="Toggle theme">
                        <svg id="themeIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                    </button>
                    <form method="POST" action="/logout">
                        @csrf
                        <button type="submit" class="btn btn-ghost">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                            Logout
                        </button>
                    </form>
                </div>
            </header>

            <main class="content">
                {{-- Flash messages --}}
                @if (session('success'))
                    <div class="flash flash-success">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="flash flash-error">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 8v4M12 16h.01"/></svg>
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        (function () {
            var root = document.documentElement;
            var btn = document.getElementById('themeToggle');
            var icon = document.getElementById('themeIcon');
            var sun = '<circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/>';
            var moon = '<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>';
            function sync() { icon.innerHTML = root.getAttribute('data-theme') === 'dark' ? sun : moon; }
            sync();
            btn.addEventListener('click', function () {
                var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                root.setAttribute('data-theme', next);
                root.classList.toggle('dark', next === 'dark');
                try { localStorage.setItem('lms-theme', next); } catch (e) {}
                sync();
            });
        })();
    </script>
</body>
</html>
