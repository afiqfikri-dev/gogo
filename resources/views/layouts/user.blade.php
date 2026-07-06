<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'GoGo') - GoGo Adventures</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700;800;900&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <style>
        :root { --primary:#ab3500; --orange:#ff6b35; --navy:#004e64; --green:#25a18e; --surface:#f8f9fa; --line:#e1bfb5; --line-soft:#e1e3e4; --ink:#191c1d; --muted:#594139; --soft:#fff7f3; --blue-soft:#bce9ff; }
        * { box-sizing:border-box; }
        body { margin:0; background:var(--surface); color:var(--ink); font-family:Inter,Arial,sans-serif; line-height:1.6; }
        a { color:inherit; text-decoration:none; }
        img { max-width:100%; display:block; }
        .material-symbols-outlined { font-variation-settings:'FILL' 0,'wght' 500,'GRAD' 0,'opsz' 24; vertical-align:middle; }
        .shell { width:min(1280px, calc(100% - 40px)); margin:0 auto; }
        .topnav { height:72px; background:white; border-bottom:1px solid #ead8d2; position:sticky; top:0; z-index:20; box-shadow:0 4px 18px rgba(0,0,0,.06); }
        .nav-inner { height:100%; display:flex; align-items:center; justify-content:space-between; gap:24px; }
        .brand { display:flex; align-items:center; gap:10px; font-family:Montserrat; font-weight:800; color:var(--navy); font-size:24px; }
        .brand-mark { width:34px; height:34px; border-radius:10px; background:var(--orange); color:white; display:grid; place-items:center; }
        .nav-links { display:flex; align-items:center; gap:30px; font-family:Montserrat; font-weight:700; letter-spacing:.06em; }
        .nav-links a.active, .nav-links a:hover { color:var(--primary); border-bottom:2px solid var(--primary); }
        .nav-actions { display:flex; gap:16px; align-items:center; }
        .avatar { width:42px; height:42px; border-radius:999px; border:1px solid var(--line); object-fit:cover; }
        .profile-link { display:flex; align-items:center; gap:10px; min-height:44px; padding:4px 14px 4px 6px; border:1px solid var(--navy); border-radius:8px; color:var(--navy); font-family:Montserrat; font-weight:800; background:white; }
        .profile-link:hover { border-color:var(--primary); color:var(--primary); }
        .avatar-fallback { display:grid; place-items:center; background:var(--soft); color:var(--primary); font-family:Montserrat; font-weight:900; }
        .btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; min-height:44px; padding:0 20px; border:0; border-radius:8px; background:var(--orange); color:white; font-family:Montserrat; font-weight:800; cursor:pointer; box-shadow:0 10px 22px rgba(255,107,53,.2); transition:transform .18s ease, box-shadow .18s ease, background .18s ease; }
        .btn:hover { transform:translateY(-1px); }
        .btn.secondary { background:white; color:var(--navy); border:1px solid var(--navy); box-shadow:none; }
        .btn.ghost { background:transparent; color:var(--primary); box-shadow:none; border:0; }
        .btn.success { background:var(--green); }
        .btn.danger { background:#fff0ed; color:#93000a; border:1px solid #ffb4a8; box-shadow:none; }
        .icon-btn { width:44px; min-width:44px; padding:0; }
        .hero { min-height:430px; background:#101a22; position:relative; display:grid; place-items:center; overflow:hidden; }
        .hero img.bg { position:absolute; inset:0; width:100%; height:100%; object-fit:cover; filter:brightness(.55); }
        .hero-content { position:relative; color:white; text-align:center; width:min(960px, calc(100% - 32px)); padding:50px 0; }
        .hero h1 { margin:0 0 14px; font-family:Montserrat; font-size:clamp(38px, 6vw, 70px); line-height:1.05; text-shadow:0 4px 20px rgba(0,0,0,.5); }
        .hero h1 span { color:var(--orange); }
        .hero p { margin:0 auto 34px; max-width:720px; font-size:18px; color:rgba(255,255,255,.92); }
        .search-panel { background:rgba(255,255,255,.95); color:var(--ink); border:2px solid rgba(255,255,255,.6); border-radius:14px; display:grid; grid-template-columns:1fr 1fr 1fr auto; gap:0; overflow:hidden; box-shadow:0 18px 45px rgba(0,0,0,.3); }
        .search-panel label { display:flex; align-items:center; gap:12px; padding:16px 18px; border-right:1px solid #ead8d2; text-align:left; }
        .search-panel input { width:100%; border:0; outline:0; font-weight:700; background:transparent; }
        .search-panel small { display:block; color:#8d7168; text-transform:uppercase; font-weight:800; font-size:10px; }
        .search-panel button { margin:8px; }
        h1,h2,h3 { font-family:Montserrat; line-height:1.15; letter-spacing:0; }
        .page-head { padding:56px 0 22px; }
        .page-head h1 { margin:0; font-size:44px; }
        .eyebrow { display:inline-flex; align-items:center; gap:8px; margin-bottom:12px; color:var(--primary); font-size:12px; font-weight:900; letter-spacing:.08em; text-transform:uppercase; }
        .muted { color:var(--muted); }
        .section { padding:58px 0; }
        .section-title { display:flex; align-items:end; justify-content:space-between; gap:18px; margin-bottom:24px; }
        .grid { display:grid; gap:24px; }
        .grid.three { grid-template-columns:repeat(3,minmax(0,1fr)); }
        .grid.two { grid-template-columns:repeat(2,minmax(0,1fr)); }
        .card { background:white; border:1px solid var(--line-soft); border-radius:8px; overflow:hidden; box-shadow:0 4px 20px rgba(0,0,0,.05); }
        .pad { padding:24px; }
        .activity-card img { height:225px; width:100%; object-fit:cover; }
        .price-pill { background:white; color:var(--primary); border-radius:10px; padding:8px 12px; font-weight:900; box-shadow:0 6px 18px rgba(0,0,0,.14); }
        .badge { display:inline-flex; align-items:center; gap:5px; border-radius:999px; background:#bce9ff; color:var(--navy); padding:5px 10px; font-size:12px; font-weight:800; text-transform:uppercase; letter-spacing:.05em; }
        .badge.green { background:#dff7ef; color:#006b5d; }
        .badge.orange { background:#ffdbd0; color:#832600; }
        .badge.red { background:#ffdad6; color:#93000a; }
        .toolbar { display:flex; align-items:center; gap:14px; flex-wrap:wrap; }
        .filters-layout { display:grid; grid-template-columns:280px 1fr; gap:42px; align-items:start; }
        .filter-panel { position:sticky; top:96px; padding:28px 24px; border-right:1px solid var(--line); min-height:650px; }
        .filter-panel h2 { margin-top:0; }
        .filter-group { padding:24px 0; border-bottom:1px solid #ecd7d0; }
        .chip { display:inline-flex; align-items:center; gap:6px; padding:7px 14px; border:1px solid var(--line); border-radius:8px; background:white; font-weight:700; margin:5px 4px 0 0; }
        .chip.active { background:var(--primary); color:white; border-color:var(--primary); }
        table { width:100%; border-collapse:collapse; background:white; border:1px solid var(--line-soft); border-radius:8px; overflow:hidden; }
        th,td { padding:16px; text-align:left; border-bottom:1px solid #efd9d2; vertical-align:top; }
        th { font-size:12px; text-transform:uppercase; letter-spacing:.08em; color:var(--muted); }
        tr:last-child td { border-bottom:0; }
        input,select,textarea { width:100%; border:1px solid var(--line-soft); border-radius:8px; padding:12px 14px; font:inherit; background:white; color:var(--ink); }
        input:focus,select:focus,textarea:focus { outline:0; border-color:var(--navy); box-shadow:0 0 0 3px rgba(255,107,53,.22); }
        textarea { min-height:120px; resize:vertical; }
        label { display:grid; gap:8px; font-weight:800; color:#3b2018; }
        .form { display:grid; gap:18px; }
        .app-hero { background:linear-gradient(135deg, rgba(0,78,100,.96), rgba(0,32,41,.92)); color:white; padding:54px 0; position:relative; overflow:hidden; }
        .app-hero::after { content:""; position:absolute; inset:auto -80px -150px auto; width:360px; height:360px; border-radius:999px; background:rgba(255,107,53,.18); }
        .app-hero .shell { position:relative; z-index:1; }
        .app-hero h1 { margin:0; font-size:clamp(34px, 5vw, 58px); }
        .app-hero p { color:rgba(255,255,255,.82); max-width:680px; }
        .dashboard-grid { display:grid; grid-template-columns:280px 1fr; gap:28px; align-items:start; padding-top:34px; }
        .side-rail { position:sticky; top:96px; display:grid; gap:12px; }
        .rail-link { display:flex; align-items:center; gap:10px; min-height:46px; padding:0 14px; border-radius:8px; color:var(--muted); font-weight:800; }
        .rail-link.active,.rail-link:hover { background:var(--soft); color:var(--primary); }
        .stat-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:18px; }
        .stat-card { display:grid; gap:10px; min-height:150px; }
        .stat-card strong { font-family:Montserrat; font-size:34px; color:var(--navy); line-height:1; }
        .booking-list { display:grid; gap:16px; }
        .booking-card { display:grid; grid-template-columns:140px 1fr auto; gap:18px; align-items:center; }
        .booking-thumb { width:140px; height:104px; object-fit:cover; border-radius:8px; }
        .meta-row { display:flex; align-items:center; gap:14px; flex-wrap:wrap; color:var(--muted); font-size:14px; }
        .split-layout { display:grid; grid-template-columns:minmax(0,1fr) 390px; gap:28px; align-items:start; }
        .summary-panel { position:sticky; top:96px; }
        .summary-row { display:flex; justify-content:space-between; gap:16px; padding:12px 0; border-bottom:1px solid #efd9d2; }
        .summary-row.total { border-bottom:0; font-family:Montserrat; font-size:22px; font-weight:900; color:var(--primary); }
        .stepper { display:grid; grid-template-columns:repeat(3,1fr); gap:8px; margin:20px 0 0; }
        .step { height:8px; border-radius:999px; background:var(--line-soft); overflow:hidden; }
        .step.active { background:var(--orange); }
        .info-tile { display:flex; gap:14px; padding:18px; background:var(--surface); border:1px solid var(--line-soft); border-radius:8px; }
        .info-tile .material-symbols-outlined { color:var(--primary); }
        .participant-grid { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
        .participant-row[hidden] { display:none !important; }
        .empty-state { padding:42px; text-align:center; background:white; border:1px dashed var(--line); border-radius:8px; }
        .qr-box { aspect-ratio:1; min-height:170px; display:grid; place-items:center; border:1px solid var(--line-soft); background:repeating-linear-gradient(45deg, #fff, #fff 8px, #f3f4f5 8px, #f3f4f5 16px); border-radius:8px; font-family:Montserrat; font-weight:900; color:var(--navy); text-align:center; padding:18px; }
        .notice,.errors { margin:16px auto 0; padding:12px 16px; border-radius:12px; border:1px solid; }
        .notice { background:#e9fff7; color:#006b5d; border-color:#9be8d7; }
        .errors { background:#fff0ed; color:#93000a; border-color:#ffb4a8; }
        .footer { background:#d9dadb; padding:60px 0; margin-top:70px; color:#594139; }
        @media (max-width:900px) {
            .topnav { height:auto; }
            .nav-inner { padding:14px 0; flex-direction:column; align-items:flex-start; }
            .nav-links { gap:18px; flex-wrap:wrap; }
            .nav-actions { width:100%; gap:10px; flex-wrap:wrap; }
            .nav-actions .btn { min-height:42px; padding:0 14px; }
            .section-title { flex-direction:column; align-items:flex-start; }
            .search-panel { grid-template-columns:1fr; }
            .search-panel label { border-right:0; border-bottom:1px solid #ead8d2; }
            .grid.three,.grid.two,.filters-layout,.dashboard-grid,.split-layout,.stat-grid,.booking-card,.participant-grid { grid-template-columns:1fr; }
            .filter-panel { position:static; border-right:0; min-height:auto; padding:18px 0; }
            .side-rail,.summary-panel { position:static; }
            .booking-thumb { width:100%; height:190px; }
            .app-hero::after { width:240px; height:240px; right:-70px; bottom:-80px; }
            table { display:block; overflow-x:auto; }
        }
    </style>
</head>
<body>
    <header class="topnav">
        <div class="shell nav-inner">
            <a class="brand" href="{{ route('home') }}"><span class="brand-mark"><span class="material-symbols-outlined">explore</span></span> GoGo</a>
            <nav class="nav-links">
                @auth
                    <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                @endauth
                @guest
                    <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Discover</a>
                @endguest
                <a class="{{ request()->routeIs('activities.*') ? 'active' : '' }}" href="{{ route('activities.index') }}">Experiences</a>
                @auth
                    <a class="{{ request()->routeIs('bookings.*') || request()->routeIs('checkout.*') || request()->routeIs('confirmation.*') ? 'active' : '' }}" href="{{ route('bookings.index') }}">Bookings</a>
                    <a class="{{ request()->routeIs('notifications.*') ? 'active' : '' }}" href="{{ route('notifications.index') }}">Alerts</a>
                @endauth
                @guest
                    <a href="{{ route('home') }}#about">About</a>
                @endguest
            </nav>
            <div class="nav-actions">
                @auth
                    <a class="profile-link" href="{{ route('profile.edit') }}">
                        @if(auth()->user()->profilePhotoUrl())
                            <img class="avatar" src="{{ auth()->user()->profilePhotoUrl() }}" alt="{{ auth()->user()->name }}">
                        @else
                            <span class="avatar avatar-fallback">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        @endif
                        <span>{{ auth()->user()->name }}</span>
                    </a>
                @else
                    <a class="btn ghost" href="{{ route('register') }}">Join Us</a>
                    <a class="btn" href="{{ route('login') }}">Sign In</a>
                @endauth
            </div>
        </div>
    </header>
    @if(session('status')) <div class="shell notice">{{ session('status') }}</div> @endif
    @if($errors->any())
        <div class="shell errors">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
    @endif
    @yield('content')
    <footer class="footer">
        <div class="shell" style="display:flex;justify-content:space-between;gap:24px;flex-wrap:wrap">
            <div><strong style="font-family:Montserrat;font-size:28px;color:var(--primary)">GoGo</strong><p>© GoGo Adventures. All rights reserved.</p></div>
            <div class="toolbar"><a>Terms</a><a>Privacy</a><a>Contact</a><a>Sitemap</a><a>Affiliates</a></div>
        </div>
    </footer>
    @yield('scripts')
</body>
</html>
