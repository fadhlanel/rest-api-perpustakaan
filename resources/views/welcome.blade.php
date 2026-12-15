<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="OurLibrary sedang dalam pemeliharaan.">
    <title>OurLibrary | Dalam Pemeliharaan</title>
    <style>
        :root {
            --paper: #f4f6f6;
            --ink: #111827;
            --muted: #4b5563;
            --line: #d7dddd;
            --orange: #f59e0b;
            --blue: #2563eb;
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { min-height: 100%; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            overflow-x: hidden;
            background-color: var(--paper);
            background-image:
                linear-gradient(30deg, transparent 48%, rgba(148, 163, 184, .08) 49%, transparent 50%),
                linear-gradient(150deg, transparent 48%, rgba(148, 163, 184, .08) 49%, transparent 50%);
            background-size: 96px 96px;
            color: var(--ink);
            font-family: 'Poppins', 'Nunito Sans', 'Segoe UI', system-ui, sans-serif;
            text-align: center;
        }
        main { width: min(100% - 2rem, 720px); padding: 3rem 0; }
        .illustration {
            width: min(100%, 360px);
            height: auto;
            margin: 0 auto 1.5rem;
        }
        .eyebrow {
            margin: 0 0 .75rem;
            font-size: clamp(.95rem, 2vw, 1.2rem);
            font-weight: 600;
            letter-spacing: .02em;
        }
        .credit {
            margin: 2.5rem 0 0;
            color: var(--muted);
            font-size: .875rem;
            font-weight: 600;
        }
        h1 {
            margin: 0;
            font-size: clamp(2rem, 6vw, 3.75rem);
            line-height: 1.05;
            letter-spacing: -.04em;
            font-weight: 800;
        }
        a {
            color: var(--blue);
            text-decoration: none;
        }
        a:focus-visible { outline: 3px solid var(--blue); outline-offset: 4px; }
        @media (max-width: 480px) {
            main { padding: 2rem 0; }
            .illustration { margin-bottom: 1rem; }
        }
        @media (prefers-reduced-motion: reduce) { * { scroll-behavior: auto !important; } }
    </style>
</head>
<body>
    <main>
        <svg class="illustration" viewBox="0 0 520 390" role="img" aria-labelledby="maintenance-title maintenance-desc">
            <title id="maintenance-title">Ilustrasi katalog perpustakaan sedang disiapkan</title>
            <desc id="maintenance-desc">Tumpukan buku dan tanaman kecil di atas meja.</desc>
            <rect x="82" y="293" width="356" height="18" rx="9" fill="#334155"/>
            <rect x="122" y="254" width="224" height="38" rx="5" fill="#1e5bb5" transform="rotate(-7 122 254)"/>
            <rect x="153" y="211" width="230" height="40" rx="5" fill="#f59e0b" transform="rotate(6 153 211)"/>
            <rect x="112" y="170" width="235" height="42" rx="5" fill="#0d1e3a" transform="rotate(-4 112 170)"/>
            <path d="M376 292c7-42 7-70-7-98 28 16 39 44 32 98z" fill="#22c55e"/>
            <path d="M378 257c22-32 42-39 62-39-8 29-27 45-62 49zM375 228c-20-28-39-35-57-31 8 27 26 39 57 42z" fill="#16a34a"/>
            <path d="M385 292v-91" stroke="#166534" stroke-width="7" stroke-linecap="round"/>
            <circle cx="385" cy="169" r="16" fill="#f59e0b"/>
            <path d="M385 130v-26M354 143l-18-18M416 143l18-18M342 172h-25M428 172h25" stroke="#f59e0b" stroke-width="7" stroke-linecap="round"/>
            <path d="M122 157c30-22 60-22 89 0" stroke="#2563eb" stroke-width="8" stroke-linecap="round" fill="none"/>
        </svg>
        <p class="eyebrow">FITUR PENCARIAN KATALOG PUBLIK</p>
        <h1>Website masih dalam tahap pengembangan</h1>
        <p class="credit">OurLibrary</p>
    </main>
</body>
</html>
