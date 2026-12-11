@extends('admin.layouts.app')

@section('title', 'Katalog & Master Buku')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h2 class="text-2xl font-bold text-slate-800">Master Data & Katalog Buku</h2>
        <p class="text-slate-500 text-sm mt-1">Kelola koleksi pustaka dan sinkronisasi aplikasi mobile.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.buku.export') }}" class="flex items-center gap-2 bg-white text-slate-700 border border-slate-200 px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-slate-50 hover:border-slate-300 transition shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
            </svg>
            Export CSV
        </a>
        <a href="{{ route('admin.buku.export-pdf') }}" class="flex items-center gap-2 bg-white text-slate-700 border border-slate-200 px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-slate-50 hover:border-slate-300 transition shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
            Export Label / PDF
        </a>
        <a href="{{ route('admin.buku.import') }}" class="flex items-center gap-2 bg-amber-500 text-white px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-amber-600 transition shadow-lg shadow-amber-500/20">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
            Import CSV
        </a>
        <a href="{{ route('admin.buku.create') }}" class="flex items-center gap-2 bg-[#092b72] text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-[#061e50] transition shadow-lg shadow-blue-900/20">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Koleksi Buku
        </a>
    </div>
</div>

<!-- Filter Card -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 mb-6">
    <div class="flex flex-wrap gap-3 items-center">
        <div class="relative flex-1 min-w-[200px]">
            <label for="bukuSearch" class="sr-only">Cari buku</label>
            <svg class="absolute left-3 top-3 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            <input type="search" name="search" id="bukuSearch" value="{{ request('search') }}" placeholder="Cari judul, ISBN, penulis..." class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-10 pr-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
        </div>
        <select name="kategori_id" id="kategoriFilter" class="bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm font-medium focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
            <option value="">Semua kategori</option>
            @foreach($kategori as $item)<option value="{{ $item->id }}" @selected(request('kategori_id') == $item->id)>{{ $item->nama }}</option>@endforeach
        </select>
        <select name="penulis_id" id="penulisFilter" class="bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm font-medium focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
            <option value="">Semua penulis</option>
            @foreach($penulis as $item)<option value="{{ $item->id }}" @selected(request('penulis_id') == $item->id)>{{ $item->nama }}</option>@endforeach
        </select>
        <select name="penerbit_id" id="penerbitFilter" class="bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm font-medium focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
            <option value="">Semua penerbit</option>
            @foreach($penerbit as $item)<option value="{{ $item->id }}" @selected(request('penerbit_id') == $item->id)>{{ $item->nama }}</option>@endforeach
        </select>
        <button type="button" onclick="resetBukuSearch()" class="px-4 py-2.5 text-sm font-medium text-slate-500 flex items-center hover:text-slate-700 hover:bg-slate-100 rounded-xl transition whitespace-nowrap">Reset</button>
    </div>
</div>

