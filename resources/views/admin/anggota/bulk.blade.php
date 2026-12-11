@extends('admin.layouts.app')

@section('title', 'Tambah Banyak Siswa / Anggota')

@section('content')
<div class="mb-6">
    <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-700 font-medium">Dashboard</a>
        <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        <a href="{{ route('admin.anggota.index') }}" class="hover:text-blue-700 font-medium">Data Siswa / Anggota</a>
        <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        <span class="text-slate-800 font-medium">Tambah Banyak</span>
    </div>
    <h2 class="text-2xl font-bold text-slate-800">Tambah Banyak Siswa / Anggota</h2>
    <p class="text-slate-500 text-sm mt-1">Impor banyak siswa sekaligus dari file CSV berisi Nama, NIS, dan Kelas.</p>
</div>

<div class="max-w-3xl space-y-5">
    <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800 flex gap-3">
        <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <div>
            <p class="font-semibold">Semua data hasil bulk add berstatus "Belum Aktif".</p>
            <p class="mt-1 text-amber-700">Siswa dapat mengaktifkan akun sendiri dengan mendaftar di aplikasi memakai NIS tersebut, lalu memverifikasi email. Setelah itu akun otomatis aktif tanpa perlu persetujuan admin.</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
            <div>
                <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Unggah File CSV</h3>
                <p class="text-xs text-slate-500 mt-1">Kolom wajib: Nama, NIS, Kelas. Gunakan template agar format sesuai.</p>
            </div>
            <a href="{{ route('admin.anggota.bulk.template') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-700 hover:text-blue-800 hover:underline whitespace-nowrap">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Unduh template CSV
            </a>
        </div>

        <form class="space-y-5" method="POST" action="{{ route('admin.anggota.bulk.preview') }}" enctype="multipart/form-data">
            @csrf
            <div>
                <label for="file" class="block text-xs font-bold text-slate-600 uppercase mb-1.5">File CSV</label>
                <input id="file" name="file" type="file" accept=".csv,.txt" required class="block w-full rounded-xl border border-slate-200 bg-slate-50 p-3 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                <p id="fileName" class="text-xs text-slate-500 mt-2">Belum ada file dipilih.</p>
                @error('file')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button class="bg-[#092b72] hover:bg-[#061e50] text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-blue-900/20 transition">
                    Tampilkan Preview
                </button>
                <a href="{{ route('admin.anggota.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-700 transition">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>document.getElementById('file').addEventListener('change',function(){document.getElementById('fileName').textContent=this.files[0]?this.files[0].name:'Belum ada file dipilih.'})</script>
@endsection
