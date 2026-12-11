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

<form method="POST" action="{{ route('admin.buku.import.process') }}">@csrf
    <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table class="w-full min-w-[900px] text-left text-sm">
            <thead class="bg-slate-50 text-[11px] font-bold text-slate-500 uppercase tracking-wider border-b border-slate-200">
                <tr>
                    <th class="py-3.5 px-5">Pilih</th>
                    @foreach(['Judul','ISBN','Kategori','Penulis','Penerbit','Stok'] as $header)
                        <th class="py-3.5 px-5">{{ $header }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($rows as $index => $row)
                    <tr class="hover:bg-slate-50/60 transition">
                        <td class="py-3 px-5">
                            <input type="checkbox" name="selected[]" value="{{ $index }}" checked onchange="toggleRow(this,{{ $index }})" class="w-4 h-4 text-blue-600 border-slate-300 rounded focus:ring-blue-500 focus:ring-2">
                        </td>
                        @foreach($row as $column => $value)
                            <td class="py-2 px-3">
                                <input name="rows[{{ $index }}][{{ $column }}]" value="{{ $value }}" class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-5 flex gap-3">
        <a href="{{ route('admin.buku.import') }}" class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">Pilih File Lain</a>
        <button class="bg-emerald-700 hover:bg-emerald-800 rounded-xl px-5 py-2.5 text-sm font-semibold text-white transition">Impor Data Terpilih</button>
    </div>
</form>

<script>function toggleRow(box,index){document.querySelectorAll('[name^="rows['+index+']"]').forEach(function(input){input.disabled=!box.checked})}</script>
@endsection