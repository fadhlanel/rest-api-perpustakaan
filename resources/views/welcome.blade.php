<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="OurLibrary — Perpustakaan Digital Modern. Kelola koleksi, pinjam buku, dan akses katalog kapan saja.">
    <title>{{ config('app.name', 'OurLibrary') }}</title>
    <style>
        :root {
            --navy: #0D1E3A;
            --blue: #1E5BB5;
            --blue-accent: #2563EB;
            --bg: #F6F8FB;
            --surface: #ffffff;
            --text: #1E293B;
            --text-muted: #64748B;
            --border: #E2E8F0;
            --success: #059669;
            --focus: #2563EB;
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --navy: #F8FAFC;
                --blue: #60A5FA;
                --blue-accent: #93C5FD;
                --bg: #0F172A;
                --surface: #1E293B;
                --text: #F1F5F9;
                --text-muted: #94A3B8;
                --border: #334155;
            }
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html { font-size: 16px; -webkit-text-size-adjust: 100%; }

        @font-face {
            font-family: 'OurLibraryFont';
            src: local('Inter'), local('SF Pro Display'), local('Segoe UI'), local('Roboto');
            font-weight: 100 900;
            font-display: swap;
        }

        body {
            font-family: 'OurLibraryFont', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
        }

        a { color: var(--blue); text-decoration: none; }
        a:hover { text-decoration: underline; }
        a:focus-visible { outline: 2px solid var(--focus); outline-offset: 2px; border-radius: 4px; }

        img { max-width: 100%; height: auto; display: block; }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 clamp(1rem, 5vw, 2rem);
        }

        /* Header */
        .site-header {
            background: var(--navy);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 800;
            font-size: 1.25rem;
            color: white;
            text-decoration: none;
            letter-spacing: -0.02em;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--blue), var(--blue-accent));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.25rem;
        }

        .nav-links {
            display: flex;
            gap: 0.5rem;
            list-style: none;
        }

        .nav-links a {
            color: rgba(255,255,255,0.8);
            font-weight: 500;
            font-size: 0.9375rem;
            padding: 0.5rem 0.75rem;
            border-radius: 6px;
            transition: color 0.15s ease, background 0.15s ease;
        }

        .nav-links a:hover {
            color: white;
            background: rgba(255,255,255,0.1);
            text-decoration: none;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.875rem 1.75rem;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.9375rem;
            border: 2px solid transparent;
            cursor: pointer;
            transition: all 0.15s ease;
            text-decoration: none;
        }

        .btn:active { transform: scale(0.98); }

        .btn-primary {
            background: var(--blue);
            color: white;
            border-color: var(--blue);
        }

        .btn-primary:hover {
            background: var(--blue-accent);
            border-color: var(--blue-accent);
            color: white;
            text-decoration: none;
        }

        .btn-outline {
            background: transparent;
            color: var(--blue);
            border-color: var(--blue);
        }

        .btn-outline:hover {
            background: var(--blue);
            color: white;
            text-decoration: none;
        }

        .btn-ghost {
            background: transparent;
            color: var(--text);
            border-color: transparent;
        }

        .btn-ghost:hover {
            background: var(--border);
            color: var(--text);
            text-decoration: none;
        }

        /* Hero */
        .hero {
            padding: clamp(4rem, 10vw, 7rem) 0;
            text-align: left;
            background: var(--navy);
            color: white;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                radial-gradient(circle at 20% 80%, rgba(30, 91, 181, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(37, 99, 235, 0.1) 0%, transparent 50%);
            pointer-events: none;
        }

        .hero-inner {
            position: relative;
            z-index: 1;
            max-width: 720px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1.25rem;
            background: rgba(30, 91, 181, 0.2);
            border: 1px solid rgba(30, 91, 181, 0.4);
            color: var(--blue-accent);
            border-radius: 9999px;
            font-size: 0.8125rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            text-transform: uppercase;
            margin-bottom: 1.5rem;
        }

        .hero h1 {
            font-size: clamp(2.5rem, 7vw, 4.5rem);
            font-weight: 800;
            line-height: 1.05;
            color: white;
            margin-bottom: 1.25rem;
            letter-spacing: -0.03em;
        }

        .hero p.lead {
            font-size: clamp(1.125rem, 2.5vw, 1.375rem);
            color: rgba(255,255,255,0.7);
            max-width: 55ch;
            margin: 0 0 2.5rem;
            line-height: 1.7;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
        }

        /* Stats Bar */
        .stats-bar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 3rem 0;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 2rem;
        }

        .stat-item {
            padding: 0.5rem 1rem;
        }

        .stat-value {
            font-size: clamp(2.5rem, 5vw, 3.5rem);
            font-weight: 800;
            color: var(--blue);
            line-height: 1.1;
            letter-spacing: -0.02em;
        }

        .stat-label {
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--text-muted);
            margin-top: 0.375rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* Features */
        .features {
            padding: clamp(4rem, 8vw, 6rem) 0;
            background: var(--bg);
        }

        .section-header {
            text-align: center;
            margin-bottom: 3.5rem;
        }

        .section-header h2 {
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 800;
            color: var(--navy);
            margin-bottom: 1rem;
            letter-spacing: -0.02em;
        }

        .section-header p {
            color: var(--text-muted);
            font-size: 1.125rem;
            max-width: 55ch;
            margin: 0 auto;
            line-height: 1.7;
        }

        .section-accent {
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, var(--blue), var(--blue-accent));
            margin: 1rem auto 0;
            border-radius: 2px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .feature-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 2.5rem 2rem;
            transition: all 0.2s ease;
            text-align: center;
        }

        .feature-card:hover {
            border-color: var(--blue);
            box-shadow: 0 20px 40px -20px rgb(30 91 181 / 0.2);
            transform: translateY(-4px);
        }

        .feature-icon {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            background: linear-gradient(135deg, var(--blue), var(--blue-accent));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.75rem;
            margin: 0 auto 1.25rem;
        }

        .feature-card h3 {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 0.75rem;
            letter-spacing: -0.01em;
        }

        .feature-card p {
            color: var(--text-muted);
            font-size: 1rem;
            line-height: 1.75;
        }

        /* CTA Section */
        .cta {
            background: var(--navy);
            color: white;
            padding: clamp(4rem, 8vw, 6rem) 0;
            text-align: center;
        }

        .cta h2 {
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 800;
            margin-bottom: 1rem;
            letter-spacing: -0.02em;
        }

        .cta p {
            color: rgba(255,255,255,0.7);
            font-size: 1.125rem;
            max-width: 55ch;
            margin: 0 auto 2.5rem;
            line-height: 1.7;
        }

        .cta .btn-primary {
            background: var(--blue-accent);
            border-color: var(--blue-accent);
        }

        .cta .btn-primary:hover {
            background: var(--blue);
            border-color: var(--blue);
        }

        .cta .btn-outline {
            border-color: rgba(255,255,255,0.3);
            color: white;
        }

        .cta .btn-outline:hover {
            background: rgba(255,255,255,0.1);
            border-color: white;
            color: white;
        }

        /* Footer */
        .site-footer {
            background: var(--navy);
            color: white;
            padding: 4rem 0 2rem;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr repeat(3, 1fr);
            gap: 3rem;
            margin-bottom: 3rem;
        }

        @media (max-width: 768px) {
            .footer-grid { grid-template-columns: 1fr 1fr; }
        }

        @media (max-width: 480px) {
            .footer-grid { grid-template-columns: 1fr; }
        }

        .footer-brand .logo {
            color: white;
            margin-bottom: 1rem;
        }

        .footer-brand p {
            color: rgba(255,255,255,0.6);
            font-size: 0.9375rem;
            line-height: 1.7;
            max-width: 300px;
        }

        .footer-column h4 {
            font-size: 0.8125rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: rgba(255,255,255,0.5);
            margin-bottom: 1.25rem;
        }

        .footer-column ul { list-style: none; }
        .footer-column li { margin-bottom: 0.75rem; }
        .footer-column a {
            color: rgba(255,255,255,0.8);
            font-size: 0.9375rem;
            transition: color 0.15s ease;
        }
        .footer-column a:hover {
            color: var(--blue-accent);
            text-decoration: none;
        }

        .footer-bottom {
            padding-top: 2rem;
            border-top: 1px solid rgba(255,255,255,0.1);
            text-align: center;
            color: rgba(255,255,255,0.4);
            font-size: 0.875rem;
        }

        /* Reduced motion */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        /* High contrast mode adjustments */
        @media (prefers-contrast: high) {
            :root { --border: var(--text); }
            .feature-card { border-width: 2px; }
            .btn { border-width: 3px; }
        }
    </style>
