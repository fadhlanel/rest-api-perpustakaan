@extends('admin.layouts.app')

@section('title', 'Pratinjau Tambah Banyak Anggota')

@section('content')
<div class="mb-6">
    <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-700 font-medium">Dashboard</a>
        <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        <a href="{{ route('admin.anggota.index') }}" class="hover:text-blue-700 font-medium">Data Siswa / Anggota</a>
        <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        <a href="{{ route('admin.anggota.bulk') }}" class="hover:text-blue-700 font-medium">Tambah Banyak</a>
        <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        <span class="text-slate-800 font-medium">Preview</span>
    </div>
    <h2 class="text-2xl font-bold text-slate-800">Preview Data Siswa</h2>
    <p class="text-slate-500 text-sm mt-1">Edit data langsung pada tabel. Centang baris yang ingin disimpan. Baris bermasalah dapat diperbaiki lalu dicentang; data tetap divalidasi ulang saat disimpan.</p>
</div>

@php
    $totalValid = collect($rows)->where('valid', true)->count();
    $totalInvalid = collect($rows)->where('valid', false)->count();
@endphp

<div class="mb-4 flex flex-wrap items-center gap-3 text-xs">
    <span class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 px-3 py-1.5 font-semibold">{{ $totalValid }} baris siap diimpor</span>
    @if($totalInvalid > 0)
        <span class="inline-flex items-center gap-1.5 rounded-lg bg-red-50 text-red-700 border border-red-200 px-3 py-1.5 font-semibold">{{ $totalInvalid }} baris bermasalah</span>
    @endif
</div>

<form method="POST" action="{{ route('admin.anggota.bulk.store') }}">@csrf
    <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table class="w-full min-w-[760px] text-left text-sm">
            <thead class="bg-slate-50 text-[11px] font-bold text-slate-500 uppercase tracking-wider border-b border-slate-200">
                <tr>
                    <th class="py-3.5 px-5">Pilih</th>
                    <th class="py-3.5 px-5">Nama</th>
                    <th class="py-3.5 px-5">NIS</th>
                    <th class="py-3.5 px-5">Kelas</th>
                    <th class="py-3.5 px-5">Keterangan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($rows as $index => $row)
                    <tr class="{{ $row['valid'] ? 'hover:bg-slate-50/60' : 'bg-red-50/40' }} transition">
                        <td class="py-3 px-5">
                            <input type="checkbox" name="selected[]" value="{{ $index }}"
                                   @checked($row['valid'])
                                   class="w-4 h-4 text-blue-600 border-slate-300 rounded focus:ring-blue-500 focus:ring-2">
                        </td>
                        <td class="py-2 px-3">
                            <input name="rows[{{ $index }}][nama]" value="{{ $row['nama'] }}"
                                   class="w-full min-w-[160px] rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        </td>
                        <td class="py-2 px-3">
                            <input name="rows[{{ $index }}][nis]" value="{{ $row['nis'] }}"
                                   class="w-full min-w-[120px] rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        </td>
                        <td class="py-2 px-3">
                            <input name="rows[{{ $index }}][kelas]" value="{{ $row['kelas'] }}"
                                   class="w-full min-w-[120px] rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        </td>
                        <td class="py-2 px-3">
                            @if($row['valid'])
                                <span class="inline-flex items-center gap-1 text-xs font-medium text-emerald-700">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    Valid
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 text-xs font-medium text-red-700">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                    {{ $row['alasan'] }}
                                </span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-5 flex flex-wrap items-center gap-3">
        <a href="{{ route('admin.anggota.bulk') }}" class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">Pilih File Lain</a>
        <button class="bg-emerald-700 hover:bg-emerald-800 rounded-xl px-5 py-2.5 text-sm font-semibold text-white transition" @disabled($totalValid === 0)>
            Simpan Data Terpilih
        </button>
        <a href="{{ route('admin.anggota.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-700 transition">Batal</a>
    </div>
</form>
@endsection
