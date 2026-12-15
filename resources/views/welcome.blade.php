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
        h1 {
            margin: 0;
            font-size: clamp(2rem, 6vw, 3.75rem);
            line-height: 1.05;
            letter-spacing: -.04em;
            font-weight: 800;
        }
        .company {
            margin: 4.5rem 0 0;
            color: var(--ink);
            font-size: clamp(.95rem, 2vw, 1.2rem);
            font-weight: 600;
        }
        a {
            color: var(--blue);
            text-decoration: none;
        }
        a:focus-visible { outline: 3px solid var(--blue); outline-offset: 4px; }
        @media (max-width: 480px) {
            main { padding: 2rem 0; }
            .illustration { margin-bottom: 1rem; }
            .company { margin-top: 3rem; }
        }
        @media (prefers-reduced-motion: reduce) { * { scroll-behavior: auto !important; } }
    </style>
</head>
<body>
    <main>
        <svg class="illustration" viewBox="0 0 520 390" role="img" aria-labelledby="maintenance-title maintenance-desc">
            <title id="maintenance-title">Ilustrasi pemeliharaan website</title>
            <desc id="maintenance-desc">Petugas memperbaiki server perpustakaan.</desc>
            <rect x="86" y="275" width="348" height="24" rx="7" fill="#334155"/>
            <rect x="105" y="185" width="105" height="92" rx="8" fill="#64748b"/>
            <rect x="315" y="175" width="105" height="102" rx="8" fill="#94a3b8"/>
            <g fill="#22c55e"><rect x="120" y="204" width="12" height="7" rx="3"/><rect x="120" y="225" width="12" height="7" rx="3"/><rect x="330" y="196" width="12" height="7" rx="3"/><rect x="330" y="217" width="12" height="7" rx="3"/></g>
            <g stroke="#1e293b" stroke-width="8" stroke-linecap="round" fill="none"><path d="M158 185v-34h52"/><path d="M368 175v-36h-52"/><path d="M158 277v25"/><path d="M368 277v25"/></g>
            <path d="M222 178c0-39 31-71 69-71s69 32 69 71v35H222z" fill="#f8fafc" stroke="#cbd5e1" stroke-width="4"/>
            <circle cx="291" cy="97" r="44" fill="#f1b79b"/>
            <path d="M249 92c3-43 73-55 86-2-21-11-54-10-86 2z" fill="#f59e0b"/>
            <rect x="258" y="115" width="66" height="48" rx="14" fill="#0ea5e9"/>
            <path d="M258 163 205 249h61l25-58 30 58h64l-54-86" fill="#0284c7"/>
            <path d="M255 132 218 190" stroke="#f1b79b" stroke-width="18" stroke-linecap="round"/><path d="M326 134 370 203" stroke="#f1b79b" stroke-width="18" stroke-linecap="round"/>
            <path d="m198 237 27-34 29 22-29 35z" fill="#f59e0b"/><path d="m362 201 28 28-29 28-27-27z" fill="#f59e0b"/>
            <g fill="#f59e0b"><path d="m83 82 10 24 25 10-25 10-10 25-10-25-25-10 25-10z"/><path d="m431 104 7 17 18 7-18 7-7 18-7-18-18-7 18-7z"/></g>
        </svg>
        <p class="eyebrow">WE ARE COMING SOON</p>
        <h1>Website sedang dalam pemeliharaan!</h1>
        <p class="company">PT LAVACORP TEKNOLOGI INDONESIA</p>
    </main>
</body>
</html>
