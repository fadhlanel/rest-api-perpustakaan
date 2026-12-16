@php
    $namaPerpustakaan = ($settings['nama_perpustakaan'] ?? '') !== '' && $settings['nama_perpustakaan'] !== 'OurLibrary'
        ? $settings['nama_perpustakaan']
        : 'Perpustakaan Cendekia';
    $namaSekolah = ($settings['nama_sekolah'] ?? '') !== '' && $settings['nama_sekolah'] !== 'SMK Negeri 6 Jember'
        ? $settings['nama_sekolah']
        : 'SMAN 1 Harapan';

    $pengumumanTampil = $pengumuman->isNotEmpty()
        ? $pengumuman
        : collect([
            [
                'judul' => 'Batas akhir pengembalian buku semester ganjil',
                'judul_mobile' => "Batas pengembalian buku\nsemester ganjil",
                'isi' => 'Seluruh buku pelajaran dan bacaan harap dikembalikan paling lambat 19 Desember 2026 sebelum pembagian rapor agar bebas tanggungan.',
                'isi_mobile' => "Harap dikembalikan paling lambat 19 Desember 2026\nsebelum pembagian rapor.",
                'tanggal' => '12 Desember 2026',
                'tanggal_ringkas' => '12 Des 2026',
                'datetime' => '2026-12-12',
            ],
            [
                'judul' => 'Tambahan 120 judul buku persiapan UTBK dan olimpiade',
                'judul_mobile' => '120 buku persiapan UTBK dan olimpiade',
                'isi' => 'Buku latihan soal dan pembahasan sudah tertata di Rak A-01 sampai A-05 dan dapat dicek langsung lewat kolom pencarian di atas.',
                'isi_mobile' => 'Tersedia di Rak A-01 sampai A-05.',
                'tanggal' => '4 Desember 2026',
                'tanggal_ringkas' => '4 Des 2026',
                'datetime' => '2026-12-04',
            ],
            [
                'judul' => 'Bebas denda keterlambatan selama pekan literasi',
                'judul_mobile' => 'Bebas denda selama pekan literasi',
                'isi' => 'Siswa yang mengembalikan buku terlambat pada 14–18 Desember 2026 dibebaskan dari denda harian sebagai bagian dari program tertib koleksi.',
                'isi_mobile' => 'Berlaku 14–18 Desember 2026 di meja sirkulasi.',
                'tanggal' => '1 Desember 2026',
                'tanggal_ringkas' => '1 Des 2026',
                'datetime' => '2026-12-01',
            ],
        ]);

    $utama = $pengumumanTampil->first();
    $pendukung = $pengumumanTampil->slice(1)->take(2)->values();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $namaPerpustakaan }} — katalog dan pencarian koleksi buku {{ $namaSekolah }}.">
    <title>{{ $namaPerpustakaan }} — {{ $namaSekolah }} | OurLibrary</title>
    @vite(['resources/css/public.css'])
