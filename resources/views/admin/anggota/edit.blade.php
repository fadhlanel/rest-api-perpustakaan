@extends('admin.layouts.app')

@section('title', 'Edit Siswa / Anggota - ' . $anggota->nama)

@section('content')
@php
    $statusLabels = [
        'active' => 'Aktif',
        'pending' => 'Belum Aktif',
        'pending_approval' => 'Menunggu Persetujuan',
        'blocked' => 'Diblokir',
    ];
    $statusClasses = [
        'active' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
        'pending' => 'bg-amber-100 text-amber-700 border-amber-200',
        'pending_approval' => 'bg-blue-100 text-blue-700 border-blue-200',
        'blocked' => 'bg-slate-200 text-slate-600 border-slate-300',
    ];
@endphp

<div class="mb-6">
    <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-700 font-medium">Dashboard</a>
        <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        <a href="{{ route('admin.anggota.index') }}" class="hover:text-blue-700 font-medium">Data Siswa / Anggota</a>
        <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        <span class="text-slate-800 font-medium">Edit</span>
    </div>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Edit Siswa / Anggota</h2>
            <p class="text-slate-500 text-sm mt-1">Perbarui data {{ $anggota->nama }}. Kosongkan password bila tidak ingin mengubahnya.</p>
        </div>
        <span class="inline-flex items-center self-start px-3 py-1 rounded-lg text-xs font-semibold border {{ $statusClasses[$anggota->status] ?? 'bg-slate-100 text-slate-600 border-slate-200' }}">
            {{ $statusLabels[$anggota->status] ?? $anggota->status }}
        </span>
    </div>
</div>

<div class="max-w-2xl bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
    <form method="POST" action="{{ route('admin.anggota.update', $anggota) }}" class="space-y-5">
        @csrf
        @method('PUT')

        @if($anggota->status === 'pending_approval')
            <div class="rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-xs text-blue-800">
                NIS akun ini masih menunggu persetujuan. Perubahan NIS akan disimpan sebagai NIS pengajuan dan baru dipakai setelah pendaftaran disetujui.
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-600 uppercase mb-1.5">NIS (Nomor Induk Siswa) <span class="text-red-500">*</span></label>
                <input type="text" name="nis" value="{{ old('nis', $anggota->nis ?? $anggota->temp_nis) }}" required placeholder="Contoh: 20241001" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                @error('nis')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 uppercase mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" name="nama" value="{{ old('nama', $anggota->nama) }}" required placeholder="Contoh: Ahmad Fauzan" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                @error('nama')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-600 uppercase mb-1.5">Kelas / Jurusan</label>
                <input type="text" name="kelas" value="{{ old('kelas', $anggota->kelas) }}" placeholder="Contoh: XII RPL 1" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                @error('kelas')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 uppercase mb-1.5">Telepon (Opsional)</label>
                <input type="text" name="telepon" value="{{ old('telepon', $anggota->telepon) }}" placeholder="08xxxxxxxxxx" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                @error('telepon')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-600 uppercase mb-1.5">Email (Opsional)</label>
                <input type="email" name="email" value="{{ old('email', $anggota->email) }}" placeholder="siswa@sekolah.sch.id" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                <p class="text-[11px] text-slate-400 mt-1">
                    @if($anggota->email_verified_at)
                        Email sudah terverifikasi.
                    @else
                        Email belum diverifikasi. Mengubah email akan menghapus status verifikasi.
                    @endif
                </p>
                @error('email')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 uppercase mb-1.5">Password Baru (Opsional)</label>
                <div class="relative">
                    <input type="password" id="password" name="password" minlength="8" maxlength="25" placeholder="Min. 8 karakter, maks. 25" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 pr-10 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                    <button type="button" data-target="password" onclick="togglePasswordVisibility(this)" aria-label="Tampilkan password" class="absolute inset-y-0 right-0 flex items-center justify-center px-3 text-slate-400 hover:text-slate-600 focus:outline-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                    </button>
                </div>
                @error('password')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="bg-[#092b72] hover:bg-[#061e50] text-white font-semibold py-2.5 px-6 rounded-xl text-sm shadow-lg shadow-blue-900/20 transition">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.anggota.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-700 transition">Batal</a>
            <a href="{{ route('admin.anggota.show', $anggota) }}" class="ml-auto text-sm font-medium text-blue-700 hover:text-blue-800 transition">Lihat Detail</a>
        </div>
    </form>
</div>
@endsection
