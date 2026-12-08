<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengaturanController extends Controller
{
    public function edit(): View
    {
        $settings = [];
        foreach (Pengaturan::DEFAULTS as $key => $default) {
            $settings[$key] = Pengaturan::get($key, $default);
        }

        return view('admin.pengaturan.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_perpustakaan' => ['required', 'string', 'max:100'],
            'nama_sekolah' => ['required', 'string', 'max:100'],
            'durasi_peminjaman' => ['required', 'integer', 'min:1', 'max:7'],
            'tarif_denda_per_hari' => ['required', 'integer', 'min:0'],
            'batas_buku' => ['required', 'integer', 'min:1', 'max:10'],
            'durasi_perpanjangan' => ['required', 'integer', 'min:1', 'max:1'],
            'status_layanan' => ['required', 'in:aktif,pemeliharaan,tutup'],
            'whatsapp_nomor' => ['nullable', 'string', 'max:30'],
            'whatsapp_template' => ['nullable', 'string', 'max:500'],
        ]);

        foreach ($data as $key => $value) {
            Pengaturan::set($key, (string) $value);
        }

        return back()->with('success', 'Pengaturan sistem berhasil diperbarui.');
    }
}
