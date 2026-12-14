@extends('admin.layouts.app')

@section('title', 'Preview Import CSV')

@section('content')
<div class="mb-6">
    <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-700 font-medium">Dashboard</a>
        <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        <a href="{{ route('admin.buku.index') }}" class="hover:text-blue-700 font-medium">Katalog Buku</a>
        <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        <span class="text-slate-800 font-medium">Preview Import</span>
    </div>
    <h2 class="text-2xl font-bold text-slate-800">Preview Data Buku</h2>
    <p class="text-slate-500 text-sm mt-1">Edit data langsung pada tabel. Hanya baris yang dicentang yang diimpor.</p>
</div>

@php($headers = ['Judul', 'ISBN', 'Kategori', 'Penulis', 'Penerbit', 'Stok'])
<form method="POST" action="{{ route('admin.buku.import.process') }}">@csrf
    <div class="md:overflow-x-auto md:rounded-2xl md:border md:border-slate-200 md:bg-white md:shadow-sm">
        <table class="w-full text-left text-sm md:min-w-[900px]">
            <thead class="hidden md:table-header-group bg-slate-50 text-[11px] font-bold text-slate-500 uppercase tracking-wider border-b border-slate-200">
                <tr>
                    <th class="py-3.5 px-5">Pilih</th>
                    @foreach($headers as $header)
                        <th class="py-3.5 px-5">{{ $header }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="block md:table-row-group md:divide-y md:divide-slate-100">
                @foreach($rows as $index => $row)
                    <tr class="mb-4 block rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:mb-0 md:table-row md:rounded-none md:border-0 md:p-0 md:shadow-none hover:bg-slate-50/60 transition">
                        <td class="mb-3 flex items-center justify-between gap-3 border-b border-slate-100 pb-3 md:mb-0 md:table-cell md:border-0 md:px-5 md:py-3">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 md:hidden">Import baris ini</span>
                            <input type="checkbox" name="selected[]" value="{{ $index }}" checked onchange="toggleRow(this,{{ $index }})" class="h-5 w-5 rounded border-slate-300 text-blue-600 focus:ring-2 focus:ring-blue-500">
                        </td>
                        @foreach($row as $column => $value)
                            <td class="block py-1.5 md:table-cell md:px-3 md:py-2">
                                <label class="mb-1 block text-[11px] font-bold uppercase tracking-wider text-slate-500 md:hidden">{{ $headers[$column] ?? 'Kolom' }}</label>
                                <input name="rows[{{ $index }}][{{ $column }}]" value="{{ $value }}" class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-base md:text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-5 flex flex-col gap-3 sm:flex-row">
        <a href="{{ route('admin.buku.import') }}" class="rounded-xl border border-slate-300 px-5 py-2.5 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">Pilih File Lain</a>
        <button class="rounded-xl bg-emerald-700 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-800">Impor Data Terpilih</button>
    </div>
</form>

<script>function toggleRow(box,index){document.querySelectorAll('[name^="rows['+index+']"]').forEach(function(input){input.disabled=!box.checked})}</script>
@endsection