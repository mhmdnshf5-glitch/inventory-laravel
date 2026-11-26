<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Gudangku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --h: 210;
            --p1: hsl(var(--h) 85% 64%);
            --p2: hsl(var(--h) 78% 46%);
            --p3: hsl(var(--h) 85% 91%);
            --g: linear-gradient(135deg, var(--p1), var(--p2));
            --ink: #17163a; --muted: #6b7194;
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; color: var(--ink); background: hsl(var(--h) 70% 96%); }
        .shell { min-height: 100vh; display: grid; grid-template-columns: 1.1fr 1fr; }

        /* ---------- Panel kiri ---------- */
        .showcase {
            position: relative; overflow: hidden; color: #fff; padding: 48px; display: flex; flex-direction: column; justify-content: center;
            background: radial-gradient(circle at 15% 10%, var(--p2) 0, transparent 55%), radial-gradient(circle at 90% 95%, var(--p1) 0, transparent 45%), hsl(var(--h) 55% 13%);
        }
        .showcase::before, .showcase::after { content: ""; position: absolute; border-radius: 50%; background: rgba(255,255,255,.07); }
        .showcase::before { width: 320px; height: 320px; right: -90px; top: -90px; }
        .showcase::after { width: 220px; height: 220px; left: -60px; bottom: -60px; }
        .showcase > * { position: relative; z-index: 1; }
        .brand { display: flex; align-items: center; gap: 12px; font-weight: 800; font-size: 1.4rem; margin-bottom: 36px; }
        .logo { width: 46px; height: 46px; border-radius: 14px; display: grid; place-items: center; font-size: 1.4rem; background: var(--g); box-shadow: 0 8px 20px rgba(0,0,0,.3); }
        .showcase h1 { font-size: 2.4rem; font-weight: 800; letter-spacing: -.02em; line-height: 1.15; max-width: 440px; }
        .showcase p.lead { opacity: .8; max-width: 420px; margin: 14px 0 32px; }
        .feat { display: flex; align-items: center; gap: 14px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.12); backdrop-filter: blur(6px); border-radius: 16px; padding: 14px 18px; margin-bottom: 12px; max-width: 420px; }
        .feat .ic { width: 42px; height: 42px; border-radius: 12px; display: grid; place-items: center; font-size: 1.3rem; background: rgba(255,255,255,.16); flex-shrink: 0; }
        .feat b { display: block; font-size: .95rem; }
        .feat span { font-size: .82rem; opacity: .75; }

        /* ---------- Panel form ---------- */
        .formside { display: grid; place-items: center; padding: 32px 20px; }
        .box { width: 100%; max-width: 400px; background: #fff; border-radius: 24px; padding: 36px 32px; box-shadow: 0 2px 4px rgba(40,36,100,.05), 0 18px 44px rgba(40,36,100,.12); animation: up .6s both; }
        .box h2 { font-weight: 800; font-size: 1.6rem; margin-bottom: 4px; }
        .box .sub { color: var(--muted); margin-bottom: 26px; }
        .form-label { font-weight: 600; font-size: .88rem; }
        .form-control { border-radius: 12px; padding: .7rem .95rem; border: 1.5px solid #e3e8f5; }
        .form-control:focus { border-color: var(--p1); box-shadow: 0 0 0 .2rem hsl(var(--h) 85% 64% / .2); }
        .pw { position: relative; }
        .pw .form-control { padding-right: 3.2rem; }
        .pw button { position: absolute; right: 8px; top: 50%; transform: translateY(-50%); border: 0; background: none; font-size: 1.1rem; padding: 6px 10px; }
        .btn-login {
            width: 100%; border: 0; border-radius: 12px; padding: .8rem; font-weight: 700; color: #fff; background: var(--g);
            box-shadow: 0 8px 20px hsl(var(--h) 80% 50% / .35); transition: .2s;
        }
        .btn-login:hover { transform: translateY(-2px); filter: brightness(1.08); }
        .foot { text-align: center; color: var(--muted); font-size: .8rem; margin-top: 22px; }
        @keyframes up { from { opacity: 0; transform: translateY(18px); } to { opacity: 1; transform: none; } }
        @media (prefers-reduced-motion: reduce) { * { animation: none !important; transition: none !important; } }

        @media (max-width: 900px) {
            .shell { grid-template-columns: 1fr; }
            .showcase { display: none; }
            .formside { min-height: 100vh; background: radial-gradient(circle at 20% 0, var(--p3) 0, transparent 60%); }
        }
    </style>
</head>
<body>
    <div class="shell">
        <section class="showcase">
            <div class="brand"><span class="logo">📦</span> Gudangku</div>
            <h1>Kelola stok barang jadi lebih mudah.</h1>
            <p class="lead">Pantau barang, catat pergerakan stok, dan lihat laporan dalam satu tempat.</p>

            <div class="feat"><span class="ic">📊</span><div><b>Dashboard real-time</b><span>Ringkasan stok dan grafik langsung terlihat</span></div></div>
            <div class="feat"><span class="ic">🔄</span><div><b>Stok masuk dan keluar</b><span>Semua pergerakan tercatat rapi</span></div></div>
            <div class="feat"><span class="ic">⚠️</span><div><b>Peringatan stok menipis</b><span>Tahu barang mana yang perlu di-restock</span></div></div>
        </section>

        <section class="formside">
            <div class="box">
                <h2>Selamat datang 👋</h2>
                <p class="sub">Masuk untuk mengelola stok barangmu.</p>

                <form action="{{ route('login') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com"
                               class="form-control @error('email') is-invalid @enderror" autofocus>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <div class="pw">
                            <input type="password" name="password" id="password" placeholder="Masukkan password"
                                   class="form-control @error('password') is-invalid @enderror">
                            <button type="button" id="toggle" aria-label="Tampilkan password">👁️</button>
                        </div>
                        @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn-login">Masuk</button>
                </form>

                <div class="foot">© {{ date('Y') }} Gudangku · Sistem Inventory</div>
            </div>
        </section>
    </div>

    <script>
        const pw = document.getElementById('password');
        document.getElementById('toggle').addEventListener('click', () => {
            pw.type = pw.type === 'password' ? 'text' : 'password';
        });
    </script>
</body>
</html>