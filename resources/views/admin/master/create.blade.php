@extends('admin.layouts.app')

@section('title', 'Tambah ' . ucfirst($type))

@section('content')
<div class="mb-6">
    <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-700 font-medium">Dashboard</a>
        <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        <a href="{{ route('admin.master.index', $type) }}" class="hover:text-blue-700 font-medium capitalize">{{ $type }}</a>
        <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        <span class="text-slate-800 font-medium">Tambah Baru</span>
    </div>
    <h2 class="text-2xl font-bold text-slate-800 capitalize">Tambah Data {{ $type }}</h2>
    <p class="text-slate-500 text-sm mt-1">Tambahkan {{ $type }} baru yang akan tersedia di pilihan form buku.</p>
</div>

<div class="max-w-2xl">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.master.store', $type) }}" class="space-y-5">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-600 uppercase mb-1.5">Nama {{ $type }} <span class="text-red-500">*</span></label>
                <input type="text" name="nama" value="{{ old('nama') }}" required placeholder="{{ $type === 'kategori' ? 'Contoh: Sains Terapan' : ($type === 'penulis' ? 'Contoh: Tere Liye' : 'Contoh: Gramedia Pustaka Utama') }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                @error('nama')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="bg-[#092b72] hover:bg-[#061e50] text-white font-semibold py-2.5 px-6 rounded-xl text-sm shadow-lg shadow-blue-900/20 transition">
                    Simpan {{ ucfirst($type) }}
                </button>
                <a href="{{ route('admin.master.index', $type) }}" class="text-sm font-medium text-slate-500 hover:text-slate-700 transition">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection