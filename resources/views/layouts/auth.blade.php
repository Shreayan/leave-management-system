<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Leave Management System')</title>

    {{-- Apply persisted theme before paint to avoid a flash --}}
    <script>
        (function () {
            try {
                var t = localStorage.getItem('lms-theme') || 'light';
                document.documentElement.setAttribute('data-theme', t);
            } catch (e) {}
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&family=Geist+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg:#f6f6f7; --surface:#fff;
            --border:#e9e9ec; --border-strong:#dededf;
            --text:#18181b; --text-2:#65656d; --text-3:#9b9ba3;
            --accent:#5b5bd6; --accent-soft:#ecedfb; --accent-fg:#fff;
            --shadow:0 1px 2px rgba(24,24,27,.04),0 1px 3px rgba(24,24,27,.06);
            --red:#c0392f; --red-soft:#fbe6e4; --red-dot:#e0564b;
        }
        html[data-theme="dark"] {
            --bg:#08080a; --surface:#101012;
            --border:rgba(255,255,255,.07); --border-strong:rgba(255,255,255,.12);
            --text:#f4f4f5; --text-2:#a0a0a8; --text-3:#65656d;
            --accent:#8989f0; --accent-soft:rgba(123,123,240,.13); --accent-fg:#0a0a0c;
            --shadow:0 1px 2px rgba(0,0,0,.3);
            --red:#f0938a; --red-soft:rgba(224,86,75,.14); --red-dot:#e8675c;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px;
            font-family: "Geist", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: var(--bg); color: var(--text);
            -webkit-font-smoothing: antialiased; font-feature-settings: "cv01","cv03","ss01";
        }

        .auth-card {
            width: 100%; max-width: 400px; background: var(--surface);
            border: 1px solid var(--border); border-radius: 14px;
            box-shadow: var(--shadow); padding: 30px 28px;
        }
        .auth-brand { display: flex; align-items: center; gap: 10px; margin-bottom: 22px; }
        .brand-mark { width: 30px; height: 30px; border-radius: 8px; background: var(--accent); display: grid; place-items: center; color: var(--accent-fg); font-weight: 700; font-size: 15px; }
        .auth-title { font-size: 17px; font-weight: 600; letter-spacing: -.01em; margin: 0; }
        .auth-sub { font-size: 13px; color: var(--text-2); margin: 2px 0 0; }

        .flash-error {
            margin-bottom: 16px; border-radius: 9px; padding: 11px 14px;
            font-size: 13px; font-weight: 500;
            background: var(--red-soft); color: var(--red);
            border: 1px solid color-mix(in srgb, var(--red-dot) 35%, transparent);
        }
        .flash-error ul { margin: 0; padding-left: 16px; }
        .flash-error li { margin: 2px 0; }

        .field { margin-bottom: 16px; }
        .field label { display: block; font-size: 12.5px; font-weight: 600; color: var(--text-2); margin-bottom: 6px; }
        .input {
            width: 100%; height: 38px; padding: 0 11px; border-radius: 7px;
            border: 1px solid var(--border-strong); background: var(--surface); color: var(--text);
            font-family: inherit; font-size: 13.5px;
            transition: border-color .12s ease, box-shadow .12s ease;
        }
        .input:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 3px var(--accent-soft); }

        .btn-primary {
            width: 100%; height: 38px; border-radius: 7px; border: none; cursor: pointer;
            background: var(--accent); color: var(--accent-fg);
            font-family: inherit; font-size: 13.5px; font-weight: 600;
            transition: filter .12s ease;
        }
        .btn-primary:hover { filter: brightness(1.07); }
    </style>
</head>
<body>
    <div class="auth-card">
        @yield('card')
    </div>
</body>
</html>
