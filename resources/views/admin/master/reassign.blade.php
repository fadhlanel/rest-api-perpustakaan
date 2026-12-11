@extends('admin.layouts.app')

@section('title', 'Pindah Buku Lainnya — ' . ucfirst($type))

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-700 font-medium">Dashboard</a>
            <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            <a href="{{ route('admin.master.index', $type) }}" class="hover:text-blue-700 font-medium">Master {{ ucfirst($type) }}</a>
            <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            <span class="text-slate-800 font-medium capitalize">Pindah {{ $type }}</span>
        </div>
        <h2 class="text-2xl font-bold text-slate-800 capitalize">Pindah Buku Lainnya Tanpa {{ ucfirst($type) }}</h2>
        <p class="text-slate-500 text-sm mt-1">
            Buku lainnya yang tidak memiliki {{ $type }} setelah penghapusan. Pilih {{ $type }} baru untuk memperbaiki datanya.
        </p>
    </div>
    <a href="{{ route('admin.master.index', $type) }}" class="inline-flex items-center justify-center gap-2 border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold px-5 py-2.5 rounded-xl text-sm shadow-sm transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Kembali ke Master
    </a>
</div>

@if ($bukus->total() === 0)
    <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-8 text-center">
        <svg class="w-12 h-12 text-emerald-600 mx-auto mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <h3 class="text-lg font-bold text-emerald-800 mb-2">Semua buku sudah memiliki {{ $type }}</h3>
        <p class="text-emerald-700 text-sm">Tidak ada buku lainnya yang perlu dipindah.</p>
        <a href="{{ route('admin.master.index', $type) }}" class="mt-4 inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-5 py-2.5 rounded-xl text-sm shadow-sm transition">
            Lanjut ke Master {{ ucfirst($type) }}
        </a>
    </div>
@else
    <!-- Bulk Reassign -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 mb-6 shadow-sm">
        <h3 class="text-base font-bold text-slate-800 mb-1">Pindah Semua ({{ $bukus->total() }} buku)</h3>
        <p class="text-slate-500 text-sm mb-5">Pindahkan semua buku ke satu {{ $type }}.</p>

        <form action="{{ route('admin.master.reassign.bulk', $type) }}" method="POST" class="flex flex-col sm:flex-row gap-4">
            @csrf
            <div class="flex-1">
                <label for="new_id_bulk" class="block text-xs font-bold text-slate-600 uppercase mb-1.5">Pilih {{ ucfirst($type) }} baru</label>
                <select id="new_id_bulk" name="new_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                    <option value="">— Pilih {{ ucfirst($type) }} —</option>
                    @foreach ($options as $opt)
                        <option value="{{ $opt->id }}">{{ $opt->nama }}</option>
                    @endforeach
                </select>
                @error('new_id')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="self-end">
                <button type="submit" class="inline-flex items-center justify-center gap-2 bg-[#092b72] hover:bg-[#061e50] text-white font-semibold px-6 py-2.5 rounded-xl text-sm shadow-sm transition">
                    Pindahkan Semua ({{ $bukus->total() }} buku)
                </button>
            </div>
        </form>
    </div>

    <!-- Per‑item Table -->
    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
        <div class="px-5 py-4 border-b border-slate-100">
            <h3 class="text-base font-bold text-slate-800">Pilih Buku Satu‑per‑Satu</h3>
            <p class="text-slate-500 text-sm mt-0.5">Atur {{ $type }} untuk setiap buku.</p>
        </div>

        @if ($bukus->total() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <tr>
                            <th class="py-3.5 px-5">Judul Buku</th>
                            <th class="py-3.5 px-5">Penulis</th>
                            <th class="py-3.5 px-5">Penerbit</th>
                            <th class="py-3.5 px-5">Kategori</th>
                            <th class="py-3.5 px-5">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($bukus as $buku)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-4 px-5">
                                    <div class="text-sm font-bold text-slate-800">{{ $buku->judul }}</div>
                                    <div class="text-xs text-slate-500">ISBN: {{ $buku->isbn ?? '–' }}</div>
                                </td>
                                <td class="py-4 px-5 text-sm text-slate-700">{{ $buku->penulis?->nama ?? '–' }}</td>
                                <td class="py-4 px-5 text-sm text-slate-700">{{ $buku->penerbit?->nama ?? '–' }}</td>
                                <td class="py-4 px-5 text-sm text-slate-700">{{ $buku->kategori?->nama ?? '–' }}</td>
                                <td class="py-4 px-5">
                                    <form action="{{ route('admin.master.reassign.item', $type) }}" method="POST" class="flex gap-2">
                                        @csrf
                                        <input type="hidden" name="buku_id" value="{{ $buku->id }}">
                                        <select name="new_id" class="px-3 py-1.5 border border-slate-200 rounded-lg text-sm bg-slate-50 outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                            <option value="">— Pilih —</option>
                                            @foreach ($options as $opt)
                                                <option value="{{ $opt->id }}">{{ $opt->nama }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="inline-flex items-center justify-center gap-1 bg-slate-700 hover:bg-slate-800 text-white text-xs font-semibold px-3 py-1.5 rounded-lg shadow-sm transition">
                                            Pindah
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-5 py-4 border-t border-slate-100">
                {{ $bukus->links() }}
            </div>
        @endif
    </div>
@endif
@endsection