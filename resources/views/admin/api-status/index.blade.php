@extends('admin.layouts.app')

@section('title', 'Status API')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">
    <header>
        <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-700 font-medium">Dashboard</a>
            <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            <span class="text-slate-800 font-medium">Status API</span>
        </div>
        <h1 class="text-2xl font-bold text-slate-900">Status API</h1>
        <p class="mt-1 text-sm text-slate-600">Pemeriksaan koneksi backend untuk aplikasi mobile.</p>
    </header>

    <section class="grid gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">API</p>
            <p class="mt-2 text-lg font-bold {{ $databaseOk ? 'text-emerald-700' : 'text-red-700' }}">
                {{ $databaseOk ? 'API aktif' : 'API bermasalah' }}
            </p>
            <p class="mt-1 break-all text-xs text-slate-500">{{ $apiUrl }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Database</p>
            <p class="mt-2 text-lg font-bold {{ $databaseOk ? 'text-emerald-700' : 'text-red-700' }}">
                {{ $databaseOk ? 'Database terhubung' : 'Database tidak tersedia' }}
            </p>
            <p class="mt-1 text-xs text-slate-500">{{ $bookCount }} buku terdaftar</p>
        </div>
    </section>

    <div class="flex items-center justify-between rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-sm text-slate-600">Diperiksa: {{ $checkedAt->format('d M Y, H:i:s') }}</p>
        <a href="{{ route('admin.status-api') }}" class="rounded-xl bg-[#092b72] hover:bg-[#061e50] px-4 py-2 text-sm font-semibold text-white transition focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">Periksa ulang</a>
    </div>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-5 py-4">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="font-bold text-slate-900 text-sm">Log request API</h2>
                    <p class="mt-1 text-xs text-slate-500">Maksimal 20 request terbaru. Token dan kredensial tidak dicatat.</p>
                </div>
                <dl class="flex gap-4 text-xs">
                    <div><dt class="text-slate-500">Total</dt><dd class="font-bold text-slate-900">{{ $logStats['total'] }}</dd></div>
                    <div><dt class="text-slate-500">Sukses</dt><dd class="font-bold text-emerald-700">{{ $logStats['success'] }}</dd></div>
                    <div><dt class="text-slate-500">Error</dt><dd class="font-bold text-red-700">{{ $logStats['error'] }}</dd></div>
                </dl>
            </div>
        </div>
        <div class="max-h-96 overflow-auto">
            <table class="w-full min-w-[40rem] text-left text-sm">
                <thead class="sticky top-0 z-10 bg-slate-50 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                    <tr><th class="px-5 py-3">Waktu</th><th class="px-5 py-3">Method</th><th class="px-5 py-3">Path</th><th class="px-5 py-3">Status</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($logs as $log)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="whitespace-nowrap px-5 py-3 text-slate-600"><time>{{ $log['time'] ?? '-' }}</time></td>
                            <td class="px-5 py-3"><span class="rounded-lg bg-blue-50 px-2 py-1 text-xs font-bold text-blue-700">{{ $log['method'] ?? '-' }}</span></td>
                            <td class="max-w-[28rem] truncate px-5 py-3 font-mono text-xs text-slate-600" title="{{ $log['path'] ?? '-' }}">{{ $log['path'] ?? '-' }}</td>
                            @php($status = (int) ($log['status'] ?? 500))
                            <td class="px-5 py-3 font-bold {{ $status < 300 ? 'text-emerald-700' : ($status < 400 ? 'text-slate-600' : ($status < 500 ? 'text-amber-700' : 'text-red-700')) }}">{{ $status }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-8 text-center text-sm text-slate-500">Belum ada request API.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection