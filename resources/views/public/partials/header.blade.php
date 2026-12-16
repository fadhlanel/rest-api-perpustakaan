@php
    $homeUrl = route('home');
    $isCatalogActive = ($activeNav ?? null) === 'katalog';
@endphp
<header class="sticky top-0 z-30 bg-primary text-white">
    <div class="md:hidden">
        <div class="flex h-[60px] items-center px-4 py-2">
            <a href="{{ $homeUrl }}#top" class="inline-flex h-11 items-center gap-2 rounded-lg py-1 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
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
            <a href="{{ $homeUrl }}#katalog" class="inline-flex h-11 flex-1 items-center justify-center rounded-lg text-[13px] font-bold leading-[18px] {{ $isCatalogActive ? 'text-amber' : 'text-white hover:text-amber' }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">Katalog</a>
            <a href="{{ $homeUrl }}#unduh-apk" class="inline-flex h-11 flex-1 items-center justify-center rounded-lg text-[13px] font-bold leading-[18px] text-white hover:text-amber focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">Unduh APK</a>
            <a href="{{ $homeUrl }}#pengumuman" class="inline-flex h-11 flex-1 items-center justify-center rounded-lg text-[13px] font-bold leading-[18px] text-white hover:text-amber focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">Pengumuman</a>
            <a href="{{ $homeUrl }}#kontak" class="inline-flex h-11 flex-1 items-center justify-center rounded-lg text-[13px] font-bold leading-[18px] text-white hover:text-amber focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">Kontak</a>
        </nav>
    </div>

    <div class="hidden md:block">
        <div class="mx-auto flex h-[72px] w-full max-w-[1200px] items-center justify-between px-8">
            <a href="{{ $homeUrl }}#top" class="inline-flex h-11 items-center gap-2 rounded-lg py-0.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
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
                <a href="{{ $homeUrl }}#katalog" class="inline-flex h-11 items-center justify-center rounded-lg px-2 text-[15px] font-bold leading-5 {{ $isCatalogActive ? 'text-amber' : 'text-white hover:text-amber' }} focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">Katalog</a>
                <a href="{{ $homeUrl }}#unduh-apk" class="inline-flex h-11 items-center justify-center rounded-lg px-2 text-[15px] font-bold leading-5 text-white hover:text-amber focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">Unduh Aplikasi</a>
                <a href="{{ $homeUrl }}#pengumuman" class="inline-flex h-11 items-center justify-center rounded-lg px-2 text-[15px] font-bold leading-5 text-white hover:text-amber focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">Pengumuman</a>
                <a href="{{ $homeUrl }}#kontak" class="inline-flex h-11 items-center justify-center rounded-lg px-2 text-[15px] font-bold leading-5 text-white hover:text-amber focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">Kontak</a>
            </nav>
        </div>
    </div>
</header>
