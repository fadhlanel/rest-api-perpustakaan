<nav class="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto">
    @php
        $issueCounts = $masterDataIssues->pluck('count', 'type');
        $notifBuktiKembali = 0;
        $notifPersiapanBuku = 0;
        $notifPeminjamanHampirTenggat = 0;
        $pendingRegistrasi = 0;
        $pendingPermintaan = 0;

        try {
            // Hitung pengembalian mandiri yang belum dikonfirmasi (Perlu Cek Bukti)
            $notifBuktiKembali = \App\Models\Peminjaman::where('status', 'dikembalikan')
                ->whereHas('pengembalian', fn ($q) => $q->where('tipe_kembali', 'mandiri')
                    ->where('status_kembali', 'menunggu_konfirmasi'))
                ->count();

            // Hitung buku yang sudah disetujui tapi belum diambil (Perlu Disiapkan)
            $notifPersiapanBuku = \App\Models\Peminjaman::where('status', 'disetujui')
                ->whereNull('tgl_ambil')
                ->count();

            $notifPeminjamanHampirTenggat = \App\Models\Peminjaman::where('status', 'dipinjam')
                ->where('tanggal_jatuh_tempo', '<=', now()->addDay()->toDateString())
                ->where('tanggal_jatuh_tempo', '>=', now()->toDateString())
                ->count();
            $pendingRegistrasi = \App\Models\Anggota::where('status', 'pending_approval')->count();
            $pendingPermintaan = \App\Models\ProfileEditRequest::where('status', 'pending')->count();
        } catch (\Throwable $exception) {
            report($exception);
        }
    @endphp
    <div class="py-2 text-[10px] font-bold text-white/40 uppercase tracking-widest px-3">Ringkasan</div>
    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-white/20 text-white' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 12h16M6 12V5h12v7M8 5V3h8v2M8 12v7h8v-7M10 15h4"/></svg>
        <span>Dashboard</span>
    </a>

    <div class="py-2 mt-4 text-[10px] font-bold text-white/40 uppercase tracking-widest px-3">Master Data</div>
    <a href="{{ route('admin.buku.index') }}" class="flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('admin.buku.*') ? 'bg-white/20 text-white' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 5h16v14H4zM8 5v14M8 9h8M8 13h8M8 17h5"/></svg>
        <span>Katalog Buku</span>
    </a>
    <a href="{{ route('admin.master.index', 'kategori') }}" class="flex items-center gap-3 px-3 py-2 text-xs font-medium rounded-lg {{ request()->is('admin/master/kategori*') ? 'bg-white/20 text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
        <svg class="w-3.5 h-3.5 text-white/60 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 6h14v12H5zM8 10h8M8 14h5"/></svg>
        <span>Kategori</span>
        @if (($issueCounts['kategori'] ?? 0) > 0)
            <span class="ml-auto inline-flex items-center justify-center min-w-5 h-5 px-1 rounded-full bg-red-500 text-white text-[9px] font-bold" aria-label="{{ $issueCounts['kategori'] }} buku tanpa kategori">{{ $issueCounts['kategori'] }}</span>
        @endif
    </a>
    <a href="{{ route('admin.master.index', 'penulis') }}" class="flex items-center gap-3 px-3 py-2 text-xs font-medium rounded-lg {{ request()->is('admin/master/penulis*') ? 'bg-white/20 text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
        <svg class="w-3.5 h-3.5 text-white/60 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 19 18 6l2 2L7 21H5zM14 8l2 2"/></svg>
        <span>Penulis</span>
        @if (($issueCounts['penulis'] ?? 0) > 0)
            <span class="ml-auto inline-flex items-center justify-center min-w-5 h-5 px-1 rounded-full bg-red-500 text-white text-[9px] font-bold" aria-label="{{ $issueCounts['penulis'] }} buku tanpa penulis">{{ $issueCounts['penulis'] }}</span>
        @endif
    </a>
    <a href="{{ route('admin.master.index', 'penerbit') }}" class="flex items-center gap-3 px-3 py-2 text-xs font-medium rounded-lg {{ request()->is('admin/master/penerbit*') ? 'bg-white/20 text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
        <svg class="w-3.5 h-3.5 text-white/60 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 20h16M6 20V5h12v15M9 8h2M13 8h2M9 12h2M13 12h2M10 20v-4h4v4"/></svg>
        <span>Penerbit</span>
        @if (($issueCounts['penerbit'] ?? 0) > 0)
            <span class="ml-auto inline-flex items-center justify-center min-w-5 h-5 px-1 rounded-full bg-red-500 text-white text-[9px] font-bold" aria-label="{{ $issueCounts['penerbit'] }} buku tanpa penerbit">{{ $issueCounts['penerbit'] }}</span>
        @endif
    </a>
    <a href="{{ route('admin.master.index', 'tag') }}" class="flex items-center gap-3 px-3 py-2 text-xs font-medium rounded-lg {{ request()->is('admin/master/tag*') ? 'bg-white/20 text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
        <svg class="w-3.5 h-3.5 text-white/60 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 6h14v12H5zM8 10h8M8 14h5"/></svg>
        <span>Tag</span>
    </a>

    <div class="py-2 mt-4 text-[10px] font-bold text-white/40 uppercase tracking-widest px-3">Sirkulasi / Transaksi</div>
    <a href="{{ route('admin.peminjaman.index') }}" class="flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('admin.peminjaman.*') ? 'bg-white/20 text-white' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 5h14v14H5zM8 9h8M8 13h5M15 17h1"/></svg>
        <span class="flex-1">Peminjaman & Kembali</span>
        @if ($notifBuktiKembali > 0)
            <span class="inline-flex items-center justify-center min-w-5 h-5 px-1 rounded-full bg-blue-400 text-[#092b72] text-[9px] font-bold" title="{{ $notifBuktiKembali }} pengembalian perlu cek bukti">{{ $notifBuktiKembali }}</span>
        @elseif ($notifPersiapanBuku > 0)
            <span class="inline-flex items-center justify-center min-w-5 h-5 px-1 rounded-full bg-green-400 text-[#092b72] text-[9px] font-bold" title="{{ $notifPersiapanBuku }} buku perlu disiapkan">{{ $notifPersiapanBuku }}</span>
        @elseif ($notifPeminjamanHampirTenggat > 0)
            <span class="inline-flex items-center justify-center min-w-5 h-5 px-1 rounded-full bg-amber-400 text-[#092b72] text-[9px] font-bold" title="{{ $notifPeminjamanHampirTenggat }} buku hampir jatuh tempo">{{ $notifPeminjamanHampirTenggat }}</span>
        @endif
    </a>

    <div class="py-2 mt-4 text-[10px] font-bold text-white/40 uppercase tracking-widest px-3">Anggota & Informasi</div>
    <a href="{{ route('admin.anggota.index') }}" class="flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('admin.anggota.*') ? 'bg-white/20 text-white' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 4h14v16H5zM8 8h5M8 12h8M8 16h4M16 7v2"/></svg>
        <span class="flex-1">Data Siswa / Anggota</span>
        @if($pendingRegistrasi > 0)
            <span class="inline-flex items-center justify-center min-w-5 h-5 px-1 rounded-full bg-blue-400 text-[#092b72] text-[9px] font-bold" aria-label="{{ $pendingRegistrasi }} pendaftaran menunggu persetujuan" title="{{ $pendingRegistrasi }} pendaftaran menunggu persetujuan">{{ $pendingRegistrasi }}</span>
        @endif
    </a>
    <a href="{{ route('admin.permintaan.index') }}" class="flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('admin.permintaan.*') ? 'bg-white/20 text-white' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 4h10l4 4v12H5zM15 4v4h4M8 12h8M8 16h5"/></svg>
        <span class="flex-1">Persetujuan Profil</span>
        @if($pendingPermintaan > 0)
            <span class="inline-flex items-center justify-center min-w-5 h-5 px-1 rounded-full bg-rose-400 text-[#092b72] text-[9px] font-bold" aria-label="{{ $pendingPermintaan }} pengajuan menunggu persetujuan" title="{{ $pendingPermintaan }} pengajuan menunggu persetujuan">{{ $pendingPermintaan }}</span>
        @endif
    </a>
    <a href="{{ route('admin.pengumuman.index') }}" class="flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('admin.pengumuman.*') ? 'bg-white/20 text-white' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 5h16v14H4zM7 9h5M7 12h10M7 15h8M17 8v2"/></svg>
        <span>Pengumuman</span>
    </a>

    <div class="py-2 mt-4 text-[10px] font-bold text-white/40 uppercase tracking-widest px-3">Sistem</div>
    <a href="{{ route('admin.profil.edit') }}" class="flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('admin.profil.*') ? 'bg-white/20 text-white' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 4h14v16H5zM8 8h5M8 12h8M8 16h4"/></svg>
        <span>Profil Admin</span>
    </a>
    <a href="{{ route('admin.status-api') }}" class="flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('admin.status-api') ? 'bg-white/20 text-white' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16v12H4zM7 10h4M7 14h7M17 9v6"/></svg>
        <span>Status API</span>
    </a>
    <a href="{{ route('admin.pengaturan.edit') }}" class="flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('admin.pengaturan.*') ? 'bg-white/20 text-white' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 8h9v9H5zM11 13l7-7M5 12h9"/></svg>
        <span>Pengaturan Sistem</span>
    </a>
</nav>