<!-- Table Card -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left min-w-[700px]">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200">
                    <th class="px-5 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Cover & Informasi Buku</th>
                    <th class="px-5 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Kategori</th>
                    <th class="px-5 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Penulis & Penerbit</th>
                    <th class="px-5 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-wider text-center">Stok Koleksi</th>
                    <th class="px-5 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody id="bukuTableBody" class="divide-y divide-slate-100">
                @foreach($buku as $item)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-16 bg-slate-100 rounded-lg overflow-hidden flex-shrink-0 border border-slate-200">
                                @if($item->sampul)
                                    <img src="{{ route('admin.buku.sampul', $item) }}" alt="{{ $item->judul }}" class="w-full h-full object-cover" onerror="this.parentElement.innerHTML='<div class=\'w-full h-full flex items-center justify-center text-[10px] text-slate-300 font-bold uppercase text-center p-1 leading-tight\'>No Cover</div>'">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-[10px] text-slate-300 font-bold uppercase text-center p-1 leading-tight">No Cover</div>
                                @endif
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-800">{{ $item->judul }}</p>
                                <p class="text-[10px] text-slate-500 mt-1 uppercase tracking-tighter">ISBN: {{ $item->isbn ?? '-' }} · {{ $item->tahun_terbit }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-4">
                        <span class="px-2.5 py-1 bg-blue-50 text-blue-700 text-[10px] font-bold rounded-lg uppercase">
                            {{ $item->kategori?->nama ?? 'Tanpa Kategori' }}
                        </span>
                    </td>
                    <td class="px-5 py-4">
                        <p class="text-xs font-bold text-slate-700">{{ $item->penulis?->nama ?? 'Tanpa Penulis' }}</p>
                        <p class="text-[10px] text-slate-500 mt-0.5">{{ $item->penerbit?->nama ?? 'Tanpa Penerbit' }}</p>
                    </td>
                    <td class="px-5 py-4 text-center">
                        <div class="inline-block text-center">
                            <p class="text-sm font-bold {{ $item->stok_tersedia == 0 ? 'text-red-600' : 'text-slate-800' }}">
                                {{ $item->stok_tersedia }} / {{ $item->stok }}
                            </p>
                            <p class="text-[9px] text-slate-400 uppercase mt-0.5">Eksemplar Siap</p>
                        </div>
                    </td>
                    <td class="px-5 py-4 text-right">
                        <div class="flex justify-end items-center gap-2 flex-wrap">
                            <a href="{{ route('admin.buku.show', $item) }}"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 border border-blue-100 text-xs font-semibold hover:bg-blue-100 transition whitespace-nowrap">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                Detail
                            </a>
                            <a href="{{ route('admin.buku.edit', $item) }}"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 border border-slate-200 text-xs font-semibold hover:bg-slate-200 transition whitespace-nowrap">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                Edit
                            </a>
                            <form action="{{ route('admin.buku.destroy', $item) }}" method="POST" data-confirm="Hapus buku ini?">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-red-50 text-red-700 border border-red-100 text-xs font-semibold hover:bg-red-100 transition whitespace-nowrap">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div id="bukuPagination" class="p-5 border-t border-slate-100 bg-slate-50/50">
        {{ $buku->links() }}
    </div>
</div>

<script>
  function bukuSearchUrl(search) {
    const url = new URL(window.location.href);
    const filters = {
      search,
      kategori_id: document.getElementById('kategoriFilter').value,
      penulis_id: document.getElementById('penulisFilter').value,
      penerbit_id: document.getElementById('penerbitFilter').value,
    };
    url.search = '';
    Object.entries(filters).forEach(([key, value]) => {
      if (value) url.searchParams.set(key, value);
    });
    return url.toString();
  }

  let bukuSearchDebounce;
  ['kategoriFilter', 'penulisFilter', 'penerbitFilter'].forEach((id) => {
    document.getElementById(id).addEventListener('change', () => fetchBukuResults(document.getElementById('bukuSearch').value));
  });
  document.getElementById('bukuSearch').addEventListener('input', function () {
    clearTimeout(bukuSearchDebounce);
    const value = this.value;
    bukuSearchDebounce = setTimeout(() => fetchBukuResults(value), 300);
  });

  function resetBukuSearch() {
    const input = document.getElementById('bukuSearch');
    input.value = '';
    ['kategoriFilter', 'penulisFilter', 'penerbitFilter'].forEach((id) => document.getElementById(id).value = '');
    fetchBukuResults('');
  }

  async function fetchBukuResults(search) {
    try {
      const res = await fetch(bukuSearchUrl(search));
      if (!res.ok) return;
      const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
      const tbody = doc.getElementById('bukuTableBody');
      const pagination = doc.getElementById('bukuPagination');
      if (tbody) document.getElementById('bukuTableBody').innerHTML = tbody.innerHTML;
      if (pagination) document.getElementById('bukuPagination').innerHTML = pagination.innerHTML;
      window.history.replaceState(null, '', bukuSearchUrl(search));
    } catch (_) {
      // abaikan: biarkan hasil terakhir tetap tampil
    }
  }
</script>
@endsection