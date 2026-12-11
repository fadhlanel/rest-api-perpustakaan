@extends('admin.layouts.app')

@section('title', 'Master ' . ucfirst($type))

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-700 font-medium">Dashboard</a>
            <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            <a href="{{ route('admin.buku.index') }}" class="hover:text-blue-700 font-medium">Katalog Buku</a>
            <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            <span class="text-slate-800 font-medium capitalize">{{ $type }}</span>
        </div>
        <h2 class="text-2xl font-bold text-slate-800 capitalize">Data Master {{ $type }}</h2>
        <p class="text-slate-500 text-sm mt-1">Kelola referensi {{ $type }} untuk metadata koleksi buku perpustakaan.</p>
    </div>
    <a href="{{ route('admin.master.create', $type) }}" class="inline-flex items-center justify-center gap-2 bg-[#092b72] hover:bg-[#061e50] text-white font-semibold px-5 py-2.5 rounded-xl text-sm shadow-sm transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah {{ ucfirst($type) }}
    </a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-100 flex flex-wrap gap-3 items-end">
        <div class="relative flex-1 min-w-[200px]">
            <svg class="absolute left-3 top-3 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            <input type="search" id="masterSearch" name="search" value="{{ request('search') }}" placeholder="Cari nama {{ $type }}..." class="flex-1 bg-slate-50 border border-slate-200 rounded-xl pl-10 pr-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
        </div>
        <button type="button" onclick="resetMasterSearch()" class="px-3 py-2 text-sm text-slate-500 hover:text-slate-700 hover:bg-slate-100 rounded-xl whitespace-nowrap transition">Reset</button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-50 text-[11px] font-bold text-slate-500 uppercase tracking-wider border-b border-slate-200">
                <tr>
                    <th class="py-3.5 px-5">#</th>
                    <th class="py-3.5 px-5 capitalize">Nama {{ $type }}</th>
                    <th class="py-3.5 px-5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody id="masterTableBody" class="divide-y divide-slate-100">
                @forelse($items as $index => $item)
                    <tr class="hover:bg-slate-50/60 transition">
                        <td class="py-4 px-5 text-xs text-slate-400 font-mono">{{ $items->firstItem() + $index }}</td>
                        <td class="py-4 px-5 font-medium text-slate-800">{{ $item->nama }}</td>
                        <td class="py-3 px-5 text-right">
                            <div class="flex gap-2 justify-end">
                                <form method="POST" action="{{ route('admin.master.destroy', [$type, $item->id]) }}" data-confirm="Hapus {{ $type }} ini?" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl bg-red-50 text-red-700 border border-red-200 text-xs font-semibold hover:bg-red-100 transition whitespace-nowrap">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="py-12 text-center text-slate-400">
                            <p class="text-sm font-medium text-slate-500">Belum ada data {{ $type }}.</p>
                            <p class="text-xs text-slate-400 mt-1">Klik "Tambah {{ ucfirst($type) }}" untuk menambahkan data pertama.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div id="masterPagination" class="px-5 py-4 border-t border-slate-100">
        @if($items->hasPages())
            {{ $items->links() }}
        @endif
    </div>
</div>

<script>
  function masterSearchUrl(search) {
    const url = new URL(window.location.href);
    url.search = search ? '?search=' + encodeURIComponent(search) : '';
    return url.toString();
  }

  let masterSearchDebounce;
  document.getElementById('masterSearch').addEventListener('input', function () {
    clearTimeout(masterSearchDebounce);
    const value = this.value;
    masterSearchDebounce = setTimeout(() => fetchMasterResults(value), 300);
  });

  function resetMasterSearch() {
    document.getElementById('masterSearch').value = '';
    fetchMasterResults('');
  }

  async function fetchMasterResults(search) {
    try {
      const res = await fetch(masterSearchUrl(search));
      if (!res.ok) return;
      const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
      const tbody = doc.getElementById('masterTableBody');
      const pagination = doc.getElementById('masterPagination');
      if (tbody) document.getElementById('masterTableBody').innerHTML = tbody.innerHTML;
      if (pagination) document.getElementById('masterPagination').innerHTML = pagination.innerHTML;
      window.history.replaceState(null, '', masterSearchUrl(search));
    } catch (_) {
      // ignore
    }
  }
</script>
@endsection