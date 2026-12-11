@extends('admin.layouts.app')

@section('title', 'Persetujuan Profil')

@section('content')
<div class="mb-6">
    <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-700 font-medium">Dashboard</a>
        <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        <span class="text-slate-800 font-medium">Persetujuan Profil</span>
    </div>
    <h2 class="text-2xl font-bold text-slate-800">Persetujuan Perubahan Profil</h2>
    <p class="text-slate-500 text-sm mt-1">Periksa data yang diajukan siswa sebelum diterapkan.</p>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-100 flex flex-wrap gap-3 items-end">
        <div class="relative flex-1 min-w-[200px]">
            <svg class="absolute left-3 top-3 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            <input type="search" id="permintaanSearch" name="search" value="{{ request('search') }}" placeholder="Cari nama atau NIS siswa..." class="flex-1 bg-slate-50 border border-slate-200 rounded-xl pl-10 pr-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
        </div>
        <select id="permintaanStatusFilter" name="status" class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
            <option value="">Semua Status</option>
            <option value="pending" @selected(request('status') === 'pending')>Pending</option>
            <option value="disetujui" @selected(request('status') === 'disetujui')>Disetujui</option>
            <option value="ditolak" @selected(request('status') === 'ditolak')>Ditolak</option>
        </select>
        <button type="button" onclick="resetPermintaanSearch()" class="px-4 py-2 text-sm text-slate-500 flex items-center hover:text-slate-700 hover:bg-slate-100 rounded-xl whitespace-nowrap transition">Reset</button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[760px] text-left">
            <thead class="border-b border-slate-100 bg-slate-50 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                <tr>
                    <th class="py-3.5 px-5">Siswa</th>
                    <th class="py-3.5 px-5">Perubahan</th>
                    <th class="py-3.5 px-5">Status</th>
                    <th class="py-3.5 px-5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody id="permintaanTableBody" class="divide-y divide-slate-100">
                @forelse($permintaan as $item)
                <tr class="hover:bg-slate-50/60 transition">
                    <td class="py-4 px-5 align-top">
                        <p class="font-bold text-slate-800 text-sm">{{ $item->anggota->nama }}</p>
                        <p class="mt-1 text-xs text-slate-500">NIS {{ $item->anggota->nis }}</p>
                        <p class="mt-1 text-xs text-slate-400">{{ $item->created_at->format('d M Y H:i') }}</p>
                    </td>
                    <td class="py-4 px-5 align-top">
                        <dl class="space-y-1 text-sm">
                            @foreach($item->perubahan as $field => $value)
                                <div class="flex gap-2">
                                    <dt class="w-16 font-semibold text-slate-500">{{ ucfirst($field) }}</dt>
                                    <dd class="text-slate-800">{{ $value ?: '(kosong)' }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </td>
                    <td class="py-4 px-5 align-top">
                        <span class="rounded-lg px-2.5 py-1 text-xs font-bold {{ ['pending' => 'bg-amber-50 text-amber-700 border border-amber-200', 'disetujui' => 'bg-emerald-50 text-emerald-700 border border-emerald-200', 'ditolak' => 'bg-red-50 text-red-700 border border-red-200'][$item->status] ?? 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                            {{ ucfirst($item->status) }}
                        </span>
                    </td>
                    <td class="py-4 px-5 text-right align-top">
                        @if($item->status === 'pending')
                        <div class="flex justify-end gap-2">
                            <form method="POST" action="{{ route('admin.permintaan.approve', $item) }}" data-confirm="Setujui permintaan ini?">
                                @csrf
                                <button class="rounded-lg bg-emerald-600 hover:bg-emerald-700 px-3 py-2 text-xs font-semibold text-white transition">Setujui</button>
                            </form>
                            <form method="POST" action="{{ route('admin.permintaan.reject', $item) }}" data-confirm="Tolak permintaan ini?">
                                @csrf
                                <button class="rounded-lg bg-red-600 hover:bg-red-700 px-3 py-2 text-xs font-semibold text-white transition">Tolak</button>
                            </form>
                        </div>
                        @else
                        <span class="text-xs text-slate-400">{{ $item->reviewer?->name ?? 'Admin' }}</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-5 py-12 text-center text-sm text-slate-500">Belum ada permintaan perubahan profil.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div id="permintaanPagination" class="border-t border-slate-100 px-5 py-4">
        {{ $permintaan->links() }}
    </div>
</div>

<script>
  function permintaanSearchUrl(search) {
    const url = new URL(window.location.href);
    const filters = {
      search,
      status: document.getElementById('permintaanStatusFilter').value,
    };
    url.search = '';
    Object.entries(filters).forEach(([key, value]) => {
      if (value) url.searchParams.set(key, value);
    });
    return url.toString();
  }

  let permintaanSearchDebounce;
  document.getElementById('permintaanStatusFilter').addEventListener('change', () => fetchPermintaanResults(document.getElementById('permintaanSearch').value));
  document.getElementById('permintaanSearch').addEventListener('input', function () {
    clearTimeout(permintaanSearchDebounce);
    const value = this.value;
    permintaanSearchDebounce = setTimeout(() => fetchPermintaanResults(value), 300);
  });

  function resetPermintaanSearch() {
    const input = document.getElementById('permintaanSearch');
    input.value = '';
    document.getElementById('permintaanStatusFilter').value = '';
    fetchPermintaanResults('');
  }

  async function fetchPermintaanResults(search) {
    try {
      const res = await fetch(permintaanSearchUrl(search));
      if (!res.ok) return;
      const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
      const tbody = doc.getElementById('permintaanTableBody');
      const pagination = doc.getElementById('permintaanPagination');
      if (tbody) document.getElementById('permintaanTableBody').innerHTML = tbody.innerHTML;
      if (pagination) document.getElementById('permintaanPagination').innerHTML = pagination.innerHTML;
      window.history.replaceState(null, '', permintaanSearchUrl(search));
    } catch (_) {
      // abaikan
    }
  }
</script>
@endsection