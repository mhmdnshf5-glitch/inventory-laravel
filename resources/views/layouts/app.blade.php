<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Gudangku')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --h: 210;
            --p1: hsl(var(--h) 85% 64%);
            --p2: hsl(var(--h) 78% 46%);
            --p3: hsl(var(--h) 85% 91%);
            --g: linear-gradient(135deg, var(--p1), var(--p2));
            --bg: hsl(var(--h) 70% 96%);
            --card: #fff; --ink: #17163a; --muted: #6b7194; --line: #e6e8f5; --soft: #f6f7fd; --hover: #f1f6ff;
            --shadow: 0 2px 4px rgba(40,36,100,.05), 0 10px 28px rgba(40,36,100,.08);
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); color: var(--ink); font-size: 15px; }

        /* ---------- Sidebar ---------- */
        .sidebar {
            position: fixed; inset: 0 auto 0 0; width: 256px; z-index: 1040; display: flex; flex-direction: column;
            padding: 24px 14px; color: #c9d8f0; transition: transform .25s;
            background: radial-gradient(circle at 0 0, var(--p2) 0, transparent 55%), hsl(var(--h) 55% 13%);
        }
        .brand { display: flex; align-items: center; gap: 12px; color: #fff; font-weight: 800; font-size: 1.3rem; padding: 0 10px 26px; }
        .logo { width: 42px; height: 42px; border-radius: 13px; display: grid; place-items: center; font-size: 1.3rem; background: var(--g); box-shadow: 0 6px 16px rgba(0,0,0,.3); }
        .menu-label { font-size: .7rem; letter-spacing: .1em; text-transform: uppercase; color: #8fa6c4; padding: 4px 14px 8px; }
        .side-link {
            display: flex; align-items: center; gap: 12px; padding: 12px 14px; margin-bottom: 5px; border-radius: 14px;
            color: #c9d8f0; text-decoration: none; font-weight: 600; transition: .2s;
        }
        .side-link:hover { background: rgba(255,255,255,.09); color: #fff; transform: translateX(3px); }
        .side-link.active { background: linear-gradient(90deg, rgba(255,255,255,.22), rgba(255,255,255,.07)); color: #fff; box-shadow: 0 6px 18px rgba(0,0,0,.2); }
        .promo { margin-top: auto; border-radius: 16px; padding: 16px; background: rgba(255,255,255,.1); color: #fff; font-size: .85rem; margin-bottom: 12px; }

        /* ---------- Konten ---------- */
        .content { margin-left: 256px; min-height: 100vh; }
        .topbar {
            display: flex; align-items: center; gap: 12px; padding: 14px 30px; position: sticky; top: 0; z-index: 1030;
            background: color-mix(in srgb, var(--bg) 82%, transparent); backdrop-filter: blur(10px);
        }
        .topbar .title { font-weight: 700; font-size: 1.05rem; }
        .user-chip { margin-left: auto; display: flex; align-items: center; gap: 10px; font-weight: 600; font-size: .9rem; background: var(--card); padding: 5px 6px 5px 14px; border-radius: 999px; box-shadow: var(--shadow); }
        .avatar-sm { width: 34px; height: 34px; border-radius: 50%; display: grid; place-items: center; background: var(--g); color: #fff; font-weight: 800; }
        .page { padding: 8px 30px 30px; }
        .menu-btn { display: none; background: var(--card); border: 0; border-radius: 12px; padding: .4rem .75rem; box-shadow: var(--shadow); }
        .backdrop { display: none; }
        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); } .sidebar.open { transform: none; }
            .content { margin-left: 0; } .menu-btn { display: block; } .topbar { padding: 12px 16px; } .page { padding: 8px 16px 24px; }
            .backdrop.show { display: block; position: fixed; inset: 0; background: rgba(0,0,0,.5); z-index: 1035; }
        }

        /* ---------- Komponen umum ---------- */
        .card { border: 0; border-radius: 20px; box-shadow: var(--shadow); overflow: hidden; }
        .card-header { font-weight: 800; }
        .btn { border-radius: 12px; font-weight: 700; }
        .btn-primary { --bs-btn-bg: transparent; --bs-btn-border-color: transparent; --bs-btn-hover-border-color: transparent; --bs-btn-active-border-color: transparent;
            background: var(--g); border: 0; box-shadow: 0 6px 16px hsl(var(--h) 80% 50% / .35); transition: .2s; }
        .btn-primary:hover, .btn-primary:focus { background: var(--g); filter: brightness(1.08); transform: translateY(-2px); }
        .form-control, .form-select { border-radius: 12px; padding: .6rem .9rem; }
        .form-control:focus, .form-select:focus { border-color: var(--p1); box-shadow: 0 0 0 .2rem hsl(var(--h) 85% 64% / .2); }
        .table thead th { font-size: .72rem; text-transform: uppercase; letter-spacing: .07em; font-weight: 700; color: var(--muted); background: var(--soft); border-bottom: 0; padding: 13px 16px; }
        .table td { padding: 13px 16px; }
        .table-hover > tbody > tr:hover > * { --bs-table-hover-bg: var(--hover); }
        .badge { font-weight: 700; border-radius: 999px; padding: .4em .85em; }
        .text-bg-warning { background: var(--p2) !important; color: #fff !important; }
        .text-bg-success { background: var(--p3) !important; color: var(--p2) !important; }
        .text-bg-danger { background: var(--soft) !important; color: var(--p2) !important; border: 1px solid var(--p3); }
        .text-bg-light { background: var(--soft) !important; color: var(--muted) !important; }
        .form-card { background: #fff; border-radius: 20px; padding: 28px; max-width: 520px; box-shadow: var(--shadow); }
        .stat { background: #fff; border-radius: 20px; padding: 18px 20px; box-shadow: var(--shadow); }
        .stat-num { font-size: 1.9rem; font-weight: 800; line-height: 1.1; }
        .stat-warn .stat-num { color: var(--p2); }
        .sub { color: var(--muted); font-size: .88rem; }

        /* ---------- Dashboard, kartu, daftar (dipakai tahap berikutnya) ---------- */
        .hello h1 { margin: 0; font-size: 1.9rem; font-weight: 800; letter-spacing: -.02em; }
        .hello h1 span { background: var(--g); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .kpi { position: relative; overflow: hidden; color: #fff; border-radius: 20px; padding: 20px 22px; background: var(--g); box-shadow: 0 12px 26px rgba(0,0,0,.14); transition: .25s; animation: up .6s both; height: 100%; }
        .kpi:hover { transform: translateY(-5px) scale(1.01); }
        .kpi::before { content: ""; position: absolute; right: -30px; top: -30px; width: 120px; height: 120px; border-radius: 50%; background: rgba(255,255,255,.16); }
        .kpi .em { position: absolute; right: 16px; bottom: 8px; font-size: 2.6rem; }
        .kpi .n { font-size: 1.9rem; font-weight: 800; line-height: 1.1; margin-top: 8px; }
        .kpi .t { font-size: .85rem; opacity: .9; font-weight: 600; }
        .li { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 13px 22px; border-top: 1px solid var(--line); }
        .li .l { display: flex; align-items: center; gap: 12px; min-width: 0; }
        .li small { color: var(--muted); }
        .ab { width: 40px; height: 40px; border-radius: 12px; display: grid; place-items: center; font-size: 1.2rem; flex-shrink: 0; background: var(--p3); }
        .prog { height: 7px; border-radius: 99px; background: var(--line); overflow: hidden; margin-top: 6px; }
        .prog i { display: block; height: 100%; border-radius: 99px; }
        .pg { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 18px; }
        .pc { background: #fff; border-radius: 20px; box-shadow: var(--shadow); overflow: hidden; transition: .25s; animation: up .6s both; }
        .pc:hover { transform: translateY(-6px); }
        .ph { height: 96px; display: grid; place-items: center; font-size: 2.8rem; background: linear-gradient(135deg, hsl(var(--h) 90% 92%), hsl(var(--h) 90% 82%)); }
        .pb { padding: 14px 18px 18px; }
        .leg { display: flex; gap: 16px; flex-wrap: wrap; font-size: .82rem; color: var(--muted); padding: 0 22px 16px; }
        .leg i { display: inline-block; width: 10px; height: 10px; border-radius: 50%; margin-right: 6px; }
        .chip-f { border: 0; border-radius: 999px; padding: .45rem 1rem; font-weight: 700; font-size: .82rem; background: #fff; color: var(--muted); box-shadow: var(--shadow); text-decoration: none; }
        .chip-f.on { background: var(--g); color: #fff; }
        @keyframes up { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: none; } }
        @media (prefers-reduced-motion: reduce) { * { animation: none !important; transition: none !important; } }
        @media print { .sidebar, .topbar, .backdrop { display: none !important; } .content { margin-left: 0; } body { background: #fff; } }
    </style>
    @stack('styles')
</head>
<body>
    <aside class="sidebar" id="sidebar">
        <div class="brand"><span class="logo">📦</span> Gudangku</div>

        <div class="menu-label">Menu</div>
        <a class="side-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">🏠 Dashboard</a>
        <a class="side-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">🛍️ Produk</a>
        <a class="side-link {{ request()->routeIs('movements.*') ? 'active' : '' }}" href="{{ route('movements.index') }}">🔄 Pergerakan Stok</a>
        <a class="side-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">📈 Laporan</a>

        <div class="promo">✨ <b>Stok terpantau real-time.</b><br>Barang menipis langsung ditandai.</div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-light w-100">Keluar</button>
        </form>
    </aside>

    <div class="backdrop" id="backdrop"></div>

    <div class="content">
        <header class="topbar">
            <button class="menu-btn d-lg-none" id="menuBtn" type="button">☰</button>
            <span class="title">@yield('title', 'Gudangku')</span>
            @auth
                <div class="user-chip">
                    <span class="d-none d-sm-inline">{{ auth()->user()->name }}</span>
                    <span class="avatar-sm">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                </div>
            @endauth
        </header>

        <main class="page">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('backdrop');
        document.getElementById('menuBtn').addEventListener('click', () => {
            sidebar.classList.toggle('open');
            backdrop.classList.toggle('show');
        });
        backdrop.addEventListener('click', () => {
            sidebar.classList.remove('open');
            backdrop.classList.remove('show');
        });
    </script>
    @stack('scripts')
</body>
</html>