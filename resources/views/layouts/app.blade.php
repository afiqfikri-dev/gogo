<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'GoGo') - Adventure Booking</title>
    <style>
        :root {
            --ink: #17212b;
            --muted: #60717f;
            --line: #d8e2e0;
            --paper: #f7faf8;
            --panel: #ffffff;
            --brand: #087f7a;
            --brand-dark: #075f61;
            --accent: #d9822b;
            --danger: #b42318;
            --ok: #1f7a4d;
        }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, Helvetica, sans-serif; color: var(--ink); background: var(--paper); line-height: 1.5; }
        a { color: inherit; text-decoration: none; }
        img { max-width: 100%; display: block; }
        .shell { width: min(1160px, calc(100% - 32px)); margin: 0 auto; }
        .topbar { position: sticky; top: 0; z-index: 10; background: rgba(255,255,255,.94); border-bottom: 1px solid var(--line); backdrop-filter: blur(10px); }
        .nav { min-height: 68px; display: flex; align-items: center; justify-content: space-between; gap: 18px; }
        .brand { display: flex; align-items: center; gap: 10px; font-weight: 800; font-size: 22px; color: var(--brand-dark); }
        .mark { width: 36px; height: 36px; border-radius: 8px; background: var(--brand); color: white; display: grid; place-items: center; font-weight: 900; }
        .links { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
        .links a, .link-button { border: 1px solid transparent; background: transparent; color: var(--muted); padding: 9px 11px; border-radius: 7px; cursor: pointer; font: inherit; }
        .links a:hover, .link-button:hover { color: var(--brand-dark); border-color: var(--line); }
        .button { display: inline-flex; align-items: center; justify-content: center; gap: 8px; border: 0; border-radius: 7px; background: var(--brand); color: white; padding: 10px 15px; font-weight: 700; cursor: pointer; }
        .button.secondary { background: #e9f4f1; color: var(--brand-dark); }
        .button.warn { background: var(--danger); }
        .button.gold { background: var(--accent); }
        .hero { min-height: 520px; background: linear-gradient(90deg, rgba(5,28,35,.82), rgba(5,28,35,.28)), url('https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1800&q=80') center/cover; color: white; display: flex; align-items: center; }
        .hero h1 { max-width: 680px; font-size: clamp(40px, 7vw, 78px); line-height: 1; margin: 0 0 18px; letter-spacing: 0; }
        .hero p { max-width: 640px; color: #e7f2ef; font-size: 18px; margin: 0 0 26px; }
        .section { padding: 42px 0; }
        .section-title { display: flex; justify-content: space-between; align-items: end; gap: 18px; margin-bottom: 18px; }
        h1, h2, h3 { line-height: 1.15; letter-spacing: 0; }
        h2 { font-size: 30px; margin: 0; }
        h3 { margin: 0 0 8px; }
        .muted { color: var(--muted); }
        .grid { display: grid; gap: 18px; }
        .grid.three { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .grid.two { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .card { background: var(--panel); border: 1px solid var(--line); border-radius: 8px; overflow: hidden; }
        .pad { padding: 18px; }
        .activity-img { width: 100%; height: 210px; object-fit: cover; background: #dae7e5; }
        .meta { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
        .badge { border-radius: 999px; background: #edf3f2; color: var(--brand-dark); padding: 4px 9px; font-size: 12px; font-weight: 700; }
        .badge.ok { color: var(--ok); background: #e9f8ef; }
        .badge.warn { color: #9a5b12; background: #fff3df; }
        .badge.danger { color: var(--danger); background: #fde9e7; }
        .price { font-weight: 800; color: var(--brand-dark); }
        .form { display: grid; gap: 14px; }
        label { font-weight: 700; font-size: 14px; }
        input, select, textarea { width: 100%; border: 1px solid var(--line); border-radius: 7px; padding: 10px 11px; background: white; color: var(--ink); }
        textarea { min-height: 110px; }
        .toolbar { display: flex; gap: 12px; flex-wrap: wrap; align-items: end; }
        table { width: 100%; border-collapse: collapse; background: white; border: 1px solid var(--line); border-radius: 8px; overflow: hidden; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid var(--line); vertical-align: top; }
        th { background: #edf4f2; font-size: 13px; color: var(--muted); }
        tr:last-child td { border-bottom: 0; }
        .notice { margin: 16px auto 0; padding: 12px 14px; border-radius: 7px; background: #e9f8ef; color: var(--ok); border: 1px solid #c7ead5; }
        .errors { margin: 16px auto 0; padding: 12px 14px; border-radius: 7px; background: #fde9e7; color: var(--danger); border: 1px solid #f6c9c5; }
        .stat { background: white; border: 1px solid var(--line); border-radius: 8px; padding: 18px; }
        .stat strong { display: block; font-size: 28px; color: var(--brand-dark); }
        .footer { padding: 28px 0; color: var(--muted); border-top: 1px solid var(--line); }
        @media (max-width: 820px) {
            .nav { align-items: flex-start; flex-direction: column; padding: 12px 0; }
            .grid.three, .grid.two { grid-template-columns: 1fr; }
            .hero { min-height: 470px; }
            table { display: block; overflow-x: auto; }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <nav class="shell nav">
            <a href="{{ route('home') }}" class="brand"><span class="mark">G</span><span>GoGo</span></a>
            <div class="links">
                <a href="{{ route('activities.index') }}">Activities</a>
                @auth
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <a href="{{ route('bookings.index') }}">Bookings</a>
                    <a href="{{ route('notifications.index') }}">Notifications</a>
                    @if(auth()->user()->isStaff())
                        <a href="{{ route('admin.dashboard') }}">Admin</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="link-button" type="submit">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Login</a>
                    <a class="button secondary" href="{{ route('register') }}">Register</a>
                @endauth
            </div>
        </nav>
    </header>

    @if(session('status'))
        <div class="shell notice">{{ session('status') }}</div>
    @endif
    @if($errors->any())
        <div class="shell errors">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @yield('content')

    <footer class="footer">
        <div class="shell">GoGo Adventure and Activity Booking System for KimHolidayTravel.</div>
    </footer>
</body>
</html>
