@extends('admin.layouts.app')

@section('title', 'Data Siswa & Anggota')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-700 font-medium">Dashboard</a>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            <span class="text-slate-800 font-medium">Data Siswa / Anggota</span>
        </div>
        <h2 class="text-2xl font-bold text-slate-800">Data Siswa & Anggota</h2>
        <p class="text-slate-500 text-sm mt-1">Kelola akun siswa peminjam buku. Akun di sini digunakan siswa untuk login di aplikasi Android menggunakan NIS dan password.</p>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.anggota.bulk') }}" class="inline-flex items-center justify-center gap-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 font-semibold px-4 py-2.5 rounded-xl text-sm shadow-sm transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
            Tambah Banyak
        </a>
        <a href="{{ route('admin.anggota.create') }}" class="inline-flex items-center justify-center gap-2 bg-[#092b72] hover:bg-[#061e50] text-white font-semibold px-5 py-2.5 rounded-xl text-sm shadow-lg shadow-blue-900/20 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Siswa / Anggota
        </a>
    </div>
</div>

<div class="space-y-5">
    <!-- Filter Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4">
        <div class="flex gap-2 items-end flex-wrap">
            <div class="relative flex-1 min-w-[200px]">
                <svg class="absolute left-3 top-3 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <input type="search" id="anggotaSearch" name="search" value="{{ request('search') }}" placeholder="Cari nama, NIS, atau kelas siswa..." class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-10 pr-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
            </div>
            <select id="statusFilter" class="bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm font-medium focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                <option value="">Semua Status</option>
                <option value="active" @selected(request('status') === 'active')>Aktif</option>
                <option value="pending" @selected(request('status') === 'pending')>Belum Aktif</option>
                <option value="pending_approval" @selected(request('status') === 'pending_approval')>Menunggu Persetujuan</option>
                <option value="blocked" @selected(request('status') === 'blocked')>Diblokir</option>
            </select>
            <select id="kelasFilter" class="bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm font-medium focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                <option value="">Semua Kelas</option>
                @foreach($kelasList as $kelas)
                    <option value="{{ $kelas }}" @selected(request('kelas') === $kelas)>{{ $kelas }}</option>
                @endforeach
            </select>
            <button type="button" onclick="resetAnggotaSearch()" class="px-4 py-2.5 text-sm font-medium text-slate-500 hover:text-slate-700 hover:bg-slate-100 rounded-xl transition whitespace-nowrap">Reset</button>
        </div>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-800">Daftar Siswa Terdaftar</h3>
            <span class="text-xs font-medium text-slate-500 bg-slate-100 px-3 py-1 rounded-full">{{ $anggota->total() }} siswa</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-[11px] font-bold text-slate-500 uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="py-3.5 px-5">NIS</th>
                        <th class="py-3.5 px-5">Nama Lengkap</th>
                        <th class="py-3.5 px-5">Kelas</th>
                        <th class="py-3.5 px-5">Email</th>
                        <th class="py-3.5 px-5">Usia Akun</th>
                        <th class="py-3.5 px-5">Status</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="anggotaTableBody" class="divide-y divide-slate-100">
                    @forelse($anggota as $item)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-3.5 px-5 font-mono font-semibold text-xs text-blue-800">
                                {{ $item->nis ?: ($item->temp_nis ? '('. $item->temp_nis .')' : '-') }}
                            </td>
                            <td class="py-3.5 px-5 font-medium text-slate-800">{{ $item->nama }}</td>
                            <td class="py-3.5 px-5">
                                <span class="inline-block bg-slate-100 text-slate-700 text-xs px-2.5 py-1 rounded-lg">{{ $item->kelas ?: '-' }}</span>
                            </td>
                            <td class="py-3.5 px-5 text-xs text-slate-500">
                                @if($item->email)
                                    <span class="inline-block max-w-[220px] truncate align-bottom" title="{{ $item->email }}">{{ $item->email }}</span>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 text-xs text-slate-500">
                                @if($item->email_verified_at)
                                    {{ $item->email_verified_at->diffForHumans(null, true) }}
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-5">
                                @php
                                    $statusClasses = [
                                        'active' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                        'pending' => 'bg-amber-100 text-amber-700 border-amber-200',
                                        'pending_approval' => 'bg-blue-100 text-blue-700 border-blue-200',
                                        'blocked' => 'bg-slate-200 text-slate-600 border-slate-300',
                                    ];
                                    $statusLabels = [
                                        'active' => 'Aktif',
                                        'pending' => 'Belum Aktif',
                                        'pending_approval' => 'Menunggu Persetujuan',
                                        'blocked' => 'Diblokir',
                                    ];
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold border {{ $statusClasses[$item->status] ?? 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                    {{ $statusLabels[$item->status] ?? $item->status }}
                                </span>
                            </td>
                            <td class="py-3 px-5">
                                <div class="flex justify-end items-center gap-2 flex-wrap">
                                    <a href="{{ route('admin.anggota.show', $item) }}"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 border border-blue-100 text-xs font-semibold hover:bg-blue-100 transition whitespace-nowrap">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        Detail
                                    </a>

                                    <a href="{{ route('admin.anggota.edit', $item) }}"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-50 text-slate-700 border border-slate-200 text-xs font-semibold hover:bg-slate-100 transition whitespace-nowrap">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        Edit
                                    </a>

                                    @if($item->status === 'pending_approval')
                                        <form method="POST" action="{{ route('admin.anggota.approve', $item) }}"
                                              data-confirm="Setujui pendaftaran {{ $item->nama }}? NIS {{ $item->temp_nis }} akan diaktifkan dan siswa bisa meminjam buku.">
                                            @csrf
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-100 text-xs font-semibold hover:bg-emerald-100 transition whitespace-nowrap">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                Setuju
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('admin.anggota.reject', $item) }}"
                                              data-confirm="Tolak pendaftaran {{ $item->nama }}? Akun akan diblokir dan tidak bisa login.">
                                            @csrf
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-red-50 text-red-700 border border-red-100 text-xs font-semibold hover:bg-red-100 transition whitespace-nowrap">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                                Tolak
                                            </button>
                                        </form>
                                    @endif

                                    @if($item->status === 'blocked')
                                        <form method="POST" action="{{ route('admin.anggota.unblock', $item) }}"
                                              data-confirm="Buka blokir akun {{ $item->nama }}? Akun bisa login kembali bila sudah terverifikasi.">
                                            @csrf
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-amber-50 text-amber-700 border border-amber-100 text-xs font-semibold hover:bg-amber-100 transition whitespace-nowrap">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/>
                                                </svg>
                                                Buka Blokir
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('admin.anggota.block', $item) }}"
                                              data-confirm="Blokir akun {{ $item->nama }}? Jika sedang login di aplikasi, sesinya akan berakhir.">
                                            @csrf
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 border border-slate-200 text-xs font-semibold hover:bg-slate-200 transition whitespace-nowrap">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                                </svg>
                                                Blokir
                                            </button>
                                        </form>
                                    @endif

                                    <form method="POST" action="{{ route('admin.anggota.destroy', $item) }}"
                                          data-confirm="Hapus siswa {{ $item->nama }}? Jika siswa sedang login di aplikasi, sesinya akan langsung berakhir.">
                                        @csrf
                                        @method('DELETE')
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
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                <svg class="w-12 h-12 mx-auto text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                <p class="text-sm font-medium text-slate-500">Belum ada data siswa.</p>
                                <p class="text-xs text-slate-400 mt-1">Klik "Tambah Siswa / Anggota" agar siswa dapat masuk ke aplikasi Android.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div id="anggotaPagination">
            @if($anggota->hasPages())
                <div class="px-5 py-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $anggota->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<script>
  function anggotaSearchUrl(search, status, kelas) {
    const url = new URL(window.location.href);
    const params = new URLSearchParams();
    if (search) params.set('search', search);
    if (status) params.set('status', status);
    if (kelas) params.set('kelas', kelas);
    url.search = params.toString();
    return url.toString();
  }

  function currentAnggotaFilters() {
    return {
      search: document.getElementById('anggotaSearch').value,
      status: document.getElementById('statusFilter').value,
      kelas: document.getElementById('kelasFilter').value,
    };
  }

  let anggotaSearchDebounce;
  document.getElementById('anggotaSearch').addEventListener('input', function () {
    clearTimeout(anggotaSearchDebounce);
    const value = this.value;
    const filters = currentAnggotaFilters();
    anggotaSearchDebounce = setTimeout(() => fetchAnggotaResults(value, filters.status, filters.kelas), 300);
  });

  document.getElementById('statusFilter').addEventListener('change', function () {
    const filters = currentAnggotaFilters();
    fetchAnggotaResults(filters.search, this.value, filters.kelas);
  });

  document.getElementById('kelasFilter').addEventListener('change', function () {
    const filters = currentAnggotaFilters();
    fetchAnggotaResults(filters.search, filters.status, this.value);
  });

  function resetAnggotaSearch() {
    document.getElementById('anggotaSearch').value = '';
    document.getElementById('statusFilter').value = '';
    document.getElementById('kelasFilter').value = '';
    fetchAnggotaResults('', '', '');
  }

  async function fetchAnggotaResults(search, status, kelas) {
    try {
      const res = await fetch(anggotaSearchUrl(search, status, kelas));
      if (!res.ok) return;
      const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
      const tbody = doc.getElementById('anggotaTableBody');
      const pagination = doc.getElementById('anggotaPagination');
      if (tbody) document.getElementById('anggotaTableBody').innerHTML = tbody.innerHTML;
      if (pagination) document.getElementById('anggotaPagination').innerHTML = pagination.innerHTML;
      window.history.replaceState(null, '', anggotaSearchUrl(search, status, kelas));
    } catch (_) {
      // abaikan
    }
  }
</script>
@endsection