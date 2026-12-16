@php
    $namaPerpustakaan = ($settings['nama_perpustakaan'] ?? '') !== '' && $settings['nama_perpustakaan'] !== 'OurLibrary'
        ? $settings['nama_perpustakaan']
        : 'Perpustakaan Cendekia';
    $namaSekolah = ($settings['nama_sekolah'] ?? '') !== '' && $settings['nama_sekolah'] !== 'SMK Negeri 6 Jember'
        ? $settings['nama_sekolah']
        : 'SMAN 1 Harapan';

    $homeUrl = route('home');
    $kategoriNama = $buku->kategori?->nama ?? 'Umum';
    $penulisNama = $buku->penulis?->nama ?? '-';
    $penerbitNama = $buku->penerbit?->nama ?? '-';
    $sinopsis = $buku->sinopsis ?: $buku->ringkasan ?: $buku->deskripsi ?: 'Belum ada sinopsis untuk buku ini.';
    $tersedia = $buku->stok_tersedia > 0;
    $ratingBulat = (int) round($rataRating);
    $sampulUrl = $buku->sampul ? route('v1.buku.sampul', ['buku' => $buku->id]) : null;
    $judulAwal = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(trim($buku->judul), 0, 1));
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Detail buku {{ $buku->judul }} karya {{ $penulisNama }} di {{ $namaPerpustakaan }} {{ $namaSekolah }}.">
    <title>Detail Buku: {{ $buku->judul }} — {{ $namaPerpustakaan }} | OurLibrary</title>
    @vite(['resources/css/public.css'])
