@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="mb-6">
    <nav class="flex items-center text-xs text-slate-500 uppercase tracking-wider">
        <p class="font-semibold text-slate-800">Katalog & Master Data</p>
        <svg class="w-3 h-3 mx-2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        <p class="font-semibold text-slate-800">Koleksi Induk Pustaka</p>
    </nav>
    <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Master Data & Katalog Buku</h1>
    <p class="mt-2 text-sm text-slate-600">Kelola koleksi pustaka, metadata buku, kategori, penerbit, serta sinkronisasi ketersediaan untuk aplikasi mobile siswa.</p>
</div>

<!-- Action Buttons -->
<div class="flex flex-wrap gap-3 mb-6">
    <a href="{{ route('admin.buku.import') }}"
       class="flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-slate-700 bg-white border border-slate-200 rounded-xl shadow-sm hover:bg-slate-50 hover:border-slate-300 transition">
        <svg class="w-4 h-4 flex-shrink-0 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
        </svg>
        Import CSV
    </a>
    <a href="{{ route('admin.buku.export-pdf') }}"
       class="flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-slate-700 bg-white border border-slate-200 rounded-xl shadow-sm hover:bg-slate-50 hover:border-slate-300 transition">
        <svg class="w-4 h-4 flex-shrink-0 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
        </svg>
        Export Label / PDF
    </a>
    <a href="{{ route('admin.buku.export') }}"
       class="flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-slate-700 bg-white border border-slate-200 rounded-xl shadow-sm hover:bg-slate-50 hover:border-slate-300 transition">
        <svg class="w-4 h-4 flex-shrink-0 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
        </svg>
        Export CSV
    </a>
    <a href="{{ route('admin.buku.create') }}" class="flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-white bg-[#092b72] rounded-xl shadow-lg shadow-blue-900/20 hover:bg-[#061e50] transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Koleksi Buku
    </a>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 gap-4 mb-6 sm:grid-cols-2 xl:grid-cols-4">
    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Judul Terdaftar</p>
            <div class="w-9 h-9 rounded-lg bg-blue-50 flex items-center justify-center">
                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-slate-900">{{ number_format($stats['total_buku']) }}</p>
        <p class="text-xs text-slate-500 mt-2">{{ number_format($stats['total_eksemplar']) }} eksemplar di rak</p>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Eksemplar Fisik</p>
            <div class="w-9 h-9 rounded-lg bg-emerald-50 flex items-center justify-center">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-slate-900">{{ number_format($stats['total_eksemplar']) }}</p>
        <p class="text-xs text-emerald-600 mt-2 flex items-center gap-1">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
            {{ number_format($stats['tersedia']) }} tersedia di rak
        </p>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Sedang Dipinjam Siswa</p>
            <div class="w-9 h-9 rounded-lg bg-amber-50 flex items-center justify-center">
                <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-slate-900">{{ number_format($stats['dipinjam']) }}</p>
        <p class="text-xs text-amber-600 mt-2 flex items-center gap-1">
            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
            Peminjaman aktif
        </p>
    </div>

    <a href="{{ route('admin.anggota.index', ['status' => 'pending_approval']) }}" class="bg-gradient-to-br from-[#092b72] to-[#1a3a8a] rounded-2xl p-5 shadow-lg shadow-blue-900/20 hover:shadow-xl hover:scale-[1.02] transition group">
        <div class="flex items-center justify-between mb-3">
            <p class="text-xs font-semibold text-white/70 uppercase tracking-wider">Pendaftaran Baru</p>
            <div class="w-9 h-9 rounded-lg bg-white/20 flex items-center justify-center">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-white">{{ number_format($stats['pending_registrations']) }}</p>
        <p class="text-xs text-blue-200 mt-2 flex items-center gap-1 group-hover:text-white">
            <span class="w-1.5 h-1.5 rounded-full bg-blue-300"></span>
            Menunggu persetujuan
        </p>
    </a>
</div>