</head>
<body>
    <header class="site-header" role="banner">
        <div class="container header-inner">
            <a href="/" class="logo" aria-label="{{ config('app.name', 'OurLibrary') }} - Beranda">
                <span class="logo-icon" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/><path d="M8 10h12"/><path d="M8 14h12"/></svg>
                </span>
                <span>{{ config('app.name', 'OurLibrary') }}</span>
            </a>
            <nav aria-label="Navigasi utama">
                <ul class="nav-links">
                    <li><a href="#features">Fitur</a></li>
                    <li><a href="/catalog" target="_blank" rel="noopener">Katalog</a></li>
                    <li><a href="/login" target="_blank" rel="noopener" class="btn btn-ghost" style="padding: 0.5rem 1rem; font-size: 0.875rem;">Masuk</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section class="hero" aria-labelledby="hero-title">
            <div class="container">
                <div class="hero-inner">
                    <span class="hero-badge" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        Perpustakaan Digital Modern
                    </span>
                    <h1 id="hero-title">Kelola Perpustakaan dengan Mudah &amp; Efisien</h1>
                    <p class="lead">Platform manajemen perpustakaan terintegrasi untuk pencatatan buku, peminjaman digital, dan pelayanan anggota yang terpusat.</p>
                    <div class="hero-actions">
                        <a href="/catalog" class="btn btn-primary" target="_blank" rel="noopener">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                            Jelajahi Katalog
                        </a>
                        <a href="/login" class="btn btn-outline" target="_blank" rel="noopener">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/></polyline></svg>
                            Login Anggota
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section class="stats-bar" aria-label="Statistik perpustakaan">
            <div class="container">
                <div class="stats-grid">
                    <div class="stat-item">
                        <div class="stat-value" id="stat-books">—</div>
                        <div class="stat-label">Judul Buku Tersedia</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value" id="stat-members">—</div>
                        <div class="stat-label">Anggota Terdaftar</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value" id="stat-loans-today">—</div>
                        <div class="stat-label">Peminjaman Hari Ini</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value" id="stat-categories">—</div>
                        <div class="stat-label">Kategori Koleksi</div>
                    </div>
                </div>
            </div>
        </section>

        <section id="features" class="features" aria-labelledby="features-title">
            <div class="container">
                <header class="section-header">
                    <h2 id="features-title">Fitur Unggulan</h2>
                    <p>Dirancang untuk mempermudah pengelolaan perpustakaan dan meningkatkan pengalaman anggota.</p>
                    <div class="section-accent" aria-hidden="true"></div>
                </header>
                <div class="features-grid">
                    <article class="feature-card">
                        <div class="feature-icon" aria-hidden="true">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                        </div>
                        <h3>Katalog Digital Terpusat</h3>
                        <p>Kelola koleksi buku dengan metadata lengkap: judul, penulis, penerbit, ISBN, kategori, dan stok real-time.</p>
                    </article>
                    <article class="feature-card">
                        <div class="feature-icon" aria-hidden="true">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8"/><path d="M12 17v4"/></svg>
                        </div>
                        <h3>Sirkulasi Otomatis</h3>
                        <p>Proses peminjaman, pengembalian, perpanjangan, dan reservasi dengan validasi stok dan batas pinjam otomatis.</p>
                    </article>
                    <article class="feature-card">
                        <div class="feature-icon" aria-hidden="true">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        </div>
                        <h3>Manajemen Anggota</h3>
                        <p>Registrasi, verifikasi admin, status keanggotaan, riwayat pinjam, dan denda terintegrasi per akun.</p>
                    </article>
                    <article class="feature-card">
                        <div class="feature-icon" aria-hidden="true">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                        </div>
                        <h3>Notifikasi Real-time</h3>
                        <p>Pengiriman OTP email, pengingat jatuh tempo, status reservasi siap ambil, dan pengumuman perpustakaan.</p>
                    </article>
                    <article class="feature-card">
                        <div class="feature-icon" aria-hidden="true">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                        </div>
                        <h3>Laporan &amp; Analitik</h3>
                        <p>Dashboard admin dengan statistik sirkulasi, buku populer, anggota aktif, dan laporan denda yang bisa diekspor.</p>
                    </article>
                    <article class="feature-card">
                        <div class="feature-icon" aria-hidden="true">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8"/><path d="M12 17v4"/></svg>
                        </div>
                        <h3>Akses Multi-platform</h3>
                        <p>Aplikasi mobile (Flutter) untuk anggota, panel admin web, dan REST API untuk integrasi sistem eksternal.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="cta" aria-labelledby="cta-title">
            <div class="container">
                <h2 id="cta-title">Siap Memulai?</h2>
                <p>Bergabung dengan ratusan perpustakaan yang telah mempermudah manajemen koleksi dan pelayanan anggota.</p>
                <div class="hero-actions">
                    <a href="/catalog" class="btn btn-primary" target="_blank" rel="noopener">
                        Buka Katalog Publik
                    </a>
                    <a href="/login" class="btn btn-outline" target="_blank" rel="noopener">
                        Login untuk Anggota
                    </a>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer" role="contentinfo">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a href="/" class="logo" aria-label="{{ config('app.name', 'OurLibrary') }} - Beranda">
                        <span class="logo-icon" aria-hidden="true">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                        </span>
                        <span>{{ config('app.name', 'OurLibrary') }}</span>
                    </a>
                    <p>Platform manajemen perpustakaan digital modern untuk institusi pendidikan dan perpustakaan umum.</p>
                </div>
                <nav class="footer-column" aria-label="Produk">
                    <h4>Produk</h4>
                    <ul>
                        <li><a href="/catalog" target="_blank" rel="noopener">Katalog Buku</a></li>
                        <li><a href="/login" target="_blank" rel="noopener">Portal Anggota</a></li>
                        <li><a href="/admin" target="_blank" rel="noopener">Panel Admin</a></li>
                        <li><a href="/api/docs" target="_blank" rel="noopener">Dokumentasi API</a></li>
                    </ul>
                </nav>
                <nav class="footer-column" aria-label="Dukungan">
                    <h4>Dukungan</h4>
                    <ul>
                        <li><a href="/help" target="_blank" rel="noopener">Pusat Bantuan</a></li>
                        <li><a href="/contact" target="_blank" rel="noopener">Hubungi Kami</a></li>
                        <li><a href="/faq" target="_blank" rel="noopener">FAQ</a></li>
                        <li><a href="/status" target="_blank" rel="noopener">Status Sistem</a></li>
                    </ul>
                </nav>
                <nav class="footer-column" aria-label="Legal">
                    <h4>Legal</h4>
                    <ul>
                        <li><a href="/privacy" target="_blank" rel="noopener">Kebijakan Privasi</a></li>
                        <li><a href="/terms" target="_blank" rel="noopener">Syarat Layanan</a></li>
                        <li><a href="/cookies" target="_blank" rel="noopener">Kebijakan Cookie</a></li>
                    </ul>
                </nav>
            </div>
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} {{ config('app.name', 'OurLibrary') }}. Hak cipta dilindungi.</p>
            </div>
        </div>
    </footer>

    <script>
        // Fetch public stats from API (non-blocking)
        fetch('/api/v1/public/stats')
            .then(r => r.ok ? r.json() : Promise.reject())
            .then(data => {
                if (data.data) {
                    document.getElementById('stat-books').textContent = data.data.total_books?.toLocaleString('id-ID') ?? '—';
                    document.getElementById('stat-members').textContent = data.data.total_members?.toLocaleString('id-ID') ?? '—';
                    document.getElementById('stat-loans-today').textContent = data.data.loans_today?.toLocaleString('id-ID') ?? '—';
                    document.getElementById('stat-categories').textContent = data.data.total_categories?.toLocaleString('id-ID') ?? '—';
                }
            })
            .catch(() => {
                // Keep placeholders if API unavailable
            });
    </script>
</body>
</html>