</head>
<body class="flex min-h-screen flex-col bg-surface font-body text-on-surface antialiased">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:left-md focus:top-md focus:z-50 focus:rounded focus:bg-primary focus:px-md focus:py-sm focus:text-on-primary focus:outline-none focus:ring-2 focus:ring-secondary">
        Langsung ke detail buku
    </a>

    @include('public.partials.header', ['activeNav' => 'katalog'])

    <main id="main-content" class="flex-1">
        <section class="border-b border-outline-subtle bg-surface-card py-md">
            <div class="mx-auto flex max-w-[1200px] flex-wrap items-center justify-between gap-md px-page-x md:px-page-x-desktop">
                <a href="{{ $homeUrl }}#katalog" class="inline-flex min-h-[44px] items-center gap-xs rounded font-label text-label-lg text-primary hover:text-secondary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m15 18-6-6 6-6"></path>
                    </svg>
                    <span>Kembali ke Katalog</span>
                </a>

                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-xs text-body-sm text-on-surface-muted">
                    <a href="{{ $homeUrl }}#katalog" class="hover:text-secondary">Katalog</a>
                    <span aria-hidden="true">/</span>
                    <span>{{ $kategoriNama }}</span>
                    <span aria-hidden="true">/</span>
                    <span class="font-label text-on-surface">{{ $buku->judul }}</span>
                </nav>
            </div>
        </section>

        <section class="border-b border-outline-subtle py-2xl">
            <div class="mx-auto max-w-[1200px] px-page-x md:px-page-x-desktop">
                <div class="grid grid-cols-1 items-start gap-xl rounded-lg border border-outline-subtle bg-surface-card p-lg md:p-xl lg:grid-cols-12">
                    <div class="flex flex-col gap-md lg:col-span-4">
                        <div class="mx-auto aspect-[2/3] w-full max-w-[300px] overflow-hidden rounded-lg border border-outline-subtle bg-surface-muted lg:max-w-none">
                            @if ($sampulUrl)
                                <img src="{{ $sampulUrl }}" alt="Sampul buku {{ $buku->judul }} karya {{ $penulisNama }}" class="h-full w-full object-cover" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <span style="display: none" class="flex h-full w-full items-center justify-center px-4 text-center font-headline text-5xl font-bold text-primary">{{ $judulAwal }}</span>
                            @else
                                <span style="display: flex" class="flex h-full w-full items-center justify-center px-4 text-center font-headline text-5xl font-bold text-primary">{{ $judulAwal }}</span>
                            @endif
                        </div>

                        <div class="flex items-center justify-between gap-md rounded-lg border border-outline-subtle bg-surface p-md">
                            <div>
                                <p class="text-label-sm text-on-surface-muted">Status ketersediaan</p>
                                <p class="mt-xs font-label text-label-lg tabular-nums text-on-surface">Stok: {{ $buku->stok_tersedia }} dari {{ $buku->stok }} buku</p>
                            </div>
                            @if ($tersedia)
                                <span class="inline-flex items-center rounded-sm bg-success-surface px-md py-xs font-label text-label-md text-on-success-surface">Tersedia</span>
                            @else
                                <span class="inline-flex items-center rounded-sm bg-error-surface px-md py-xs font-label text-label-md text-on-error-surface">Dipinjam</span>
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-col gap-lg lg:col-span-8">
                        <div>
                            <span class="inline-flex items-center rounded-sm bg-secondary-container px-sm py-xs font-label text-label-md text-on-secondary-container">{{ $kategoriNama }}</span>
                            <h1 class="mt-sm font-display text-display-lg-mobile text-on-surface md:text-display-lg">{{ $buku->judul }}</h1>
                            <p class="mt-xs font-title text-title-md text-on-surface-muted">Oleh {{ $penulisNama }}</p>

                            <div class="mt-sm flex flex-wrap items-center gap-sm">
                                <div class="flex items-center gap-xs" aria-label="Rating {{ number_format($rataRating, 1, ',', '.') }} dari 5 bintang">
                                    @for ($bintang = 1; $bintang <= 5; $bintang++)
                                        <svg class="h-4 w-4 fill-current {{ $bintang <= $ratingBulat ? 'text-amber' : 'text-outline' }}" viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path>
                                        </svg>
                                    @endfor
                                </div>
                                <span class="font-label text-label-lg tabular-nums text-on-surface">{{ $totalUlasan > 0 ? number_format($rataRating, 1, ',', '.') : '-' }}</span>
                                <a href="#ulasan-pembaca" class="text-body-sm text-primary underline-offset-2 hover:text-secondary hover:underline">({{ $totalUlasan }} ulasan pembaca)</a>
                                <span class="text-on-surface-muted" aria-hidden="true">&middot;</span>
                                <span class="text-body-sm tabular-nums text-on-surface-muted">{{ number_format($buku->peminjaman_count ?? 0, 0, ',', '.') }} kali dipinjam</span>
                            </div>
                        </div>

                        <div>
                            <h2 class="mb-xs font-title text-title-md text-on-surface">Sinopsis</h2>
                            <p class="max-w-prose whitespace-pre-line text-body-md leading-relaxed text-on-surface-muted">{{ $sinopsis }}</p>
                        </div>

                        <div>
                            <h2 class="mb-sm font-title text-title-md text-on-surface">Informasi</h2>
                            <dl class="grid grid-cols-1 gap-x-xl border-y border-outline-subtle py-sm text-body-md sm:grid-cols-2">
                                <div class="flex justify-between gap-md border-outline-subtle py-sm sm:border-b">
                                    <dt class="text-on-surface-muted">Penerbit</dt>
                                    <dd class="text-right font-label text-on-surface">{{ $penerbitNama }}</dd>
                                </div>
                                <div class="flex justify-between gap-md border-outline-subtle py-sm sm:border-b">
                                    <dt class="text-on-surface-muted">Tahun terbit</dt>
                                    <dd class="text-right font-label tabular-nums text-on-surface">{{ $buku->tahun_terbit }}</dd>
                                </div>
                                <div class="flex justify-between gap-md border-outline-subtle py-sm sm:border-b">
                                    <dt class="text-on-surface-muted">ISBN</dt>
                                    <dd class="text-right font-label tabular-nums text-on-surface">{{ $buku->isbn ?: '-' }}</dd>
                                </div>
                                <div class="flex justify-between gap-md border-outline-subtle py-sm sm:border-b">
                                    <dt class="text-on-surface-muted">Stok perpustakaan</dt>
                                    <dd class="text-right font-label tabular-nums text-on-surface">{{ $buku->stok_tersedia }} dari {{ $buku->stok }} tersedia</dd>
                                </div>
                            </dl>
                        </div>

                        <div class="flex flex-col justify-between gap-md rounded-lg border border-outline-subtle bg-surface p-lg sm:flex-row sm:items-center">
                            <div class="max-w-[28rem]">
                                <p class="font-label text-label-lg text-on-surface">Cara meminjam buku ini</p>
                                <p class="mt-xs text-body-sm text-on-surface-muted">Ajukan peminjaman lewat aplikasi Android OurLibrary atau tunjukkan kartu pelajar di meja sirkulasi lantai 1.</p>
                            </div>
                            <div class="flex shrink-0 flex-wrap items-center gap-sm">
                                <a href="{{ $homeUrl }}#unduh-apk" class="inline-flex min-h-[44px] items-center justify-center rounded bg-primary px-lg font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-secondary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">Pinjam via Aplikasi</a>
                                <a href="{{ $homeUrl }}#katalog" class="inline-flex min-h-[44px] items-center justify-center rounded border border-outline bg-surface-card px-lg font-label text-label-lg text-primary transition-colors duration-150 hover:bg-secondary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">Cari Buku Lain</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="ulasan-pembaca" class="border-b border-outline-subtle py-2xl">
            <div class="mx-auto max-w-[1200px] px-page-x md:px-page-x-desktop">
                <div class="mb-xl">
                    <h2 class="font-headline text-headline-md text-on-surface">Rating &amp; ulasan pembaca</h2>
                    <p class="mt-xs text-body-md text-on-surface-muted">Penilaian dari siswa dan guru yang sudah membaca buku ini di perpustakaan.</p>
                </div>

                <div class="grid grid-cols-1 items-start gap-xl lg:grid-cols-12">
                    <div class="rounded-lg border border-outline-subtle bg-surface-card p-lg lg:col-span-4">
                        <div class="flex items-baseline gap-sm">
                            <span class="font-display text-display-lg tabular-nums text-on-surface">{{ $totalUlasan > 0 ? number_format($rataRating, 1, ',', '.') : '-' }}</span>
                            <span class="text-body-md text-on-surface-muted">dari 5</span>
                        </div>

                        <div class="mt-xs flex items-center gap-xs" aria-label="Rating {{ number_format($rataRating, 1, ',', '.') }} dari 5 bintang">
                            @for ($bintang = 1; $bintang <= 5; $bintang++)
                                <svg class="h-5 w-5 fill-current {{ $bintang <= $ratingBulat ? 'text-amber' : 'text-outline' }}" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path>
                                </svg>
                            @endfor
                        </div>
                        <p class="mt-xs text-body-sm text-on-surface-muted">
                            @if ($totalUlasan > 0)
                                Berdasarkan {{ $totalUlasan }} ulasan anggota sekolah
                            @else
                                Belum ada ulasan anggota sekolah
                            @endif
                        </p>

                        <div class="mt-lg space-y-xs text-body-sm">
                            @foreach ($distribusiRating as $bintang => $data)
                                <div class="flex items-center gap-sm">
                                    <span class="w-8 tabular-nums text-on-surface-muted">{{ $bintang }} &#9733;</span>
                                    <div class="h-2 flex-1 overflow-hidden rounded bg-surface-muted">
                                        <div class="h-full bg-amber" style="width: {{ $data['persen'] }}%"></div>
                                    </div>
                                    <span class="w-6 text-right tabular-nums text-on-surface-muted">{{ $data['jumlah'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="space-y-md lg:col-span-8">
                        @forelse ($ulasan as $item)
                            <article class="rounded-lg border border-outline-subtle bg-surface-card p-lg">
                                <div class="flex flex-wrap items-center justify-between gap-sm">
                                    <div>
                                        <p class="font-label text-label-lg text-on-surface">{{ $item['nama'] }}</p>
                                        <p class="text-label-sm text-on-surface-muted">
                                            {{ $item['kelas'] ? 'Kelas '.$item['kelas'] : 'Anggota perpustakaan' }} &middot; {{ $item['waktu'] }}
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-xs" aria-label="{{ $item['rating'] }} dari 5 bintang">
                                        @for ($bintang = 1; $bintang <= 5; $bintang++)
                                            <svg class="h-4 w-4 fill-current {{ $bintang <= $item['rating'] ? 'text-amber' : 'text-outline' }}" viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path>
                                            </svg>
                                        @endfor
                                    </div>
                                </div>
                                <p class="mt-sm whitespace-pre-line text-body-md text-on-surface-muted">
                                    {{ $item['komentar'] ?: 'Memberi rating tanpa komentar.' }}
                                </p>
                            </article>
                        @empty
                            <div class="rounded-lg border border-outline-subtle bg-surface-card p-lg">
                                <p class="font-label text-label-lg text-on-surface">Belum ada ulasan pembaca</p>
                                <p class="mt-xs text-body-md text-on-surface-muted">Ulasan dapat diberikan oleh anggota setelah buku dikembalikan melalui aplikasi OurLibrary.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </section>

        @if (! empty($relatedBooks))
            <section class="border-b border-outline-subtle bg-surface-card py-2xl">
                <div class="mx-auto max-w-[1200px] px-page-x md:px-page-x-desktop">
                    <div class="mb-lg flex items-end justify-between gap-md">
                        <div>
                            <h2 class="font-headline text-headline-md text-on-surface">Koleksi lain yang mungkin Anda cari</h2>
                            <p class="mt-xs text-body-md text-on-surface-muted">Pilihan buku {{ $kategoriNama }} dan koleksi populer di perpustakaan sekolah.</p>
                        </div>
                        <a href="{{ $homeUrl }}#katalog" class="shrink-0 font-label text-label-lg text-primary hover:text-secondary">Lihat semua katalog</a>
                    </div>

                    <div class="grid grid-cols-2 items-stretch gap-md md:grid-cols-4">
                        @foreach ($relatedBooks as $book)
                            <a href="{{ route('public.book.show', $book['id']) }}" class="group flex h-full flex-col rounded-lg border border-outline-subtle bg-surface p-md text-left transition-colors duration-150 hover:border-secondary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
                                <div class="mb-md aspect-[2/3] w-full overflow-hidden rounded border border-outline-subtle bg-surface-muted">
                                    @if ($book['sampul'])
                                        <img src="{{ $book['sampul'] }}" alt="Sampul buku {{ $book['judul'] }}" loading="lazy" class="h-full w-full object-cover" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <span style="display: none" class="flex h-full w-full items-center justify-center px-2 text-center font-headline text-2xl font-bold text-primary">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(trim($book['judul']), 0, 1)) }}</span>
                                    @else
                                        <span style="display: flex" class="flex h-full w-full items-center justify-center px-2 text-center font-headline text-2xl font-bold text-primary">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(trim($book['judul']), 0, 1)) }}</span>
                                    @endif
                                </div>
                                <div class="flex flex-1 flex-col justify-between gap-sm">
                                    <div>
                                        <h3 class="line-clamp-2 font-title text-title-md text-on-surface group-hover:text-secondary">{{ $book['judul'] }}</h3>
                                        <p class="mt-xs text-body-sm text-on-surface-muted">{{ $book['penulis'] }}</p>
                                    </div>
                                    <div class="flex items-center justify-between gap-xs border-t border-outline-subtle pt-sm">
                                        @if ($book['stok_tersedia'] > 0)
                                            <span class="inline-flex items-center rounded-sm bg-success-surface px-sm py-xs font-label text-label-sm text-on-success-surface">Tersedia</span>
                                        @else
                                            <span class="inline-flex items-center rounded-sm bg-error-surface px-sm py-xs font-label text-label-sm text-on-error-surface">Dipinjam</span>
                                        @endif
                                        <span class="text-label-sm tabular-nums text-on-surface-muted">Stok: {{ $book['stok_tersedia'] }}/{{ $book['stok'] }}</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    </main>

    @include('public.partials.footer')
</body>
</html>