<!-- Table Card -->
<div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-4">
        <div class="relative w-full max-w-md">
            <svg class="absolute left-3 top-3 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            <input type="search" id="dashboardSearch" name="search" value="{{ request('search') }}" placeholder="Cari judul, ISBN, penulis, penerbit..." class="w-full pl-10 pr-3 py-2.5 border border-slate-200 rounded-xl text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
        </div>
        <div class="flex flex-wrap gap-2 items-center">
            <select id="kategoriFilter" name="kategori_id" class="px-3 py-2 border border-slate-200 rounded-xl text-sm bg-white font-medium focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Kategori</option>
                @foreach($kategori as $item)<option value="{{ $item->id }}" @selected(request('kategori_id') == $item->id)>{{ $item->nama }}</option>@endforeach
            </select>
            <select id="statusFilter" name="status_ketersediaan" class="px-3 py-2 border border-slate-200 rounded-xl text-sm bg-white font-medium focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Status Ketersediaan</option>
                <option value="tersedia" @selected(request('status_ketersediaan') === 'tersedia')>Tersedia</option>
                <option value="habis" @selected(request('status_ketersediaan') === 'habis')>Habis</option>
            </select>
            <button type="button" onclick="resetDashboardSearch()" class="px-4 py-2 border border-slate-200 rounded-xl text-sm text-slate-600 bg-white hover:bg-slate-50 transition font-medium">
                Reset
            </button>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200">
                    <th class="px-5 py-3.5 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Cover & Informasi Buku</th>
                    <th class="px-5 py-3.5 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Kategori Dewey</th>
                    <th class="px-5 py-3.5 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Penulis & Penerbit</th>
                    <th class="px-5 py-3.5 text-[11px] font-bold text-slate-500 uppercase tracking-wider text-right">Stok Koleksi</th>
                </tr>
            </thead>
            <tbody id="dashboardTableBody" class="divide-y divide-slate-100">
                @forelse ($buku as $item)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-16 overflow-hidden rounded-lg border border-slate-200 bg-slate-100 flex items-center justify-center text-[10px] text-slate-400 font-bold uppercase">
                                    @if($item->sampul)
                                        <img src="{{ route('admin.buku.sampul', $item) }}" alt="{{ $item->judul }}" width="48" height="64" class="w-full h-full object-cover" onerror="this.remove()">
                                    @else
                                        BUKU
                                    @endif
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-900">{{ $item->judul }}</p>
                                    <p class="text-[10px] text-slate-500 mt-0.5">{{ $item->isbn }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <span class="px-2.5 py-1 bg-blue-50 text-blue-700 text-[10px] font-bold rounded-lg uppercase">{{ $item->kategori->nama ?? '-' }}</span>
                        </td>
                        <td class="px-5 py-4">
                            <p class="text-xs font-bold text-slate-700">{{ $item->penulis->nama ?? '-' }}</p>
                            <p class="text-[9px] text-slate-400 uppercase mt-0.5">{{ $item->penerbit->nama ?? '-' }}</p>
                        </td>
                        <td class="px-5 py-4 text-right">
                            <div class="inline-block text-right">
                                <p class="text-sm font-bold {{ $item->stok_tersedia == 0 ? 'text-red-600' : 'text-slate-800' }}">{{ $item->stok_tersedia }} / {{ $item->stok }}</p>
                                <p class="text-[9px] text-slate-400 uppercase mt-0.5">{{ $item->stok_tersedia == 0 ? 'Habis' : 'Eksemplar Siap' }}</p>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-5 py-12 text-center">
                            <svg class="w-12 h-12 mx-auto text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            <p class="text-sm text-slate-500">Tidak ada koleksi buku yang tersedia.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div id="dashboardPagination" class="px-5 py-4 border-t border-slate-100 bg-slate-50/50">
        {{ $buku->links() }}
    </div>
</div>

<script>
  function dashboardSearchUrl(search) {
    const url = new URL(window.location.href);
    const filters = {
      search,
      kategori_id: document.getElementById('kategoriFilter').value,
      status_ketersediaan: document.getElementById('statusFilter').value,
    };
    url.search = '';
    Object.entries(filters).forEach(([key, value]) => {
      if (value) url.searchParams.set(key, value);
    });
    return url.toString();
  }

  let dashboardSearchDebounce;
  ['kategoriFilter', 'statusFilter'].forEach((id) => {
    document.getElementById(id).addEventListener('change', () => fetchDashboardResults(document.getElementById('dashboardSearch').value));
  });
  document.getElementById('dashboardSearch').addEventListener('input', function () {
    clearTimeout(dashboardSearchDebounce);
    const value = this.value;
    dashboardSearchDebounce = setTimeout(() => fetchDashboardResults(value), 300);
  });

  function resetDashboardSearch() {
    const input = document.getElementById('dashboardSearch');
    input.value = '';
    ['kategoriFilter', 'statusFilter'].forEach((id) => document.getElementById(id).value = '');
    fetchDashboardResults('');
  }

  async function fetchDashboardResults(search) {
    try {
      const res = await fetch(dashboardSearchUrl(search));
      if (!res.ok) return;
      const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
      const tbody = doc.getElementById('dashboardTableBody');
      const pagination = doc.getElementById('dashboardPagination');
      if (tbody) document.getElementById('dashboardTableBody').innerHTML = tbody.innerHTML;
      if (pagination) document.getElementById('dashboardPagination').innerHTML = pagination.innerHTML;
      window.history.replaceState(null, '', dashboardSearchUrl(search));
    } catch (_) {
      // abaikan: biarkan hasil terakhir tetap tampil
    }
  }

  setInterval(() => {
    if (!document.hidden) fetchDashboardResults(document.getElementById('dashboardSearch').value);
  }, 3000);
</script>
@endsection