<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $settings['nama_perpustakaan'] }} — katalog dan pencarian koleksi buku {{ $settings['nama_sekolah'] }}.">
    <title>{{ $settings['nama_perpustakaan'] }} — {{ $settings['nama_sekolah'] }} | OurLibrary</title>
    @vite(['resources/css/public.css'])
</head>
<body class="bg-surface text-on-surface font-body antialiased min-h-screen flex flex-col">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-md focus:left-md focus:z-50 focus:px-md focus:py-sm focus:bg-primary focus:text-on-primary focus:rounded-md focus:outline-none focus:ring-2 focus:ring-secondary">
        Langsung ke pencarian katalog
    </a>

    <header class="bg-primary text-on-primary sticky top-0 z-30">
        <div class="max-w-[1200px] mx-auto px-page-x md:px-page-x-desktop min-h-[72px] flex flex-col md:flex-row md:items-center justify-between gap-xs md:gap-lg py-xs md:py-0">
            <a href="#top" class="flex items-center gap-sm min-h-[44px] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-on-primary rounded-md">
                <span class="w-10 h-10 rounded-md bg-surface-card text-on-surface flex items-center justify-center shrink-0" aria-hidden="true">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15.2 9.2c.6-2.4-.9-4.7-3.4-5.1-2.8-.5-5.6 1.6-6.1 4.6-.6 3.5 1.8 6.8 5.3 7.3 3.2.5 6.2-1.7 6.8-4.8"></path>
                        <path d="M10.2 10.3c-.4 1.3.4 2.7 1.7 3 1.4.3 2.7-.6 2.9-2"></path>
                        <path d="M12 15.8c0 2.1.7 3.8 2.2 4.9"></path>
                        <path d="M12 17.6c-2.2-.8-4.4.3-5.2 2.4 2.2.8 4.4-.3 5.2-2.4Z"></path>
                        <path d="M13.3 19.3c1.8-1.4 4.2-1.1 5.6.7-1.8 1.4-4.2 1.1-5.6-.7Z"></path>
                    </svg>
                </span>
                <span class="flex flex-col">
                    <span class="font-label text-label-lg text-on-primary leading-tight">{{ $settings['nama_perpustakaan'] }}</span>
                    <span class="font-label text-label-sm text-primary-container leading-tight">{{ $settings['nama_sekolah'] }}</span>
                </span>
            </a>

            <nav aria-label="Navigasi utama" class="flex items-center gap-xs sm:gap-lg border-t border-on-primary/20 md:border-0 pt-xs md:pt-0">
                <a href="#katalog" class="flex-1 md:flex-none inline-flex items-center justify-center min-h-[44px] px-xs sm:px-sm font-label text-label-md md:text-label-lg text-on-primary hover:text-amber focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-on-primary rounded-md transition-colors duration-150">Katalog</a>
                <a href="#unduh-apk" class="flex-1 md:flex-none inline-flex items-center justify-center min-h-[44px] px-xs sm:px-sm font-label text-label-md md:text-label-lg text-on-primary hover:text-amber focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-on-primary rounded-md transition-colors duration-150">Unduh Aplikasi</a>
                <a href="#pengumuman" class="flex-1 md:flex-none inline-flex items-center justify-center min-h-[44px] px-xs sm:px-sm font-label text-label-md md:text-label-lg text-on-primary hover:text-amber focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-on-primary rounded-md transition-colors duration-150">Pengumuman</a>
                <a href="#kontak" class="flex-1 md:flex-none inline-flex items-center justify-center min-h-[44px] px-xs sm:px-sm font-label text-label-md md:text-label-lg text-on-primary hover:text-amber focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-on-primary rounded-md transition-colors duration-150">Kontak</a>
            </nav>
        </div>
    </header>

    <main id="main-content" class="flex-1">
        <section id="top" class="bg-surface-card border-b border-outline-subtle py-xl md:py-2xl">
            <div class="max-w-[1200px] mx-auto px-page-x md:px-page-x-desktop">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-lg xl:gap-xl items-center">
                    <div class="lg:col-span-8">
                        <p class="font-label text-label-md text-primary uppercase tracking-[.16em] mb-sm">FITUR PENCARIAN KATALOG PUBLIK</p>
                        <h1 class="font-display text-display-lg-mobile md:text-display-lg text-on-surface text-balance">
                            Website masih dalam tahap pengembangan
                        </h1>
                        <p class="font-body text-body-md md:text-body-lg text-on-surface-muted mt-sm md:mt-md max-w-prose text-pretty">
                            Jelajahi koleksi buku perpustakaan sekolah dengan mudah. Lihat ketersediaan buku cetak di rak sebelum berkunjung ke perpustakaan.
                        </p>

                        <form id="catalog-search-form" role="search" action="{{ route('public.search') }}" method="GET" class="mt-lg md:mt-xl flex flex-col md:flex-row items-stretch gap-sm p-sm bg-surface border border-outline rounded-lg">
                            <div class="flex-1 flex items-center gap-sm px-md min-h-[48px] bg-surface-card rounded-md border border-outline-subtle">
                                <svg class="w-5 h-5 text-on-surface-muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <path d="m21 21-4.3-4.3"></path>
                                </svg>
                                <label for="catalog-query" class="sr-only">Cari judul buku, penulis, atau mata pelajaran</label>
                                <input id="catalog-query" name="q" type="search" autocomplete="off" placeholder="Ketik judul buku, penulis, atau mata pelajaran..." class="w-full min-h-[44px] border-0 bg-transparent p-0 text-body-md md:text-body-lg text-on-surface placeholder:text-on-surface-muted focus:ring-0 focus:outline-none">
                            </div>

                            <div class="md:w-52 flex items-center">
                                <label for="catalog-category" class="sr-only">Filter kategori buku</label>
                                <select id="catalog-category" name="kategori" class="w-full min-h-[48px] px-md rounded-md border border-outline-subtle bg-surface-card text-body-sm font-label text-on-surface focus:outline-none focus:ring-2 focus:ring-secondary">
                                    <option value="">Semua Kategori</option>
                                    @foreach ($categories as $kategori)
                                        <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit" class="inline-flex items-center justify-center min-h-[48px] px-xl rounded-md bg-primary text-on-primary font-label text-label-lg hover:bg-secondary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary focus-visible:ring-offset-2 transition-colors duration-150">
                                Cari
                            </button>
                        </form>

                        <div class="mt-md flex flex-wrap items-center gap-sm">
                            <span class="font-label text-label-md text-on-surface-muted mr-xs">Populer:</span>
                            @foreach ($featuredBooks->take(4) as $book)
                                <button type="button" data-quick-query="{{ $book['judul'] }}" class="min-h-[44px] px-md rounded-md border border-outline-subtle bg-surface text-on-surface text-label-md font-label hover:border-secondary hover:text-secondary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary transition-colors duration-150">
                                    {{ \Illuminate\Support\Str::limit($book['judul'], 24) }}
                                </button>
                            @endforeach
                            @if ($featuredBooks->isEmpty())
                                <span class="text-body-sm text-on-surface-muted">Belum ada koleksi yang dapat dicari.</span>
                            @endif
                        </div>
                    </div>

                    <div class="lg:col-span-4 flex items-center justify-center">
                        <svg class="w-full max-w-[260px] md:max-w-[300px] lg:max-w-full h-auto" viewBox="0 0 520 390" role="img" aria-labelledby="hero-illustration-title hero-illustration-desc">
                            <title id="hero-illustration-title">Ilustrasi katalog perpustakaan</title>
                            <desc id="hero-illustration-desc">Tumpukan buku dan tanaman kecil di atas meja.</desc>
                            <rect x="82" y="293" width="356" height="18" rx="9" fill="#334155"></rect>
                            <rect x="122" y="254" width="224" height="38" rx="5" fill="#1e5bb5" transform="rotate(-7 122 254)"></rect>
                            <rect x="153" y="211" width="230" height="40" rx="5" fill="#f59e0b" transform="rotate(6 153 211)"></rect>
                            <rect x="112" y="170" width="235" height="42" rx="5" fill="#0d1e3a" transform="rotate(-4 112 170)"></rect>
                            <path d="M376 292c7-42 7-70-7-98 28 16 39 44 32 98z" fill="#22c55e"></path>
                            <path d="M378 257c22-32 42-39 62-39-8 29-27 45-62 49zM375 228c-20-28-39-35-57-31 8 27 26 39 57 42z" fill="#16a34a"></path>
                            <path d="M385 292v-91" stroke="#166534" stroke-width="7" stroke-linecap="round"></path>
                            <circle cx="385" cy="169" r="16" fill="#f59e0b"></circle>
                            <path d="M385 130v-26M354 143l-18-18M416 143l18-18M342 172h-25M428 172h25" stroke="#f59e0b" stroke-width="7" stroke-linecap="round"></path>
                            <path d="M122 157c30-22 60-22 89 0" stroke="#2563eb" stroke-width="8" stroke-linecap="round" fill="none"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </section>

        <section id="katalog" class="py-xl md:py-2xl border-b border-outline-subtle">
            <div class="max-w-[1200px] mx-auto px-page-x md:px-page-x-desktop">
                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-md mb-lg">
                    <div>
                        <h2 id="catalog-heading" class="font-headline text-headline-lg text-on-surface">Sering dibaca &amp; rilisan terbaru</h2>
                        <p id="search-status-text" aria-live="polite" class="text-body-md text-on-surface-muted mt-xs">
                            Menampilkan {{ $featuredBooks->count() }} koleksi pilihan yang sering dibaca siswa dan rilisan terbaru di rak.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-md">
                        <div role="group" aria-label="Filter koleksi" class="flex flex-wrap items-center gap-xs">
                            <button type="button" data-collection-tab="all" aria-pressed="true" class="collection-tab min-h-[44px] px-md rounded-md border text-label-md font-label border-primary bg-primary text-on-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary transition-colors duration-150">Semua ({{ $featuredBooks->count() }})</button>
                            <button type="button" data-collection-tab="popular" aria-pressed="false" class="collection-tab min-h-[44px] px-md rounded-md border text-label-md font-label border-outline-subtle bg-surface-card text-on-surface hover:bg-surface-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary transition-colors duration-150">Sering Dibaca</button>
                            <button type="button" data-collection-tab="latest" aria-pressed="false" class="collection-tab min-h-[44px] px-md rounded-md border text-label-md font-label border-outline-subtle bg-surface-card text-on-surface hover:bg-surface-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary transition-colors duration-150">Rilisan Terbaru</button>
                        </div>
                    </div>
                </div>

                <div id="state-initial" hidden class="bg-surface-card border border-outline-subtle rounded-lg p-xl text-center">
                    <div class="w-12 h-12 rounded-md bg-secondary-container text-secondary flex items-center justify-center mx-auto mb-md" aria-hidden="true">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.3-4.3"></path>
                        </svg>
                    </div>
                    <h3 class="font-title text-title-md text-on-surface">Mulai cari koleksi perpustakaan</h3>
                    <p class="text-body-md text-on-surface-muted mt-xs max-w-md mx-auto">
                        Ketik judul buku, nama penulis, atau pilih kategori pada kolom pencarian di atas untuk melihat ketersediaan di rak.
                    </p>
                </div>

                <div id="state-loading" hidden class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-md" aria-busy="true" aria-label="Memuat hasil pencarian">
                    @for ($i = 0; $i < 6; $i++)
                        <div class="bg-surface-card border border-outline-subtle rounded-lg p-md animate-pulse {{ $i >= 4 ? 'hidden lg:block' : '' }}">
                            <div class="w-full aspect-[2/3] bg-surface-muted rounded-md mb-md"></div>
                            <div class="h-4 bg-surface-muted rounded w-3/4 mb-sm"></div>
                            <div class="h-3 bg-surface-muted rounded w-1/2"></div>
                        </div>
                    @endfor
                </div>

                <div id="state-empty" hidden class="bg-surface-card border border-outline-subtle rounded-lg p-xl text-center">
                    <div class="w-12 h-12 rounded-md bg-amber-surface text-on-amber-surface flex items-center justify-center mx-auto mb-md" aria-hidden="true">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"></path>
                            <path d="m9 9 6 6"></path>
                            <path d="m15 9-6 6"></path>
                        </svg>
                    </div>
                    <h3 class="font-title text-title-md text-on-surface">Buku tidak ditemukan</h3>
                    <p class="text-body-md text-on-surface-muted mt-xs max-w-md mx-auto">
                        Coba periksa ejaan kata kunci, gunakan kata yang lebih singkat, atau ubah pilihan kategori ke Semua Kategori.
                    </p>
                    <button type="button" id="reset-search-btn" class="mt-lg inline-flex items-center justify-center min-h-[44px] px-lg rounded-md border border-outline bg-surface-card text-primary font-label text-label-lg hover:bg-secondary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary transition-colors duration-150">
                        Tampilkan semua koleksi
                    </button>
                </div>

                <div id="state-error" hidden class="bg-error-surface border border-error rounded-lg p-xl text-center">
                    <div class="w-12 h-12 rounded-md bg-surface-card text-error flex items-center justify-center mx-auto mb-md" aria-hidden="true">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" x2="12" y1="8" y2="12"></line>
                            <line x1="12" x2="12.01" y1="16" y2="16"></line>
                        </svg>
                    </div>
                    <h3 class="font-title text-title-md text-on-error-surface">Gagal memuat data katalog</h3>
                    <p class="text-body-md text-on-error-surface mt-xs max-w-md mx-auto">
                        Koneksi ke server katalog perpustakaan sedang terganggu. Silakan muat ulang dalam beberapa saat.
                    </p>
                    <button type="button" id="retry-search-btn" class="mt-lg inline-flex items-center justify-center min-h-[44px] px-lg rounded-md bg-error text-on-error font-label text-label-lg hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary transition-colors duration-150">
                        Muat ulang katalog
                    </button>
                </div>

                <div id="book-results-grid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-md items-stretch">
                    @forelse ($featuredBooks as $book)
                        <button type="button" data-book-id="{{ $book['id'] }}" class="book-card group text-left flex flex-col h-full bg-surface-card border border-outline-subtle rounded-lg p-sm md:p-md transition-colors duration-150">
 hover:border-secondary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary focus-visible:ring-offset-2">
                            <div class="w-full aspect-[2/3] bg-surface-muted rounded-md overflow-hidden mb-sm md:mb-md border border-outline-subtle flex items-center justify-center">
                                @if ($book['sampul'])
                                    <img src="{{ $book['sampul'] }}" alt="Sampul buku {{ $book['judul'] }}" loading="lazy" class="w-full h-full object-cover" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <span style="display: none" class="w-full h-full items-center justify-center text-primary font-headline text-2xl text-center px-2">{{ \Illuminate\Support\Str::limit($book['judul'], 1, '') }}</span>
                                @else
                                    <span style="display: flex" class="w-full h-full items-center justify-center text-primary font-headline text-2xl text-center px-2">{{ \Illuminate\Support\Str::limit($book['judul'], 1, '') }}</span>
                                @endif
                            </div>
                            <div class="flex flex-col flex-1 justify-between gap-sm">
                                <div>
                                    <h3 class="font-title text-label-lg md:text-title-md text-on-surface group-hover:text-secondary line-clamp-2">{{ $book['judul'] }}</h3>
                                    <p class="text-label-sm md:text-body-sm text-on-surface-muted mt-xs line-clamp-1">{{ $book['penulis'] }}</p>
                                </div>
                                <div class="pt-sm flex items-center justify-between gap-xs border-t border-outline-subtle">
                                    @if ($book['stok_tersedia'] > 0)
                                        <span class="inline-flex items-center px-sm py-xs rounded-sm bg-success-surface text-on-success-surface text-label-sm font-label">Tersedia</span>
                                    @else
                                        <span class="inline-flex items-center px-sm py-xs rounded-sm bg-error-surface text-on-error-surface text-label-sm font-label">Dipinjam</span>
                                    @endif
                                    <span class="text-label-sm text-on-surface-muted tabular-nums">Stok: {{ $book['stok_tersedia'] }}/{{ $book['stok'] }}</span>
                                </div>
                            </div>
                        </button>
                    @empty
                        <p class="col-span-full text-body-md text-on-surface-muted text-center py-xl bg-surface-card border border-outline-subtle rounded-lg">
                            Belum ada koleksi buku yang dapat ditampilkan.
                        </p>
                    @endforelse
                </div>
            </div>
        </section>

        <section aria-label="Statistik perpustakaan" class="py-xl bg-surface-card border-b border-outline-subtle">
            <div class="max-w-[1200px] mx-auto px-page-x md:px-page-x-desktop">
                <dl class="grid grid-cols-1 sm:grid-cols-3 gap-lg text-center sm:text-left">
                    <div class="flex flex-col sm:flex-row sm:items-baseline gap-xs sm:gap-md">
                        <dd class="font-headline text-headline-lg text-primary tabular-nums">{{ number_format($stats['total_judul'], 0, ',', '.') }}</dd>
                        <dt class="text-body-md text-on-surface-muted">Judul koleksi aktif</dt>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:items-baseline gap-xs sm:gap-md sm:border-l sm:border-outline-subtle sm:pl-lg">
                        <dd class="font-headline text-headline-lg text-primary tabular-nums">{{ number_format($stats['total_anggota'], 0, ',', '.') }}</dd>
                        <dt class="text-body-md text-on-surface-muted">Anggota terdaftar</dt>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:items-baseline gap-xs sm:gap-md sm:border-l sm:border-outline-subtle sm:pl-lg">
                        <dd class="font-headline text-headline-lg text-primary tabular-nums">{{ number_format($stats['peminjaman_bulan_ini'], 0, ',', '.') }}</dd>
                        <dt class="text-body-md text-on-surface-muted">Peminjaman bulan ini</dt>
                    </div>
                </dl>
            </div>
        </section>

        <section class="py-xl md:py-2xl bg-surface-card border-b border-outline-subtle">
            <div class="max-w-[1200px] mx-auto px-page-x md:px-page-x-desktop">
                <div class="max-w-2xl mb-lg md:mb-xl">
                    <h2 class="font-headline text-headline-lg text-on-surface">Cara meminjam buku di perpustakaan</h2>
                    <p class="text-body-md text-on-surface-muted mt-xs">Tiga langkah singkat dari pencarian katalog hingga pengambilan di meja sirkulasi.</p>
                </div>

                <ol class="divide-y divide-outline-subtle border-y border-outline-subtle">
                    <li class="py-lg flex flex-col md:flex-row md:items-baseline gap-sm md:gap-xl">
                        <span class="font-headline text-headline-md text-primary tabular-nums shrink-0 md:w-28">Langkah 1</span>
                        <div>
                            <h3 class="font-title text-title-md text-on-surface">Cari buku di katalog</h3>
                            <p class="text-body-md text-on-surface-muted mt-xs max-w-prose">Periksa status ketersediaan dan catat judul buku sebelum berkunjung.</p>
                        </div>
                    </li>
                    <li class="py-lg flex flex-col md:flex-row md:items-baseline gap-sm md:gap-xl">
                        <span class="font-headline text-headline-md text-primary tabular-nums shrink-0 md:w-28">Langkah 2</span>
                        <div>
                            <h3 class="font-title text-title-md text-on-surface">Ajukan pinjam</h3>
                            <p class="text-body-md text-on-surface-muted mt-xs max-w-prose">Ajukan peminjaman lewat aplikasi Android OurLibrary atau langsung di meja petugas.</p>
                        </div>
                    </li>
                    <li class="py-lg flex flex-col md:flex-row md:items-baseline gap-sm md:gap-xl">
                        <span class="font-headline text-headline-md text-primary tabular-nums shrink-0 md:w-28">Langkah 3</span>
                        <div>
                            <h3 class="font-title text-title-md text-on-surface">Ambil di perpustakaan</h3>
                            <p class="text-body-md text-on-surface-muted mt-xs max-w-prose">Tunjukkan kartu pelajar kepada petugas untuk verifikasi dan pencatatan tanggal kembali.</p>
                        </div>
                    </li>
                </ol>
            </div>
        </section>

        <section id="unduh-apk" class="py-xl md:py-2xl border-b border-outline-subtle">
            <div class="max-w-[1200px] mx-auto px-page-x md:px-page-x-desktop">
                <div class="bg-surface-card border border-outline-subtle rounded-lg p-lg md:p-xl grid grid-cols-1 lg:grid-cols-12 gap-xl items-center">
                    <div class="lg:col-span-8">
                        <span class="inline-flex items-center px-sm py-xs rounded-sm bg-amber-surface text-on-amber-surface font-label text-label-md">Aplikasi Android Sekolah</span>
                        <h2 class="font-headline text-headline-lg text-on-surface mt-md">Unduh {{ $settings['nama_perpustakaan'] }} untuk Android</h2>
                        <p class="text-body-md text-on-surface-muted mt-sm max-w-prose">
                            Pasang aplikasi {{ $settings['nama_perpustakaan'] }} di ponsel Android untuk melihat riwayat pinjaman, menerima pengingat jatuh tempo, dan mengajukan perpanjangan. Masuk menggunakan akun anggota sekolah untuk mulai meminjam buku.
                        </p>

                        <dl class="mt-lg grid grid-cols-2 sm:grid-cols-3 gap-md py-md border-y border-outline-subtle">
                            <div>
                                <dt class="text-label-sm text-on-surface-muted">Nama berkas</dt>
                                <dd class="font-label text-label-md text-on-surface mt-xs break-all">{{ $apk['name'] }}</dd>
                            </div>
                            <div>
                                <dt class="text-label-sm text-on-surface-muted">Versi &amp; ukuran</dt>
                                <dd class="font-label text-label-md text-on-surface tabular-nums mt-xs">v{{ $apk['version'] }} &middot; {{ $apk['size'] }}</dd>
                            </div>
                            <div>
                                <dt class="text-label-sm text-on-surface-muted">Minimum sistem</dt>
                                <dd class="font-label text-label-md text-on-surface mt-xs">{{ $apk['minimum'] }}</dd>
                            </div>
                            <div>
                                <dt class="text-label-sm text-on-surface-muted">Tanggal rilis</dt>
                                <dd class="font-label text-label-md text-on-surface mt-xs">{{ $apk['released'] ?? '-' }}</dd>
                            </div>
                            <div class="col-span-2">
                                <dt class="text-label-sm text-on-surface-muted">Catatan pemasangan</dt>
                                <dd class="text-body-sm text-on-surface mt-xs">Aktifkan izin sumber tidak dikenal di setelan ponsel sebelum memasang berkas.</dd>
                            </div>
                        </dl>

                        <div class="mt-lg flex flex-wrap items-center gap-md">
                            @if ($apk['url'])
                                <a href="{{ $apk['url'] }}" download class="inline-flex items-center justify-center gap-sm min-h-[48px] px-xl py-sm rounded-md bg-primary text-on-primary font-label text-label-lg hover:bg-secondary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary focus-visible:ring-offset-2 transition-colors duration-150">
                                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                        <polyline points="7 10 12 15 17 10"></polyline>
                                        <line x1="12" x2="12" y1="15" y2="3"></line>
                                    </svg>
                                    <span>Unduh APK{{ $apk['size'] !== '-' ? ' ('.$apk['size'].')' : '' }}</span>
                                </a>
                            @else
                                <span class="inline-flex items-center justify-center gap-sm min-h-[48px] px-xl py-sm rounded-md bg-surface-muted text-on-surface-muted font-label text-label-lg border border-outline-subtle">
                                    Berkas APK segera tersedia
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="lg:col-span-4 flex flex-col items-center justify-center p-lg bg-surface border border-outline-subtle rounded-lg text-center">
                        <div class="w-24 h-24 rounded-lg bg-secondary-container text-primary flex items-center justify-center" aria-hidden="true">
                            <svg class="w-12 h-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="6" y="2" width="12" height="20" rx="2.5"></rect>
                                <path d="M11 18h2"></path>
                                <path d="M12 6v6"></path>
                                <path d="m9.5 9.5 2.5 2.5 2.5-2.5"></path>
                            </svg>
                        </div>
                        <p class="font-label text-label-md text-on-surface mt-md">Aplikasi Android {{ $settings['nama_perpustakaan'] }}</p>
                        <p class="text-body-sm text-on-surface-muted mt-xs">Unduh langsung dari tombol di samping, lalu masuk dengan NIS/NIP dan kata sandi akun perpustakaan.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="pengumuman" class="py-xl md:py-2xl bg-surface-card border-b border-outline-subtle">
            <div class="max-w-[1200px] mx-auto px-page-x md:px-page-x-desktop">
                <div class="mb-lg md:mb-xl">
                    <h2 class="font-headline text-headline-lg text-on-surface">Pengumuman perpustakaan</h2>
                    <p class="text-body-md text-on-surface-muted mt-xs">Kabar terbaru seputar pengembalian buku, koleksi baru, dan kegiatan literasi sekolah.</p>
                </div>

                @if ($pengumuman->isNotEmpty())
                    @php
                        $utama = $pengumuman->first();
                    @endphp
                    <article class="bg-primary text-on-primary rounded-lg p-lg md:p-xl mb-lg flex flex-col md:flex-row md:items-center justify-between gap-lg">
                        <div class="max-w-2xl">
                            <div class="flex items-center gap-sm mb-sm">
                                <span class="px-sm py-xs rounded-sm bg-amber text-tinta font-label text-label-md">Penting</span>
                                <time datetime="{{ $utama['datetime'] }}" class="text-label-sm text-primary-container">{{ $utama['tanggal'] }}</time>
                            </div>
                            <h3 class="font-headline text-headline-md text-on-primary">{{ $utama['judul'] }}</h3>
                            <p class="text-body-md text-primary-container mt-xs">{!! nl2br(e($utama['isi'])) !!}</p>
                        </div>
                    </article>

                    @if ($pengumuman->count() > 1)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-lg">
                            @foreach ($pengumuman->slice(1) as $item)
                                @php
                                    $label = $loop->first ? 'Koleksi Baru' : 'Layanan';
                                    $labelClass = $loop->first
                                        ? 'bg-secondary-container text-on-secondary-container'
                                        : 'bg-success-surface text-on-success-surface';
                                @endphp
                                <article class="bg-surface border border-outline-subtle rounded-lg p-lg flex flex-col justify-between gap-md">
                                    <div>
                                        <div class="flex items-center justify-between gap-sm mb-sm">
                                            <span class="px-sm py-xs rounded-sm {{ $labelClass }} font-label text-label-md">{{ $label }}</span>
                                            <time datetime="{{ $item['datetime'] }}" class="text-label-sm text-on-surface-muted">{{ $item['tanggal'] }}</time>
                                        </div>
                                        <h3 class="font-title text-title-md text-on-surface">{{ $item['judul'] }}</h3>
                                        <p class="text-body-md text-on-surface-muted mt-xs">{!! nl2br(e($item['isi'])) !!}</p>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                @else
                    <div class="bg-surface border border-outline-subtle rounded-lg p-lg text-body-md text-on-surface-muted">
                        Belum ada pengumuman terbaru dari perpustakaan.
                    </div>
                @endif
            </div>
        </section>

        <section id="jam-layanan" class="py-xl md:py-2xl border-b border-outline-subtle">
            <div class="max-w-[1200px] mx-auto px-page-x md:px-page-x-desktop">
                <div class="bg-surface-card border border-outline-subtle rounded-lg p-lg md:p-xl grid grid-cols-1 lg:grid-cols-12 gap-xl items-center">
                    <div class="lg:col-span-5">
                        <h2 class="font-headline text-headline-lg text-on-surface">Jam layanan perpustakaan</h2>
                        <p class="text-body-md text-on-surface-muted mt-sm">
                            Kunjungi ruang baca dan meja sirkulasi pada jam operasional sekolah. Layanan peminjaman mandiri tetap dapat diajukan lewat aplikasi di luar jam buka.
                        </p>
                        <p class="font-label text-label-md text-primary mt-md">{{ $settings['nama_sekolah'] }}</p>
                    </div>

                    <div class="lg:col-span-7">
                        <dl class="divide-y divide-outline-subtle border border-outline-subtle rounded-md bg-surface px-lg">
                            <div class="py-md flex items-center justify-between gap-md">
                                <dt class="text-body-md font-label text-on-surface">Senin – Kamis</dt>
                                <dd class="font-label text-label-lg text-primary tabular-nums">07.00 – 15.30 WIB</dd>
                            </div>
                            <div class="py-md flex items-center justify-between gap-md">
                                <dt class="text-body-md font-label text-on-surface">Jumat</dt>
                                <dd class="font-label text-label-lg text-primary tabular-nums">07.00 – 14.30 WIB</dd>
                            </div>
                            <div class="py-md flex items-center justify-between gap-md">
                                <dt class="text-body-md font-label text-on-surface">Sabtu</dt>
                                <dd class="font-label text-label-lg text-primary tabular-nums">08.00 – 12.00 WIB</dd>
                            </div>
                            <div class="py-md flex items-center justify-between gap-md">
                                <dt class="text-body-md text-on-surface-muted">Istirahat petugas</dt>
                                <dd class="text-body-md text-on-surface-muted tabular-nums">12.00 – 12.30 WIB</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-xl md:py-2xl bg-surface-card border-b border-outline-subtle">
            <div class="max-w-[1200px] mx-auto px-page-x md:px-page-x-desktop">
                <div class="max-w-3xl mx-auto">
                    <div class="text-center mb-lg md:mb-xl">
                        <h2 class="font-headline text-headline-lg text-on-surface">Pertanyaan yang sering diajukan</h2>
                        <p class="text-body-md text-on-surface-muted mt-xs">Informasi aturan peminjaman, denda, akun siswa, dan penggunaan aplikasi Android.</p>
                    </div>

                    <div class="divide-y divide-outline-subtle border border-outline-subtle rounded-lg bg-surface">
                        <details class="group" open>
                            <summary class="flex items-center justify-between gap-md min-h-[52px] px-lg py-md cursor-pointer list-none font-title text-title-md text-on-surface hover:bg-surface-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary rounded-t-lg">
                                <span>Bagaimana cara meminjam buku?</span>
                                <svg class="w-5 h-5 text-on-surface-muted shrink-0 transition-transform duration-150 group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="6 9 12 15 18 9"></polyline>
                                </svg>
                            </summary>
                            <div class="px-lg pb-md pt-xs text-body-md text-on-surface-muted">
                                <p>Cari buku di katalog ini untuk memastikan stok tersedia, lalu datangi meja sirkulasi dengan membawa kartu pelajar atau ajukan lewat aplikasi {{ $settings['nama_perpustakaan'] }}.</p>
                            </div>
                        </details>

                        <details class="group">
                            <summary class="flex items-center justify-between gap-md min-h-[52px] px-lg py-md cursor-pointer list-none font-title text-title-md text-on-surface hover:bg-surface-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
                                <span>Berapa denda jika terlambat mengembalikan buku?</span>
                                <svg class="w-5 h-5 text-on-surface-muted shrink-0 transition-transform duration-150 group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="6 9 12 15 18 9"></polyline>
                                </svg>
                            </summary>
                            <div class="px-lg pb-md pt-xs text-body-md text-on-surface-muted">
                                <p>Keterlambatan dikenakan denda Rp{{ number_format((int) $settings['tarif_denda_per_hari'], 0, ',', '.') }} per buku per hari kerja sekolah. Hari libur sekolah dan Minggu tidak dihitung.</p>
                            </div>
                        </details>

                        <details class="group">
                            <summary class="flex items-center justify-between gap-md min-h-[52px] px-lg py-md cursor-pointer list-none font-title text-title-md text-on-surface hover:bg-surface-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
                                <span>Apakah masa pinjam buku bisa diperpanjang?</span>
                                <svg class="w-5 h-5 text-on-surface-muted shrink-0 transition-transform duration-150 group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="6 9 12 15 18 9"></polyline>
                                </svg>
                            </summary>
                            <div class="px-lg pb-md pt-xs text-body-md text-on-surface-muted">
                                <p>Bisa, maksimal satu kali perpanjangan selama {{ $settings['durasi_perpanjangan'] }} hari melalui aplikasi Android sebelum tanggal jatuh tempo atau langsung ke petugas. Masa pinjam awal {{ $settings['durasi_peminjaman'] }} hari dengan batas {{ $settings['batas_buku'] }} buku per anggota.</p>
                            </div>
                        </details>

                        <details class="group">
                            <summary class="flex items-center justify-between gap-md min-h-[52px] px-lg py-md cursor-pointer list-none font-title text-title-md text-on-surface hover:bg-surface-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
                                <span>Bagaimana cara mendapatkan akun anggota?</span>
                                <svg class="w-5 h-5 text-on-surface-muted shrink-0 transition-transform duration-150 group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="6 9 12 15 18 9"></polyline>
                                </svg>
                            </summary>
                            <div class="px-lg pb-md pt-xs text-body-md text-on-surface-muted">
                                <p>Siswa dan guru aktif terdaftar menggunakan NIS atau NIP. Minta kata sandi awal ke staf perpustakaan saat jam layanan.</p>
                            </div>
                        </details>

                        <details class="group">
                            <summary class="flex items-center justify-between gap-md min-h-[52px] px-lg py-md cursor-pointer list-none font-title text-title-md text-on-surface hover:bg-surface-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary rounded-b-lg">
                                <span>Apakah aplikasi Android berbayar?</span>
                                <svg class="w-5 h-5 text-on-surface-muted shrink-0 transition-transform duration-150 group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="6 9 12 15 18 9"></polyline>
                                </svg>
                            </summary>
                            <div class="px-lg pb-md pt-xs text-body-md text-on-surface-muted">
                                <p>Gratis untuk seluruh siswa dan guru. Unduh berkas APK dari halaman ini, lalu masuk atau daftar akun menggunakan NIS/NIP di aplikasi untuk mulai meminjam buku.</p>
                            </div>
                        </details>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer id="kontak" class="bg-primary text-on-primary py-xl md:py-2xl">
        <div class="max-w-[1200px] mx-auto px-page-x md:px-page-x-desktop">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-xl pb-xl border-b border-on-primary/20">
                <div>
                    <p class="font-title text-title-md text-on-primary">{{ $settings['nama_perpustakaan'] }}</p>
                    <p class="text-body-sm text-primary-container mt-xs">{{ $settings['nama_sekolah'] }}</p>
                    <p class="text-body-sm text-primary-container mt-sm">
                        Perpustakaan sekolah &middot; layanan katalog daring dan sirkulasi buku.
                    </p>
                </div>

                <div>
                    <p class="font-label text-label-lg text-on-primary">Jam buka</p>
                    <p class="text-body-sm text-primary-container mt-sm">Senin – Kamis: 07.00 – 15.30 WIB</p>
                    <p class="text-body-sm text-primary-container mt-xs">Jumat: 07.00 – 14.30 WIB</p>
                    <p class="text-body-sm text-primary-container mt-xs">Sabtu: 08.00 – 12.00 WIB</p>
                </div>

                <div>
                    <p class="font-label text-label-lg text-on-primary">Kontak perpustakaan</p>
                    <p class="text-body-sm text-primary-container mt-sm">WhatsApp: {{ $settings['whatsapp_nomor'] ?: '-' }}</p>
                    <p class="text-body-sm text-primary-container mt-xs">Meja Sirkulasi: Ruang Perpustakaan {{ $settings['nama_sekolah'] }}</p>
                </div>
            </div>

            <div class="pt-lg flex flex-col sm:flex-row items-start sm:items-center justify-between gap-sm text-body-sm text-primary-container">
                <p>Hak cipta {{ $settings['nama_perpustakaan'] }} {{ $settings['nama_sekolah'] }}.</p>
                <p class="font-label text-label-md text-on-primary">Didukung oleh OurLibrary</p>
            </div>
        </div>
    </footer>

    <div id="book-detail-modal" hidden role="dialog" aria-modal="true" aria-labelledby="modal-book-title" class="fixed inset-0 z-50 flex items-center justify-center p-md bg-on-surface/50">
        <div class="bg-surface-card border border-outline-subtle rounded-lg max-w-lg w-full p-lg relative max-h-[90vh] overflow-y-auto">
            <div class="flex items-start justify-between gap-md mb-md">
                <span id="modal-book-status" class="inline-flex items-center px-sm py-xs rounded-sm bg-success-surface text-on-success-surface text-label-md font-label">Tersedia</span>
                <button type="button" id="close-modal-btn" aria-label="Tutup detail buku" class="inline-flex items-center justify-center w-[44px] h-[44px] rounded-md border border-outline-subtle bg-surface-card text-on-surface hover:bg-surface-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18"></path>
                        <path d="m6 6 12 12"></path>
                    </svg>
                </button>
            </div>

            <div class="flex flex-col sm:flex-row gap-lg">
                <div class="w-32 aspect-[2/3] bg-surface-muted rounded-md overflow-hidden border border-outline-subtle shrink-0 flex items-center justify-center">
                    <img id="modal-book-cover" src="" alt="" class="w-full h-full object-cover" style="display: none">
                    <span id="modal-book-cover-fallback" class="w-full h-full items-center justify-center text-primary font-headline text-3xl" style="display: flex"></span>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 id="modal-book-title" class="font-headline text-headline-md text-on-surface"></h3>
                    <p id="modal-book-author" class="text-body-md text-on-surface-muted mt-xs"></p>

                    <dl class="mt-md space-y-xs text-body-sm">
                        <div class="flex justify-between gap-md py-xs border-b border-outline-subtle">
                            <dt class="text-on-surface-muted">Kategori</dt>
                            <dd id="modal-book-category" class="font-label text-on-surface text-right"></dd>
                        </div>
                        <div class="flex justify-between gap-md py-xs border-b border-outline-subtle">
                            <dt class="text-on-surface-muted">Jumlah eksemplar</dt>
                            <dd id="modal-book-copies" class="font-label text-on-surface tabular-nums text-right"></dd>
                        </div>
                        <div class="flex justify-between gap-md py-xs">
                            <dt class="text-on-surface-muted">ISBN</dt>
                            <dd id="modal-book-isbn" class="font-label text-on-surface tabular-nums text-right"></dd>
                        </div>
                    </dl>
                </div>
            </div>

            <p id="modal-book-description" class="mt-lg p-md rounded-md bg-surface text-body-sm text-on-surface-muted border border-outline-subtle"></p>

            <p class="mt-md p-md rounded-md bg-surface text-body-sm text-on-surface-muted border border-outline-subtle">
                Untuk meminjam, tunjukkan kartu pelajar di meja sirkulasi atau ajukan lewat aplikasi Android {{ $settings['nama_perpustakaan'] }}.
            </p>
        </div>
    </div>

    <script>
        (function () {
            var form = document.getElementById('catalog-search-form');
            var queryInput = document.getElementById('catalog-query');
            var categorySelect = document.getElementById('catalog-category');
            var statusText = document.getElementById('search-status-text');
            var gridEl = document.getElementById('book-results-grid');
            var stateInitial = document.getElementById('state-initial');
            var stateLoading = document.getElementById('state-loading');
            var stateEmpty = document.getElementById('state-empty');
            var stateError = document.getElementById('state-error');
            var collectionTabs = document.querySelectorAll('.collection-tab');
            var modal = document.getElementById('book-detail-modal');
            var closeModalBtn = document.getElementById('close-modal-btn');
            var searchUrl = @json(route('public.search'));
            var bookBaseUrl = @json(url('/buku'));
            var activeCollection = 'all';
            var lastRequest = 0;
            var lastFocused = null;

            function escapeHtml(value) {
                return String(value == null ? '' : value)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function setViewState(state) {
                gridEl.hidden = state !== 'results';
                stateInitial.hidden = state !== 'initial';
                stateLoading.hidden = state !== 'loading';
                stateEmpty.hidden = state !== 'empty';
                stateError.hidden = state !== 'error';
            }

            function setActiveTab(tab) {
                activeCollection = tab;
                collectionTabs.forEach(function (btn) {
                    var active = btn.getAttribute('data-collection-tab') === tab;
                    btn.setAttribute('aria-pressed', active ? 'true' : 'false');
                    btn.classList.toggle('border-primary', active);
                    btn.classList.toggle('bg-primary', active);
                    btn.classList.toggle('text-on-primary', active);
                    btn.classList.toggle('border-outline-subtle', !active);
                    btn.classList.toggle('bg-surface-card', !active);
                    btn.classList.toggle('text-on-surface', !active);
                });
            }

            function bookCardHtml(book) {
                var available = Number(book.stok_tersedia) > 0;
                var badgeClass = available
                    ? 'bg-success-surface text-on-success-surface'
                    : 'bg-error-surface text-on-error-surface';
                var badgeText = available ? 'Tersedia' : 'Dipinjam';
                var initial = escapeHtml((book.judul || '?').trim().charAt(0).toUpperCase());
                var cover = book.sampul
                    ? '<img src="' + escapeHtml(book.sampul) + '" alt="Sampul buku ' + escapeHtml(book.judul) + '" loading="lazy" class="w-full h-full object-cover" onerror="this.style.display=\'none\'; this.nextElementSibling.style.display=\'flex\';">' +
                      '<span style="display: none" class="w-full h-full items-center justify-center text-primary font-headline text-2xl text-center px-2">' + initial + '</span>'
                    : '<span style="display: flex" class="w-full h-full items-center justify-center text-primary font-headline text-2xl text-center px-2">' + initial + '</span>';

                return '<button type="button" data-book-id="' + Number(book.id) + '" class="book-card group text-left flex flex-col h-full bg-surface-card border border-outline-subtle rounded-lg p-sm md:p-md hover:border-secondary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary focus-visible:ring-offset-2 transition-colors duration-150">' +
                    '<div class="w-full aspect-[2/3] bg-surface-muted rounded-md overflow-hidden mb-sm md:mb-md border border-outline-subtle flex items-center justify-center">' + cover + '</div>' +
                    '<div class="flex flex-col flex-1 justify-between gap-sm">' +
                        '<div>' +
                            '<h3 class="font-title text-label-lg md:text-title-md text-on-surface group-hover:text-secondary line-clamp-2">' + escapeHtml(book.judul) + '</h3>' +
                            '<p class="text-label-sm md:text-body-sm text-on-surface-muted mt-xs line-clamp-1">' + escapeHtml(book.penulis) + '</p>' +
                        '</div>' +
                        '<div class="pt-sm flex items-center justify-between gap-xs border-t border-outline-subtle">' +
                            '<span class="inline-flex items-center px-sm py-xs rounded-sm ' + badgeClass + ' text-label-sm font-label">' + badgeText + '</span>' +
                            '<span class="text-label-sm text-on-surface-muted tabular-nums">Stok: ' + Number(book.stok_tersedia) + '/' + Number(book.stok) + '</span>' +
                        '</div>' +
                    '</div>' +
                '</button>';
            }

            function runSearch() {
                var requestId = ++lastRequest;
                var params = new URLSearchParams();
                var query = (queryInput.value || '').trim();

                if (query) {
                    params.set('q', query);
                }
                if (categorySelect.value) {
                    params.set('kategori', categorySelect.value);
                }
                params.set('tab', activeCollection);
                params.set('per_page', '12');

                setViewState('loading');
                statusText.textContent = 'Memuat hasil pencarian katalog...';

                fetch(searchUrl + (searchUrl.indexOf('?') === -1 ? '?' : '&') + params.toString(), {
                    headers: { 'Accept': 'application/json' }
                })
                    .then(function (response) {
                        if (!response.ok) {
                            throw new Error('Gagal memuat katalog');
                        }
                        return response.json();
                    })
                    .then(function (json) {
                        if (requestId !== lastRequest) {
                            return;
                        }
                        var books = Array.isArray(json.data) ? json.data : [];
                        if (books.length === 0) {
                            gridEl.innerHTML = '';
                            setViewState('empty');
                            statusText.textContent = 'Tidak ada buku yang cocok dengan pencarian Anda.';
                            return;
                        }
                        gridEl.innerHTML = books.map(bookCardHtml).join('');
                        setViewState('results');
                        statusText.textContent = 'Menampilkan ' + books.length + ' dari ' + (json.total || books.length) + ' koleksi yang ditemukan.';
                    })
                    .catch(function () {
                        if (requestId !== lastRequest) {
                            return;
                        }
                        setViewState('error');
                        statusText.textContent = 'Gagal memuat katalog. Silakan coba lagi.';
                    });
            }

            function scrollToCatalog() {
                var catalog = document.getElementById('katalog');
                if (!catalog) {
                    return;
                }
                var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                catalog.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
            }

            function setModalStatus(available) {
                var statusEl = document.getElementById('modal-book-status');
                statusEl.classList.remove('bg-success-surface', 'text-on-success-surface', 'bg-error-surface', 'text-on-error-surface');
                statusEl.classList.add(available ? 'bg-success-surface' : 'bg-error-surface');
                statusEl.classList.add(available ? 'text-on-success-surface' : 'text-on-error-surface');
                statusEl.textContent = available ? 'Tersedia' : 'Dipinjam';
            }

            function fillModal(book) {
                var cover = document.getElementById('modal-book-cover');
                var fallback = document.getElementById('modal-book-cover-fallback');
                var description = document.getElementById('modal-book-description');

                setModalStatus(Number(book.stok_tersedia) > 0);
                document.getElementById('modal-book-title').textContent = book.judul || '-';
                document.getElementById('modal-book-author').textContent = [book.penulis, book.penerbit].filter(Boolean).join(' · ');
                document.getElementById('modal-book-category').textContent = book.kategori || '-';
                document.getElementById('modal-book-copies').textContent = (book.stok_tersedia || 0) + ' dari ' + (book.stok || 0) + ' tersedia';
                document.getElementById('modal-book-isbn').textContent = book.isbn || '-';

                fallback.textContent = (book.judul || '?').trim().charAt(0).toUpperCase();
                fallback.style.display = 'flex';
                cover.style.display = 'none';
                cover.removeAttribute('src');
                if (book.sampul) {
                    cover.onload = function () {
                        cover.style.display = 'block';
                        fallback.style.display = 'none';
                    };
                    cover.onerror = function () {
                        cover.style.display = 'none';
                        fallback.style.display = 'flex';
                    };
                    cover.alt = 'Sampul buku ' + (book.judul || '');
                    cover.src = book.sampul;
                }

                if (book.deskripsi) {
                    description.textContent = book.deskripsi;
                    description.hidden = false;
                } else {
                    description.hidden = true;
                    description.textContent = '';
                }
            }

            function openModal(id) {
                lastFocused = document.activeElement;
                modal.hidden = false;
                document.body.style.overflow = 'hidden';
                closeModalBtn.focus();

                fetch(bookBaseUrl + '/' + encodeURIComponent(id), {
                    headers: { 'Accept': 'application/json' }
                })
                    .then(function (response) {
                        if (!response.ok) {
                            throw new Error('Gagal memuat detail buku');
                        }
                        return response.json();
                    })
                    .then(fillModal)
                    .catch(function () {
                        fillModal({ judul: 'Detail buku tidak tersedia', penulis: '-', kategori: '-', stok: 0, stok_tersedia: 0, isbn: '-' });
                    });
            }

            function closeModal() {
                if (modal.hidden) {
                    return;
                }
                modal.hidden = true;
                document.body.style.overflow = '';
                if (lastFocused && typeof lastFocused.focus === 'function') {
                    lastFocused.focus();
                }
            }

            form.addEventListener('submit', function (event) {
                event.preventDefault();
                runSearch();
            });

            collectionTabs.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var tab = btn.getAttribute('data-collection-tab');
                    if (tab === activeCollection) {
                        return;
                    }
                    setActiveTab(tab);
                    runSearch();
                });
            });

            document.querySelectorAll('[data-quick-query]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    queryInput.value = btn.getAttribute('data-quick-query') || '';
                    categorySelect.value = '';
                    setActiveTab('all');
                    runSearch();
                    scrollToCatalog();
                });
            });

            document.getElementById('reset-search-btn').addEventListener('click', function () {
                queryInput.value = '';
                categorySelect.value = '';
                setActiveTab('all');
                runSearch();
            });

            document.getElementById('retry-search-btn').addEventListener('click', runSearch);

            gridEl.addEventListener('click', function (event) {
                var card = event.target.closest('[data-book-id]');
                if (card) {
                    openModal(card.getAttribute('data-book-id'));
                }
            });

            closeModalBtn.addEventListener('click', closeModal);

            modal.addEventListener('click', function (event) {
                if (event.target === modal) {
                    closeModal();
                }
            });

            document.addEventListener('keydown', function (event) {
                if (modal.hidden) {
                    return;
                }
                if (event.key === 'Escape') {
                    closeModal();
                    return;
                }
                if (event.key === 'Tab') {
                    var focusables = modal.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
                    if (focusables.length === 0) {
                        return;
                    }
                    var first = focusables[0];
                    var last = focusables[focusables.length - 1];
                    if (event.shiftKey && document.activeElement === first) {
                        event.preventDefault();
                        last.focus();
                    } else if (!event.shiftKey && document.activeElement === last) {
                        event.preventDefault();
                        first.focus();
                    }
                }
            });
        })();
    </script>
</body>
</html>