</head>
<body class="flex min-h-screen flex-col bg-white font-body text-tinta antialiased">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-md focus:bg-primary focus:px-4 focus:py-2 focus:text-white focus:outline-none focus:ring-2 focus:ring-secondary">
        Langsung ke pencarian katalog
    </a>

    <header class="sticky top-0 z-30 bg-primary text-white">
        <div class="md:hidden">
            <div class="flex h-[60px] items-center px-4 py-2">
                <a href="#top" class="inline-flex h-11 items-center gap-2 rounded-lg py-1 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white text-tinta" aria-hidden="true">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M15.2 9.2c.6-2.4-.9-4.7-3.4-5.1-2.8-.5-5.6 1.6-6.1 4.6-.6 3.5 1.8 6.8 5.3 7.3 3.2.5 6.2-1.7 6.8-4.8"></path>
                            <path d="M10.2 10.3c-.4 1.3.4 2.7 1.7 3 1.4.3 2.7-.6 2.9-2"></path>
                            <path d="M12 15.8c0 2.1.7 3.8 2.2 4.9"></path>
                            <path d="M12 17.6c-2.2-.8-4.4.3-5.2 2.4 2.2.8 4.4-.3 5.2-2.4Z"></path>
                            <path d="M13.3 19.3c1.8-1.4 4.2-1.1 5.6.7-1.8 1.4-4.2 1.1-5.6-.7Z"></path>
                        </svg>
                    </span>
                    <span class="flex flex-col">
                        <span class="text-[15px] font-bold leading-[18.75px] text-white">{{ $namaPerpustakaan }}</span>
                        <span class="text-[12px] leading-[15px] tracking-[0.1px] text-primary-container">{{ $namaSekolah }}</span>
                    </span>
                </a>
            </div>
            <nav aria-label="Navigasi utama" class="flex h-[45px] items-center gap-1 border-t border-white/20 px-4">
                <a href="#katalog" class="inline-flex h-11 flex-1 items-center justify-center rounded-lg text-[13px] font-bold leading-[18px] text-white hover:text-amber focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">Katalog</a>
                <a href="#unduh-apk" class="inline-flex h-11 flex-1 items-center justify-center rounded-lg text-[13px] font-bold leading-[18px] text-white hover:text-amber focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">Unduh APK</a>
                <a href="#pengumuman" class="inline-flex h-11 flex-1 items-center justify-center rounded-lg text-[13px] font-bold leading-[18px] text-white hover:text-amber focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">Pengumuman</a>
                <a href="#kontak" class="inline-flex h-11 flex-1 items-center justify-center rounded-lg text-[13px] font-bold leading-[18px] text-white hover:text-amber focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">Kontak</a>
            </nav>
        </div>

        <div class="hidden md:block">
            <div class="mx-auto flex h-[72px] w-full max-w-[1200px] items-center justify-between px-8">
                <a href="#top" class="inline-flex h-11 items-center gap-2 rounded-lg py-0.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white text-tinta" aria-hidden="true">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M15.2 9.2c.6-2.4-.9-4.7-3.4-5.1-2.8-.5-5.6 1.6-6.1 4.6-.6 3.5 1.8 6.8 5.3 7.3 3.2.5 6.2-1.7 6.8-4.8"></path>
                            <path d="M10.2 10.3c-.4 1.3.4 2.7 1.7 3 1.4.3 2.7-.6 2.9-2"></path>
                            <path d="M12 15.8c0 2.1.7 3.8 2.2 4.9"></path>
                            <path d="M12 17.6c-2.2-.8-4.4.3-5.2 2.4 2.2.8 4.4-.3 5.2-2.4Z"></path>
                            <path d="M13.3 19.3c1.8-1.4 4.2-1.1 5.6.7-1.8 1.4-4.2 1.1-5.6-.7Z"></path>
                        </svg>
                    </span>
                    <span class="flex flex-col">
                        <span class="text-[15px] font-bold leading-[18.75px] text-white">{{ $namaPerpustakaan }}</span>
                        <span class="text-[12px] leading-[15px] tracking-[0.1px] text-primary-container">{{ $namaSekolah }}</span>
                    </span>
                </a>
                <nav aria-label="Navigasi utama" class="flex items-center gap-6">
                    <a href="#katalog" class="inline-flex h-11 items-center justify-center rounded-lg px-2 text-[15px] font-bold leading-5 text-white hover:text-amber focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">Katalog</a>
                    <a href="#unduh-apk" class="inline-flex h-11 items-center justify-center rounded-lg px-2 text-[15px] font-bold leading-5 text-white hover:text-amber focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">Unduh Aplikasi</a>
                    <a href="#pengumuman" class="inline-flex h-11 items-center justify-center rounded-lg px-2 text-[15px] font-bold leading-5 text-white hover:text-amber focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">Pengumuman</a>
                    <a href="#kontak" class="inline-flex h-11 items-center justify-center rounded-lg px-2 text-[15px] font-bold leading-5 text-white hover:text-amber focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">Kontak</a>
                </nav>
            </div>
        </div>
    </header>

    <main id="main-content" class="flex-1">
        <section id="top" class="border-b border-outline-subtle bg-white px-4 py-8 md:px-10 md:py-12">
            <div class="mx-auto w-full max-w-[1200px] md:px-8">
                <h1 class="max-w-[768px] font-headline text-[28px] font-bold leading-9 tracking-[-0.25px] text-tinta md:text-[40px] md:leading-[48px] md:tracking-[-0.5px]">
                    <span class="md:hidden">Jelajahi koleksi<br>buku perpustakaan<br>sekolah dengan mudah</span>
                    <span class="hidden md:inline">Jelajahi koleksi buku perpustakaan<br>sekolah dengan mudah</span>
                </h1>
                <div class="mt-2 pb-4 md:mt-4 md:pb-0">
                    <p class="font-body text-[15px] leading-[22px] text-on-surface-muted md:text-[16px] md:leading-6">
                        <span class="md:hidden">Lihat ketersediaan buku cetak di rak sebelum<br>berkunjung ke perpustakaan.</span>
                        <span class="hidden md:inline">Lihat ketersediaan buku cetak di rak sebelum berkunjung ke perpustakaan.</span>
                    </p>
                </div>

                <form id="catalog-search-form" role="search" action="{{ route('public.search') }}" method="GET" class="mt-2 flex w-full flex-col items-stretch gap-2 rounded-xl border border-outline bg-surface p-2 md:mt-8 md:max-w-[896px] md:flex-row md:items-center">
                    <div class="flex h-12 min-w-0 flex-1 items-center gap-2 rounded-lg border border-outline-subtle bg-white px-4">
                        <svg class="h-5 w-5 shrink-0 text-on-surface-muted" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.458" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="8.33" cy="8.33" r="5.83"></circle>
                            <path d="m12.7 12.7 3.6 3.6"></path>
                        </svg>
                        <label for="catalog-query" class="sr-only">Cari judul buku, penulis, atau mata pelajaran</label>
                        <input id="catalog-query" name="q" type="search" autocomplete="off" placeholder="Ketik judul buku, penulis, atau mata pelajaran..." class="h-11 w-full min-w-0 border-0 bg-transparent p-0 font-body text-[15px] leading-5 text-tinta placeholder:text-on-surface-muted focus:outline-none focus:ring-0 md:text-[16px]">
                    </div>

                    <div class="flex h-12 items-center gap-2 md:contents">
                        <div class="relative min-w-0 flex-1 md:w-[208px] md:flex-none">
                            <label for="catalog-category" class="sr-only">Filter kategori buku</label>
                            <select id="catalog-category" name="kategori" class="h-12 w-full appearance-none rounded-lg border border-outline-subtle bg-white py-0 pl-4 pr-10 text-[14px] leading-5 text-tinta focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary">
                                <option value="">Semua Kategori</option>
                                @foreach ($categories as $kategori)
                                    <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                                @endforeach
                            </select>
                            <svg class="pointer-events-none absolute right-2 top-1/2 h-[21px] w-[21px] -translate-y-1/2" viewBox="0 0 21 21" fill="none" stroke="#6b7280" stroke-width="1.575" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M6.3 8.4 10.5 12.6 14.7 8.4"></path>
                            </svg>
                        </div>
                        <button type="submit" class="inline-flex h-12 shrink-0 items-center justify-center rounded-lg bg-primary px-6 font-label text-[15px] font-bold leading-5 text-white transition-colors duration-150 hover:bg-secondary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary focus-visible:ring-offset-2 md:px-8">Cari</button>
                    </div>
                </form>

                <div class="mt-2 flex h-11 flex-wrap items-start gap-1 pt-2 md:mt-4 md:items-center md:gap-2 md:pt-0">
                    <span class="self-center pr-1 font-body text-[12px] leading-4 tracking-[0.1px] text-on-surface-muted md:text-[13px] md:font-bold md:leading-[18px] md:tracking-normal">Populer:</span>
                    @foreach ($featuredBooks->take(4) as $book)
                        <button type="button" data-quick-query="{{ $book['judul'] }}" class="relative h-9 items-center justify-center rounded-lg border border-outline-subtle bg-surface px-2 text-[12px] leading-4 tracking-[0.1px] text-tinta transition-colors duration-150 after:absolute after:inset-x-0 after:-inset-y-1 after:content-[''] hover:border-secondary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary md:h-11 md:px-4 md:text-[13px] md:font-bold md:leading-[18px] md:tracking-normal md:after:hidden {{ $loop->index >= 3 ? 'hidden md:inline-flex' : 'inline-flex' }}">
                            {{ \Illuminate\Support\Str::limit($book['judul'], 22) }}
                        </button>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="katalog" class="border-b border-outline-subtle bg-white px-4 py-8 md:px-10 md:py-12">
            <div class="mx-auto flex w-full max-w-[1200px] flex-col gap-1 md:gap-6 md:px-8">
                <div class="flex flex-col gap-1 md:flex-row md:items-end md:justify-between md:gap-6">
                    <div class="flex flex-col gap-1">
                        <h2 id="catalog-heading" class="font-headline text-[22px] font-semibold leading-[30px] tracking-[-0.15px] text-tinta md:text-[28px] md:font-bold md:leading-9 md:tracking-[-0.25px]">Sering dibaca &amp; rilisan terbaru</h2>
                        <p id="search-status-text" aria-live="polite" class="font-body text-[14px] leading-5 text-on-surface-muted md:text-[15px] md:leading-[22px]">
                            <span class="md:hidden">Menampilkan {{ min($featuredBooks->count(), 4) }} buku pilihan. Ketik kata kunci di atas untuk<br>mencari seluruh koleksi.</span>
                            <span class="hidden md:inline">Menampilkan {{ $featuredBooks->count() }} koleksi pilihan yang sering dibaca siswa dan rilisan terbaru di rak.</span>
                        </p>
                    </div>

                    <div role="group" aria-label="Filter koleksi" class="hidden items-center gap-1 md:flex">
                        <button type="button" data-collection-tab="all" aria-pressed="true" class="collection-tab inline-flex h-11 items-center justify-center rounded-lg border border-primary bg-primary px-4 font-label text-[13px] font-bold leading-[18px] text-on-primary transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">Semua ({{ $featuredBooks->count() }})</button>
                        <button type="button" data-collection-tab="popular" aria-pressed="false" class="collection-tab inline-flex h-11 items-center justify-center rounded-lg border border-outline-subtle bg-surface-card px-4 font-label text-[13px] font-bold leading-[18px] text-on-surface transition-colors duration-150 hover:border-secondary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">Sering Dibaca</button>
                        <button type="button" data-collection-tab="latest" aria-pressed="false" class="collection-tab inline-flex h-11 items-center justify-center rounded-lg border border-outline-subtle bg-surface-card px-4 font-label text-[13px] font-bold leading-[18px] text-on-surface transition-colors duration-150 hover:border-secondary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">Rilisan Terbaru</button>
                    </div>
                </div>

                <div id="state-loading" hidden class="grid grid-cols-2 gap-2 md:grid-cols-6 md:gap-4" aria-busy="true" aria-label="Memuat hasil pencarian">
                    @for ($i = 0; $i < 6; $i++)
                        <div class="flex h-[334.5px] flex-col rounded-xl border border-outline-subtle bg-white p-2 md:h-[380px] md:p-4 {{ $i >= 4 ? 'hidden md:flex' : 'flex' }}">
                            <div class="mb-2 aspect-[2/3] w-full animate-pulse rounded-lg bg-surface-muted md:mb-4"></div>
                            <div class="mb-2 h-4 w-3/4 animate-pulse rounded bg-surface-muted"></div>
                            <div class="h-3 w-1/2 animate-pulse rounded bg-surface-muted"></div>
                        </div>
                    @endfor
                </div>

                <div id="state-initial" hidden class="rounded-xl border border-outline-subtle bg-white p-8 text-center">
                    <h3 class="font-headline text-[18px] font-bold leading-[26px] text-tinta">Mulai cari koleksi perpustakaan</h3>
                    <p class="mx-auto mt-2 max-w-md font-body text-[15px] leading-[22px] text-on-surface-muted">Ketik judul buku, nama penulis, atau pilih kategori pada kolom pencarian di atas untuk melihat ketersediaan di rak.</p>
                </div>

                <div id="state-empty" hidden class="rounded-xl border border-outline-subtle bg-white p-8 text-center">
                    <h3 class="font-headline text-[18px] font-bold leading-[26px] text-tinta">Buku tidak ditemukan</h3>
                    <p class="mx-auto mt-2 max-w-md font-body text-[15px] leading-[22px] text-on-surface-muted">Coba periksa ejaan kata kunci, gunakan kata yang lebih singkat, atau ubah pilihan kategori ke Semua Kategori.</p>
                    <button type="button" id="reset-search-btn" class="mt-6 inline-flex h-11 items-center justify-center rounded-lg border border-outline bg-white px-6 font-label text-[15px] font-bold leading-5 text-primary transition-colors duration-150 hover:bg-secondary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">Tampilkan semua koleksi</button>
                </div>

                <div id="state-error" hidden class="rounded-xl border border-error bg-error-surface p-8 text-center">
                    <h3 class="font-headline text-[18px] font-bold leading-[26px] text-on-error-surface">Gagal memuat data katalog</h3>
                    <p class="mx-auto mt-2 max-w-md font-body text-[15px] leading-[22px] text-on-error-surface">Koneksi ke server katalog perpustakaan sedang terganggu. Silakan muat ulang dalam beberapa saat.</p>
                    <button type="button" id="retry-search-btn" class="mt-6 inline-flex h-11 items-center justify-center rounded-lg bg-error px-6 font-label text-[15px] font-bold leading-5 text-white transition-opacity duration-150 hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">Muat ulang katalog</button>
                </div>

                <div id="book-results-grid" class="grid grid-cols-2 gap-2 pt-3 md:grid-cols-6 md:gap-4 md:pt-0">
                    @forelse ($featuredBooks as $book)
                        <button type="button" data-book-id="{{ $book['id'] }}" class="book-card group relative h-[334.5px] flex-col rounded-xl border border-outline-subtle bg-white p-2 text-left transition-colors duration-150 hover:border-secondary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary focus-visible:ring-offset-2 md:h-[380px] md:p-4 {{ $loop->index >= 4 ? 'hidden md:flex' : 'flex' }}">
                            <div class="mb-2 flex aspect-[2/3] w-full shrink-0 items-center justify-center overflow-hidden rounded-lg border border-outline-subtle bg-surface-muted md:mb-4">
                                @if ($book['sampul'])
                                    <img src="{{ $book['sampul'] }}" alt="Sampul buku {{ $book['judul'] }}" loading="lazy" class="h-full w-full object-cover" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <span style="display: none" class="flex h-full w-full items-center justify-center px-2 text-center font-headline text-2xl text-primary">{{ \Illuminate\Support\Str::limit($book['judul'], 1, '') }}</span>
                                @else
                                    <span style="display: flex" class="flex h-full w-full items-center justify-center px-2 text-center font-headline text-2xl text-primary">{{ \Illuminate\Support\Str::limit($book['judul'], 1, '') }}</span>
                                @endif
                            </div>
                            <div class="flex min-h-0 flex-1 flex-col justify-between">
                                <div>
                                    <h3 class="line-clamp-1 font-title text-[15px] font-bold leading-5 text-tinta group-hover:text-secondary md:line-clamp-2 md:text-[18px] md:leading-[26px]">{{ $book['judul'] }}</h3>
                                    <p class="mt-1 line-clamp-1 font-body text-[12px] leading-4 tracking-[0.1px] text-on-surface-muted md:text-[14px] md:leading-5 md:tracking-normal">{{ $book['penulis'] }}</p>
                                </div>
                                <div class="flex items-center justify-between gap-1 border-t border-outline-subtle pt-1 md:pt-2">
                                    @if ($book['stok_tersedia'] > 0)
                                        <span class="inline-flex h-6 items-center rounded bg-success-surface px-1 py-1 font-body text-[12px] font-normal leading-4 tracking-[0.1px] text-on-success-surface md:px-2">Tersedia</span>
                                    @else
                                        <span class="inline-flex h-6 items-center rounded bg-error-surface px-1 py-1 font-body text-[12px] font-normal leading-4 tracking-[0.1px] text-on-error-surface md:px-2">Dipinjam</span>
                                    @endif
                                    <span class="font-body text-[12px] leading-4 tracking-[0.1px] text-on-surface-muted tabular-nums">Stok: {{ $book['stok_tersedia'] }}/{{ $book['stok'] }}</span>
                                </div>
                            </div>
                        </button>
                    @empty
                        <p class="col-span-full rounded-xl border border-outline-subtle bg-white px-4 py-8 text-center font-body text-[15px] leading-[22px] text-on-surface-muted">Belum ada koleksi buku yang dapat ditampilkan.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <section aria-label="Statistik perpustakaan" class="border-b border-outline-subtle bg-white px-4 py-6 md:px-10 md:py-8">
            <dl class="mx-auto grid w-full max-w-[1200px] grid-cols-3 items-center gap-2 md:gap-6 md:px-8">
                <div class="flex flex-col items-center gap-1 text-center md:flex-row md:items-baseline md:gap-4 md:text-left">
                    <dd class="font-headline text-[22px] font-semibold leading-[30px] tracking-[-0.15px] text-primary tabular-nums md:text-[28px] md:font-bold md:leading-9 md:tracking-[-0.25px]">{{ number_format($stats['total_judul'], 0, ',', '.') }}</dd>
                    <dt class="font-body text-[12px] leading-4 tracking-[0.1px] text-on-surface-muted md:text-[15px] md:leading-[22px] md:tracking-normal">
                        <span class="md:hidden">Judul koleksi</span>
                        <span class="hidden md:inline">Judul koleksi aktif</span>
                    </dt>
                </div>
                <div class="flex flex-col items-center gap-1 border-l border-outline-subtle pl-2 text-center md:flex-row md:items-baseline md:gap-4 md:pl-6 md:text-left">
                    <dd class="font-headline text-[22px] font-semibold leading-[30px] tracking-[-0.15px] text-primary tabular-nums md:text-[28px] md:font-bold md:leading-9 md:tracking-[-0.25px]">{{ number_format($stats['total_anggota'], 0, ',', '.') }}</dd>
                    <dt class="font-body text-[12px] leading-4 tracking-[0.1px] text-on-surface-muted md:text-[15px] md:leading-[22px] md:tracking-normal">
                        <span class="md:hidden">Anggota aktif</span>
                        <span class="hidden md:inline">Anggota terdaftar</span>
                    </dt>
                </div>
                <div class="flex flex-col items-center gap-1 border-l border-outline-subtle pl-2 text-center md:flex-row md:items-baseline md:gap-4 md:pl-6 md:text-left">
                    <dd class="font-headline text-[22px] font-semibold leading-[30px] tracking-[-0.15px] text-primary tabular-nums md:text-[28px] md:font-bold md:leading-9 md:tracking-[-0.25px]">{{ number_format($stats['peminjaman_bulan_ini'], 0, ',', '.') }}</dd>
                    <dt class="font-body text-[12px] leading-4 tracking-[0.1px] text-on-surface-muted md:text-[15px] md:leading-[22px] md:tracking-normal">
                        <span class="md:hidden">Pinjam bulan ini</span>
                        <span class="hidden md:inline">Peminjaman bulan ini</span>
                    </dt>
                </div>
            </dl>
        </section>

        <section class="border-b border-outline-subtle bg-white px-4 py-8 md:px-10 md:py-12">
            <div class="mx-auto flex w-full max-w-[1200px] flex-col gap-4 md:gap-8 md:px-8">
                <div class="flex flex-col gap-1 md:max-w-[672px]">
                    <h2 class="font-headline text-[22px] font-semibold leading-[30px] tracking-[-0.15px] text-tinta md:text-[28px] md:font-bold md:leading-9 md:tracking-[-0.25px]">
                        <span class="md:hidden">Cara meminjam buku</span>
                        <span class="hidden md:inline">Cara meminjam buku di perpustakaan</span>
                    </h2>
                    <p class="hidden font-body text-[15px] leading-[22px] text-on-surface-muted md:block">Tiga langkah singkat dari pencarian katalog hingga pengambilan di meja sirkulasi.</p>
                </div>

                <ol class="border-y border-outline-subtle">
                    <li class="flex flex-col gap-[5.5px] pb-4 pt-[20.5px] md:grid md:grid-cols-[112px_minmax(0,1fr)] md:gap-x-8 md:gap-y-0 md:py-[25px]">
                        <span class="block font-headline text-[13px] font-bold leading-[18px] text-primary md:text-[22px] md:font-semibold md:leading-[30px] md:tracking-[-0.15px]">
                            <span class="md:hidden">1. Cari buku</span>
                            <span class="hidden md:inline">Langkah 1</span>
                        </span>
                        <div class="md:max-w-[532px]">
                            <h3 class="hidden font-title text-[18px] font-bold leading-[26px] text-tinta md:block">Cari buku di katalog</h3>
                            <p class="font-body text-[14px] leading-5 text-on-surface-muted md:mt-1 md:text-[15px] md:leading-[22px]">
                                <span class="md:hidden">Cek stok dan kode rak di katalog.</span>
                                <span class="hidden md:inline">Periksa status ketersediaan dan catat kode rak sebelum berkunjung.</span>
                            </p>
                        </div>
                    </li>
                    <li class="flex flex-col gap-[5.5px] border-t border-outline-subtle pb-4 pt-[20.5px] md:grid md:grid-cols-[112px_minmax(0,1fr)] md:gap-x-8 md:gap-y-0 md:py-[25px]">
                        <span class="block font-headline text-[13px] font-bold leading-[18px] text-primary md:text-[22px] md:font-semibold md:leading-[30px] md:tracking-[-0.15px]">
                            <span class="md:hidden">2. Ajukan pinjam</span>
                            <span class="hidden md:inline">Langkah 2</span>
                        </span>
                        <div class="md:max-w-[532px]">
                            <h3 class="hidden font-title text-[18px] font-bold leading-[26px] text-tinta md:block">Ajukan pinjam</h3>
                            <p class="font-body text-[14px] leading-5 text-on-surface-muted md:mt-1 md:text-[15px] md:leading-[22px]">
                                <span class="md:hidden">Lewat aplikasi Android atau meja petugas.</span>
                                <span class="hidden md:inline">Ajukan peminjaman lewat aplikasi Android OurLibrary atau langsung di meja petugas.</span>
                            </p>
                        </div>
                    </li>
                    <li class="flex flex-col gap-[5.5px] border-t border-outline-subtle pb-4 pt-[20.5px] md:grid md:grid-cols-[112px_minmax(0,1fr)] md:gap-x-8 md:gap-y-0 md:py-[25px]">
                        <span class="block font-headline text-[13px] font-bold leading-[18px] text-primary md:text-[22px] md:font-semibold md:leading-[30px] md:tracking-[-0.15px]">
                            <span class="md:hidden">3. Ambil di perpustakaan</span>
                            <span class="hidden md:inline">Langkah 3</span>
                        </span>
                        <div class="md:max-w-[532px]">
                            <h3 class="hidden font-title text-[18px] font-bold leading-[26px] text-tinta md:block">Ambil di perpustakaan</h3>
                            <p class="font-body text-[14px] leading-5 text-on-surface-muted md:mt-1 md:text-[15px] md:leading-[22px]">
                                <span class="md:hidden">Tunjukkan kartu pelajar ke petugas sirkulasi.</span>
                                <span class="hidden md:inline">Tunjukkan kartu pelajar kepada petugas untuk verifikasi dan pencatatan tanggal kembali.</span>
                            </p>
                        </div>
                    </li>
                </ol>
            </div>
        </section>

        <section id="unduh-apk" class="border-b border-outline-subtle bg-white px-4 py-8 md:px-10 md:py-12">
            <div class="mx-auto w-full max-w-[1200px] md:px-8">
                <div class="flex flex-col gap-1 rounded-xl border border-outline-subtle bg-white px-4 pb-4 pt-[18px] md:grid md:grid-cols-[minmax(0,1fr)_335px] md:items-center md:gap-8 md:p-8">
                    <div class="flex flex-col gap-1 md:gap-2">
                        <span class="inline-flex h-6 w-fit items-center rounded bg-amber-surface px-2 py-1 font-body text-[12px] font-normal leading-4 tracking-[0.1px] text-on-amber-surface md:h-[26px] md:text-[13px] md:font-bold md:leading-[18px] md:tracking-normal">
                            <span class="md:hidden">Aplikasi Android</span>
                            <span class="hidden md:inline">Aplikasi Android Sekolah</span>
                        </span>

                        <div class="pt-1 md:pt-2">
                            <h2 class="font-headline text-[22px] font-semibold leading-[30px] tracking-[-0.15px] text-tinta md:text-[28px] md:font-bold md:leading-9 md:tracking-[-0.25px]">
                                <span class="md:hidden">Unduh OurLibrary APK</span>
                                <span class="hidden md:inline">Unduh OurLibrary untuk Android</span>
                            </h2>
                        </div>

                        <div class="pb-0 md:pb-4 md:max-w-[532px]">
                            <p class="font-body text-[14px] leading-5 text-on-surface-muted md:hidden">Pasang aplikasi di ponsel Android untuk melihat<br>riwayat pinjaman dan perpanjangan buku. Masuk<br>dengan akun anggota sekolah untuk mulai<br>meminjam.</p>
                            <p class="hidden font-body text-[15px] leading-[22px] text-on-surface-muted md:block">Pasang aplikasi OurLibrary di ponsel Android untuk melihat riwayat pinjaman,<br>menerima pengingat jatuh tempo, dan mengajukan perpanjangan. Masuk<br>menggunakan akun anggota sekolah untuk mulai meminjam buku.</p>
                        </div>

                        <dl class="flex flex-col gap-1 border-y border-outline-subtle pb-4 pt-7 md:grid md:grid-cols-3 md:gap-x-4 md:gap-y-4 md:py-4">
                            <div class="flex items-center justify-between gap-4 md:block">
                                <dt class="font-body text-[14px] leading-5 text-on-surface-muted md:text-[12px] md:leading-4 md:tracking-[0.1px]">
                                    <span class="md:hidden">Berkas</span>
                                    <span class="hidden md:inline">Nama berkas</span>
                                </dt>
                                <dd class="break-all text-right font-body text-[14px] leading-5 text-tinta md:mt-1 md:text-left md:font-bold md:text-[13px] md:leading-[18px]">{{ $apk['name'] }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4 md:block">
                                <dt class="font-body text-[14px] leading-5 text-on-surface-muted md:text-[12px] md:leading-4 md:tracking-[0.1px]">Versi &amp; ukuran</dt>
                                <dd class="text-right font-body text-[14px] leading-5 text-tinta tabular-nums md:mt-1 md:text-left md:font-bold md:text-[13px] md:leading-[18px]">v{{ $apk['version'] }} &middot; {{ $apk['size'] }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4 md:block">
                                <dt class="font-body text-[14px] leading-5 text-on-surface-muted md:text-[12px] md:leading-4 md:tracking-[0.1px]">
                                    <span class="md:hidden">Minimum Android</span>
                                    <span class="hidden md:inline">Minimum sistem</span>
                                </dt>
                                <dd class="text-right font-body text-[14px] leading-5 text-tinta md:mt-1 md:text-left md:font-bold md:text-[13px] md:leading-[18px]">
                                    <span class="md:hidden">{{ \Illuminate\Support\Str::before($apk['minimum'], ' (') }}</span>
                                    <span class="hidden md:inline">{{ $apk['minimum'] }}</span>
                                </dd>
                            </div>
                            <div class="flex items-center justify-between gap-4 md:block">
                                <dt class="font-body text-[14px] leading-5 text-on-surface-muted md:text-[12px] md:leading-4 md:tracking-[0.1px]">
                                    <span class="md:hidden">Rilis</span>
                                    <span class="hidden md:inline">Tanggal rilis</span>
                                </dt>
                                <dd class="text-right font-body text-[14px] leading-5 text-tinta md:mt-1 md:text-left md:font-bold md:text-[13px] md:leading-[18px]">{{ $apk['released'] ?? '-' }}</dd>
                            </div>
                            <div class="col-span-2 hidden md:block">
                                <dt class="font-body text-[12px] leading-4 tracking-[0.1px] text-on-surface-muted">Catatan pemasangan</dt>
                                <dd class="mt-1 font-body text-[14px] leading-5 text-tinta">Aktifkan izin sumber tidak dikenal di setelan ponsel sebelum memasang berkas.</dd>
                            </div>
                        </dl>

                        <p class="py-3 font-body text-[14px] leading-5 text-on-surface-muted md:hidden">Aktifkan izin sumber tidak dikenal di setelan ponsel sebelum memasang berkas.</p>

                        <div class="md:pt-4">
                            @if ($apk['url'])
                                <a href="{{ $apk['url'] }}" download class="inline-flex h-12 w-full items-center justify-center gap-2 rounded-lg bg-primary px-6 font-label text-[15px] font-bold leading-5 text-white transition-colors duration-150 hover:bg-secondary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary focus-visible:ring-offset-2 md:w-fit md:px-8">
                                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M10 2.5v10"></path>
                                        <path d="m5.8 8.5 4.2 4.2 4.2-4.2"></path>
                                        <path d="M2.5 16.5h15"></path>
                                    </svg>
                                    <span>Unduh APK{{ $apk['size'] !== '-' ? ' ('.$apk['size'].')' : '' }}</span>
                                </a>
                            @else
                                <span class="inline-flex h-12 w-full items-center justify-center rounded-lg border border-outline-subtle bg-surface-muted px-6 font-label text-[15px] font-bold leading-5 text-on-surface-muted md:w-fit">Berkas APK segera tersedia</span>
                            @endif
                        </div>
                    </div>

                    <div class="hidden flex-col items-center rounded-xl border border-outline-subtle bg-surface p-6 md:flex" role="img" aria-label="Kode QR untuk mengunduh OurLibrary APK">
                        <div class="flex h-[178px] w-[178px] items-center justify-center rounded-lg border border-outline-subtle bg-white p-4">
                            <img src="{{ asset('images/apk-qr.svg') }}" alt="" width="144" height="144" class="h-36 w-36">
                        </div>
                        <p class="mt-4 text-center font-label text-[13px] font-bold leading-[18px] text-tinta">Pindai dari kamera ponsel</p>
                        <p class="mt-1 text-center font-body text-[14px] leading-5 text-on-surface-muted">Tautan langsung ke berkas APK sekolah</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="pengumuman" class="border-b border-outline-subtle bg-white px-4 py-8 md:px-10 md:py-12">
            <div class="mx-auto flex w-full max-w-[1200px] flex-col gap-4 md:gap-6 md:px-8">
                <div class="flex flex-col gap-1">
                    <h2 class="font-headline text-[22px] font-semibold leading-[30px] tracking-[-0.15px] text-tinta md:text-[28px] md:font-bold md:leading-9 md:tracking-[-0.25px]">Pengumuman perpustakaan</h2>
                    <p class="hidden font-body text-[15px] leading-[22px] text-on-surface-muted md:block">Kabar terbaru seputar pengembalian buku, koleksi baru, dan kegiatan literasi sekolah.</p>
                </div>

                @php
                    $utamaPenuh = $utama['tanggal'] ?? '-';
                    $utamaRingkas = $utama['tanggal_ringkas'] ?? (!empty($utama['datetime'])
                        ? \Illuminate\Support\Carbon::parse($utama['datetime'])->locale('id')->translatedFormat('j M Y')
                        : $utamaPenuh);
                @endphp

                <article class="flex flex-col gap-1 rounded-xl bg-primary px-4 py-4 text-white md:px-8 md:pb-8 md:pt-10">
                    <div class="flex max-w-[672px] flex-col gap-1">
                        <div class="flex items-center justify-between gap-2 md:justify-start">
                            <span class="inline-flex h-6 items-center rounded bg-amber px-2 py-1 font-body text-[12px] font-normal leading-4 tracking-[0.1px] text-tinta md:h-[26px] md:text-[13px] md:font-bold md:leading-[18px] md:tracking-normal">Penting</span>
                            <time datetime="{{ $utama['datetime'] ?? '' }}" class="font-body text-[12px] leading-4 tracking-[0.1px] text-primary-container">
                                <span class="md:hidden">{{ $utamaRingkas }}</span>
                                <span class="hidden md:inline">{{ $utamaPenuh }}</span>
                            </time>
                        </div>
                        <h3 class="font-headline text-[22px] font-semibold leading-[30px] tracking-[-0.15px] text-white md:pt-1">
                            @if (!empty($utama['judul_mobile']))
                                <span class="md:hidden">{!! nl2br(e($utama['judul_mobile'])) !!}</span>
                                <span class="hidden md:inline">{{ $utama['judul'] ?? '-' }}</span>
                            @else
                                {{ $utama['judul'] ?? '-' }}
                            @endif
                        </h3>
                        <p class="font-body text-[14px] leading-5 text-primary-container md:text-[15px] md:leading-[22px]">
                            @if (!empty($utama['isi_mobile']))
                                <span class="md:hidden">{!! nl2br(e($utama['isi_mobile'])) !!}</span>
                                <span class="hidden md:inline">{!! nl2br(e($utama['isi'] ?? '')) !!}</span>
                            @else
                                {!! nl2br(e($utama['isi'] ?? '')) !!}
                            @endif
                        </p>
                    </div>
                </article>

                @if ($pendukung->isNotEmpty())
                    <div class="flex flex-col gap-2 md:grid md:grid-cols-2 md:gap-6">
                        @foreach ($pendukung as $item)
                            @php
                                $label = $loop->first ? 'Koleksi Baru' : 'Layanan';
                                $labelClass = $loop->first
                                    ? 'bg-secondary-container text-on-secondary-container'
                                    : 'bg-success-surface text-on-success-surface';
                                $meta = $loop->first ? 'Lokasi: Rak A-01 s.d. A-05' : 'Berlaku di Meja Sirkulasi';
                                $itemPenuh = $item['tanggal'] ?? '-';
                                $itemRingkas = $item['tanggal_ringkas'] ?? (!empty($item['datetime'])
                                    ? \Illuminate\Support\Carbon::parse($item['datetime'])->locale('id')->translatedFormat('j M Y')
                                    : $itemPenuh);
                            @endphp
                            <article class="flex flex-col justify-between gap-1 rounded-xl border border-outline-subtle bg-surface p-4 md:min-h-[190px] md:gap-4 md:p-6">
                                <div class="flex flex-col gap-1">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="inline-flex h-6 items-center rounded {{ $labelClass }} px-2 py-1 font-body text-[12px] font-normal leading-4 tracking-[0.1px] md:h-[26px] md:text-[13px] md:font-bold md:leading-[18px] md:tracking-normal">{{ $label }}</span>
                                        <time datetime="{{ $item['datetime'] ?? '' }}" class="font-body text-[12px] leading-4 tracking-[0.1px] text-on-surface-muted">
                                            <span class="md:hidden">{{ $itemRingkas }}</span>
                                            <span class="hidden md:inline">{{ $itemPenuh }}</span>
                                        </time>
                                    </div>
                                    <h3 class="font-title text-[15px] font-bold leading-5 text-tinta md:mt-1 md:text-[18px] md:leading-[26px]">
                                        @if (!empty($item['judul_mobile']))
                                            <span class="md:hidden">{{ $item['judul_mobile'] }}</span>
                                            <span class="hidden md:inline">{{ $item['judul'] ?? '-' }}</span>
                                        @else
                                            {{ $item['judul'] ?? '-' }}
                                        @endif
                                    </h3>
                                    <p class="font-body text-[14px] leading-5 text-on-surface-muted md:mt-1 md:text-[15px] md:leading-[22px]">
                                        @if (!empty($item['isi_mobile']))
                                            <span class="md:hidden">{{ $item['isi_mobile'] }}</span>
                                            <span class="hidden md:inline">{!! nl2br(e($item['isi'] ?? '')) !!}</span>
                                        @else
                                            {!! nl2br(e($item['isi'] ?? '')) !!}
                                        @endif
                                    </p>
                                </div>
                                <p class="hidden font-body text-[12px] leading-4 tracking-[0.1px] text-primary md:block">{{ $meta }}</p>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <section id="jam-layanan" class="border-b border-outline-subtle bg-white px-4 py-8 md:px-10 md:py-12">
            <div class="mx-auto w-full max-w-[1200px] md:px-8">
                <div class="flex flex-col gap-2 rounded-xl border border-outline-subtle bg-white p-4 md:grid md:grid-cols-[427px_minmax(0,1fr)] md:items-center md:gap-8 md:p-8">
                    <div class="flex flex-col gap-2">
                        <h2 class="font-headline text-[22px] font-semibold leading-[30px] tracking-[-0.15px] text-tinta md:text-[28px] md:font-bold md:leading-9 md:tracking-[-0.25px]">Jam layanan perpustakaan</h2>
                        <p class="hidden font-body text-[15px] leading-[22px] text-on-surface-muted md:block">
                            Kunjungi ruang baca dan meja sirkulasi pada jam operasional sekolah. Layanan peminjaman mandiri tetap dapat diajukan lewat aplikasi di luar jam buka.
                        </p>
                        <p class="hidden pt-2 font-label text-[13px] font-bold leading-[18px] text-primary md:block">Lantai 1 Gedung Utama &middot; {{ $namaSekolah }}</p>
                    </div>

                    <dl class="divide-y divide-outline-subtle rounded-xl border border-outline-subtle bg-surface md:px-6">
                        <div class="flex items-center justify-between gap-4 px-0 py-2 md:py-4">
                            <dt class="font-body text-[14px] leading-5 text-tinta md:text-[15px] md:leading-[22px]">Senin &ndash; Kamis</dt>
                            <dd class="font-body text-[14px] leading-5 text-primary tabular-nums md:font-bold md:text-[15px] md:leading-5">07.00 &ndash; 15.30 WIB</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 px-0 py-2 md:py-4">
                            <dt class="font-body text-[14px] leading-5 text-tinta md:text-[15px] md:leading-[22px]">Jumat</dt>
                            <dd class="font-body text-[14px] leading-5 text-primary tabular-nums md:font-bold md:text-[15px] md:leading-5">07.00 &ndash; 14.30 WIB</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 px-0 py-2 md:py-4">
                            <dt class="font-body text-[14px] leading-5 text-tinta md:text-[15px] md:leading-[22px]">Sabtu</dt>
                            <dd class="font-body text-[14px] leading-5 text-primary tabular-nums md:font-bold md:text-[15px] md:leading-5">08.00 &ndash; 12.00 WIB</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 px-0 py-2 md:py-4">
                            <dt class="font-body text-[14px] leading-5 text-on-surface-muted md:text-[15px] md:leading-[22px]">Istirahat petugas</dt>
                            <dd class="font-body text-[14px] leading-5 text-on-surface-muted tabular-nums md:text-[15px] md:leading-[22px]">12.00 &ndash; 12.30 WIB</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </section>

        <section id="faq" class="border-b border-outline-subtle bg-white px-4 py-8 md:px-10 md:py-12">
            <div class="mx-auto flex w-full max-w-[768px] flex-col gap-4 md:gap-8">
                <div class="flex flex-col gap-1 text-center">
                    <h2 class="font-headline text-[22px] font-semibold leading-[30px] tracking-[-0.15px] text-tinta md:text-[28px] md:font-bold md:leading-9 md:tracking-[-0.25px]">
                        <span class="md:hidden">Pertanyaan umum</span>
                        <span class="hidden md:inline">Pertanyaan yang sering diajukan</span>
                    </h2>
                    <p class="hidden font-body text-[15px] leading-[22px] text-on-surface-muted md:block">Informasi aturan peminjaman, denda, akun siswa, dan penggunaan aplikasi Android.</p>
                </div>

                <div class="divide-y divide-outline-subtle rounded-xl border border-outline-subtle bg-surface">
                    <details class="group" open>
                        <summary class="flex min-h-12 cursor-pointer list-none items-center justify-between gap-3 px-4 py-[14px] font-title text-[15px] font-bold leading-5 text-tinta hover:bg-surface-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary md:min-h-[58px] md:gap-6 md:px-6 md:py-4 md:text-[18px] md:leading-[26px]">
                            <span>Bagaimana cara meminjam buku?</span>
                            <svg class="h-4 w-4 shrink-0 text-on-surface-muted transition-transform duration-150 group-open:rotate-180 md:h-5 md:w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </summary>
                        <div class="px-4 pb-4 font-body text-[14px] leading-5 text-on-surface-muted md:px-6 md:pb-4 md:text-[15px] md:leading-[22px]">
                            <p>Cari buku di katalog ini untuk memastikan stok tersedia, lalu datangi meja sirkulasi dengan membawa kartu pelajar atau ajukan lewat aplikasi OurLibrary.</p>
                        </div>
                    </details>

                    <details class="group">
                        <summary class="flex min-h-12 cursor-pointer list-none items-center justify-between gap-3 px-4 py-[14px] font-title text-[15px] font-bold leading-5 text-tinta hover:bg-surface-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary md:min-h-[58px] md:gap-6 md:px-6 md:py-4 md:text-[18px] md:leading-[26px]">
                            <span>
                                <span class="md:hidden">Berapa denda keterlambatan?</span>
                                <span class="hidden md:inline">Berapa denda jika terlambat mengembalikan buku?</span>
                            </span>
                            <svg class="h-4 w-4 shrink-0 text-on-surface-muted transition-transform duration-150 group-open:rotate-180 md:h-5 md:w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </summary>
                        <div class="px-4 pb-4 font-body text-[14px] leading-5 text-on-surface-muted md:px-6 md:pb-4 md:text-[15px] md:leading-[22px]">
                            <p>Keterlambatan dikenakan denda Rp{{ number_format((int) $settings['tarif_denda_per_hari'], 0, ',', '.') }} per buku per hari kerja sekolah. Hari libur sekolah dan Minggu tidak dihitung.</p>
                        </div>
                    </details>

                    <details class="group">
                        <summary class="flex min-h-12 cursor-pointer list-none items-center justify-between gap-3 px-4 py-[14px] font-title text-[15px] font-bold leading-5 text-tinta hover:bg-surface-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary md:min-h-[58px] md:gap-6 md:px-6 md:py-4 md:text-[18px] md:leading-[26px]">
                            <span>
                                <span class="md:hidden">Apakah bisa perpanjang masa pinjam?</span>
                                <span class="hidden md:inline">Apakah masa pinjam buku bisa diperpanjang?</span>
                            </span>
                            <svg class="h-4 w-4 shrink-0 text-on-surface-muted transition-transform duration-150 group-open:rotate-180 md:h-5 md:w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </summary>
                        <div class="px-4 pb-4 font-body text-[14px] leading-5 text-on-surface-muted md:px-6 md:pb-4 md:text-[15px] md:leading-[22px]">
                            <p>Bisa, maksimal satu kali perpanjangan selama {{ $settings['durasi_perpanjangan'] }} hari melalui aplikasi Android sebelum tanggal jatuh tempo atau langsung ke petugas. Masa pinjam awal {{ $settings['durasi_peminjaman'] }} hari dengan batas {{ $settings['batas_buku'] }} buku per anggota.</p>
                        </div>
                    </details>

                    <details class="group">
                        <summary class="flex min-h-12 cursor-pointer list-none items-center justify-between gap-3 px-4 py-[14px] font-title text-[15px] font-bold leading-5 text-tinta hover:bg-surface-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary md:min-h-[58px] md:gap-6 md:px-6 md:py-4 md:text-[18px] md:leading-[26px]">
                            <span>
                                <span class="md:hidden">Bagaimana cara aktivasi akun?</span>
                                <span class="hidden md:inline">Bagaimana cara mendapatkan akun anggota?</span>
                            </span>
                            <svg class="h-4 w-4 shrink-0 text-on-surface-muted transition-transform duration-150 group-open:rotate-180 md:h-5 md:w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </summary>
                        <div class="px-4 pb-4 font-body text-[14px] leading-5 text-on-surface-muted md:px-6 md:pb-4 md:text-[15px] md:leading-[22px]">
                            <p>Siswa dan guru aktif terdaftar menggunakan NIS atau NIP. Minta kata sandi awal ke staf perpustakaan saat jam layanan.</p>
                        </div>
                    </details>

                    <details class="group">
                        <summary class="flex min-h-12 cursor-pointer list-none items-center justify-between gap-3 px-4 py-[14px] font-title text-[15px] font-bold leading-5 text-tinta hover:bg-surface-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary md:min-h-[58px] md:gap-6 md:px-6 md:py-4 md:text-[18px] md:leading-[26px]">
                            <span>Apakah aplikasi Android berbayar?</span>
                            <svg class="h-4 w-4 shrink-0 text-on-surface-muted transition-transform duration-150 group-open:rotate-180 md:h-5 md:w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </summary>
                        <div class="px-4 pb-4 font-body text-[14px] leading-5 text-on-surface-muted md:px-6 md:pb-4 md:text-[15px] md:leading-[22px]">
                            <p>Gratis untuk seluruh siswa dan guru. Unduh berkas APK dari halaman ini, lalu masuk atau daftar akun menggunakan NIS/NIP di aplikasi untuk mulai meminjam buku.</p>
                        </div>
                    </details>
                </div>
            </div>
        </section>
    </main>

    <footer id="kontak" class="bg-primary px-4 py-8 text-white md:px-10 md:py-12">
        <div class="mx-auto w-full max-w-[1200px] md:px-8">
            <div class="md:hidden">
                <p class="font-title text-[18px] font-bold leading-[26px] text-white">{{ $namaPerpustakaan }}</p>
                <p class="mt-1 font-body text-[14px] leading-5 text-primary-container">{{ $namaSekolah }} &middot; Jl. Pendidikan No. 14, Bandung</p>
                <p class="mb-1 mt-1 pb-5 pt-1 font-body text-[14px] leading-5 text-primary-container">perpus@sman1harapan.sch.id &middot; (022) 555-0142</p>
                <div class="border-t border-white/20 pt-4">
                    <p class="font-label text-[13px] font-bold leading-[18px] text-white">Didukung oleh OurLibrary</p>
                </div>
            </div>

            <div class="hidden md:block">
                <div class="grid grid-cols-3 gap-8 border-b border-white/20 pb-8">
                    <div class="flex flex-col gap-1">
                        <p class="font-title text-[18px] font-bold leading-[26px] text-white">{{ $namaPerpustakaan }}</p>
                        <p class="mt-1 font-body text-[14px] leading-5 text-primary-container">{{ $namaSekolah }}</p>
                        <p class="mt-1 pt-1 font-body text-[14px] leading-5 text-primary-container">Jl. Pendidikan No. 14, Kel. Sukamaju, Kota Bandung 40123</p>
                    </div>

                    <div class="flex flex-col gap-1">
                        <p class="font-label text-[15px] font-bold leading-5 text-white">Jam buka</p>
                        <p class="mt-1 pt-1 font-body text-[14px] leading-5 text-primary-container">Senin &ndash; Kamis: 07.00 &ndash; 15.30 WIB</p>
                        <p class="mt-1 font-body text-[14px] leading-5 text-primary-container">Jumat: 07.00 &ndash; 14.30 WIB</p>
                        <p class="mt-1 font-body text-[14px] leading-5 text-primary-container">Sabtu: 08.00 &ndash; 12.00 WIB</p>
                    </div>

                    <div class="flex flex-col gap-1">
                        <p class="font-label text-[15px] font-bold leading-5 text-white">Kontak perpustakaan</p>
                        <p class="mt-1 pt-1 font-body text-[14px] leading-5 text-primary-container">Email: perpus@sman1harapan.sch.id</p>
                        <p class="mt-1 font-body text-[14px] leading-5 text-primary-container">Telepon: (022) 555-0142</p>
                        <p class="mt-1 font-body text-[14px] leading-5 text-primary-container">Meja Sirkulasi: Lantai 1 Gedung Utama</p>
                    </div>
                </div>

                <div class="flex items-center justify-between gap-4 pt-6">
                    <p class="font-body text-[14px] leading-5 text-primary-container">Hak cipta {{ $namaPerpustakaan }} {{ $namaSekolah }}.</p>
                    <p class="font-label text-[13px] font-bold leading-[18px] text-white">Didukung oleh OurLibrary</p>
                </div>
            </div>
        </div>
    </footer>

    <div id="book-detail-modal" hidden role="dialog" aria-modal="true" aria-labelledby="modal-book-title" class="fixed inset-0 z-50 flex items-center justify-center bg-tinta/50 p-4">
        <div class="relative max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-xl border border-outline-subtle bg-white p-6">
            <div class="mb-4 flex items-start justify-between gap-4">
                <span id="modal-book-status" class="inline-flex items-center rounded bg-success-surface px-2 py-1 font-body text-[12px] leading-4 tracking-[0.1px] text-on-success-surface">Tersedia</span>
                <button type="button" id="close-modal-btn" aria-label="Tutup detail buku" class="inline-flex h-11 w-11 items-center justify-center rounded-lg border border-outline-subtle bg-white text-tinta hover:bg-surface-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18"></path>
                        <path d="m6 6 12 12"></path>
                    </svg>
                </button>
            </div>

            <div class="flex flex-col gap-6 sm:flex-row">
                <div class="flex aspect-[2/3] w-32 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-outline-subtle bg-surface-muted">
                    <img id="modal-book-cover" src="" alt="" class="h-full w-full object-cover" style="display: none">
                    <span id="modal-book-cover-fallback" class="flex h-full w-full items-center justify-center text-center font-headline text-3xl text-primary" style="display: flex"></span>
                </div>
                <div class="min-w-0 flex-1">
                    <h3 id="modal-book-title" class="font-headline text-[22px] font-semibold leading-[30px] tracking-[-0.15px] text-tinta"></h3>
                    <p id="modal-book-author" class="mt-1 font-body text-[14px] leading-5 text-on-surface-muted"></p>

                    <dl class="mt-4 space-y-1 font-body text-[14px] leading-5">
                        <div class="flex justify-between gap-4 border-b border-outline-subtle py-1">
                            <dt class="text-on-surface-muted">Kategori</dt>
                            <dd id="modal-book-category" class="text-right font-label text-tinta"></dd>
                        </div>
                        <div class="flex justify-between gap-4 border-b border-outline-subtle py-1">
                            <dt class="text-on-surface-muted">Jumlah eksemplar</dt>
                            <dd id="modal-book-copies" class="text-right font-label tabular-nums text-tinta"></dd>
                        </div>
                        <div class="flex justify-between gap-4 py-1">
                            <dt class="text-on-surface-muted">ISBN</dt>
                            <dd id="modal-book-isbn" class="text-right font-label tabular-nums text-tinta"></dd>
                        </div>
                    </dl>
                </div>
            </div>

            <p id="modal-book-description" class="mt-6 rounded-lg border border-outline-subtle bg-surface p-4 font-body text-[14px] leading-5 text-on-surface-muted"></p>

            <p class="mt-4 rounded-lg border border-outline-subtle bg-surface p-4 font-body text-[14px] leading-5 text-on-surface-muted">
                Untuk meminjam, tunjukkan kartu pelajar di meja sirkulasi atau ajukan lewat aplikasi Android OurLibrary.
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

            var firstFaq = document.querySelector('#faq details');
            var desktopQuery = window.matchMedia('(min-width: 768px)');

            function syncSearchPlaceholder() {
                queryInput.placeholder = desktopQuery.matches
                    ? 'Ketik judul buku, penulis, atau mata pelajaran...'
                    : 'Judul buku, penulis, atau mapel...';
            }

            syncSearchPlaceholder();

            if (typeof desktopQuery.addEventListener === 'function') {
                desktopQuery.addEventListener('change', syncSearchPlaceholder);
            }

            if (firstFaq && !desktopQuery.matches) {
                firstFaq.open = false;
            }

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
                    ? '<img src="' + escapeHtml(book.sampul) + '" alt="Sampul buku ' + escapeHtml(book.judul) + '" loading="lazy" class="h-full w-full object-cover" onerror="this.style.display=\'none\'; this.nextElementSibling.style.display=\'flex\';">' +
                      '<span style="display: none" class="flex h-full w-full items-center justify-center px-2 text-center font-headline text-2xl text-primary">' + initial + '</span>'
                    : '<span style="display: flex" class="flex h-full w-full items-center justify-center px-2 text-center font-headline text-2xl text-primary">' + initial + '</span>';

                return '<button type="button" data-book-id="' + Number(book.id) + '" class="book-card group relative flex h-[334.5px] flex-col rounded-xl border border-outline-subtle bg-white p-2 text-left transition-colors duration-150 hover:border-secondary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary focus-visible:ring-offset-2 md:h-[380px] md:p-4">' +
                    '<div class="mb-2 flex aspect-[2/3] w-full shrink-0 items-center justify-center overflow-hidden rounded-lg border border-outline-subtle bg-surface-muted md:mb-4">' + cover + '</div>' +
                    '<div class="flex min-h-0 flex-1 flex-col justify-between">' +
                        '<div>' +
                            '<h3 class="line-clamp-1 font-title text-[15px] font-bold leading-5 text-tinta group-hover:text-secondary md:line-clamp-2 md:text-[18px] md:leading-[26px]">' + escapeHtml(book.judul) + '</h3>' +
                            '<p class="mt-1 line-clamp-1 font-body text-[12px] leading-4 tracking-[0.1px] text-on-surface-muted md:text-[14px] md:leading-5 md:tracking-normal">' + escapeHtml(book.penulis) + '</p>' +
                        '</div>' +
                        '<div class="flex items-center justify-between gap-1 border-t border-outline-subtle pt-1 md:pt-2">' +
                            '<span class="inline-flex h-6 items-center rounded px-1 py-1 font-body text-[12px] font-normal leading-4 tracking-[0.1px] md:px-2 ' + badgeClass + '">' + badgeText + '</span>' +
                            '<span class="font-body text-[12px] leading-4 tracking-[0.1px] text-on-surface-muted tabular-nums">Stok: ' + Number(book.stok_tersedia) + '/' + Number(book.stok) + '</span>' +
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
