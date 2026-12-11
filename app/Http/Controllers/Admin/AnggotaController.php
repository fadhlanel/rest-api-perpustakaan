<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $query = Anggota::query();

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', '%'.$search.'%')
                    ->orWhere('nis', 'like', '%'.$search.'%')
                    ->orWhere('kelas', 'like', '%'.$search.'%')
                    ->orWhere('temp_nis', 'like', '%'.$search.'%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        $anggota = $query->latest()->paginate(10)->onEachSide(0)->withQueryString();

        return view('admin.anggota.index', compact('anggota'));
    }

    public function create()
    {
        return view('admin.anggota.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nis' => 'required|string|max:20|unique:anggota,nis',
            'nama' => 'required|string|max:255',
            'kelas' => 'nullable|string|max:50',
            'email' => 'nullable|email|unique:anggota,email',
            'telepon' => 'nullable|string|max:30',
            'password' => 'required|string|min:8|max:25',
        ]);
        $data['password'] = Hash::make($data['password']);
        $data['status'] = 'active';
        Anggota::create($data);

        return redirect()->route('admin.anggota.index')->with('success', 'Anggota berhasil ditambah.');
    }

    public function update(Request $request, Anggota $anggota)
    {
        $data = $request->validate([
            'nis' => 'required|string|max:20|unique:anggota,nis,'.$anggota->id,
            'nama' => 'required|string|max:255',
            'kelas' => 'nullable|string|max:50',
            'email' => 'nullable|email|unique:anggota,email,'.$anggota->id,
            'telepon' => 'nullable|string|max:30',
            'password' => 'nullable|string|min:8|max:25',
        ]);
        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $anggota->update($data);

        return back()->with('success', 'Anggota berhasil diupdate.');
    }

    public function destroy(Anggota $anggota)
    {
        // Menghapus baris anggota otomatis membatalkan api_token_hash miliknya,
        // sehingga request API berikutnya dari aplikasi siswa menerima 401.
        $anggota->delete();

        return back()->with('success', 'Anggota berhasil dihapus.');
    }

    /**
     * Setujui pendaftaran NIS baru: pindahkan temp_nis ke nis dan aktifkan akun.
     */
    public function approve(Anggota $anggota)
    {
        if ($anggota->status !== 'pending_approval') {
            return back()->with('error', 'Pendaftaran ini tidak menunggu persetujuan.');
        }

        $newNis = $anggota->temp_nis ?? $anggota->nis;

        if (Anggota::where('nis', $newNis)->where('id', '!=', $anggota->id)->exists()) {
            return back()->with('error', "NIS {$newNis} sudah dipakai anggota lain.");
        }

        $anggota->forceFill([
            'nis' => $newNis,
            'temp_nis' => null,
            'status' => 'active',
        ])->save();

        return back()->with('success', "Pendaftaran {$anggota->nama} disetujui.");
    }

    /**
     * Tolak pendaftaran: blokir akun agar tidak bisa login.
     */
    public function reject(Anggota $anggota)
    {
        if ($anggota->status !== 'pending_approval') {
            return back()->with('error', 'Pendaftaran ini tidak menunggu persetujuan.');
        }

        $anggota->forceFill([
            'status' => 'blocked',
            'api_token_hash' => null,
        ])->save();

        return back()->with('success', "Pendaftaran {$anggota->nama} ditolak.");
    }

    public function show(Anggota $anggota)
    {
        $aktif = $anggota->peminjaman()
            ->where('status', Peminjaman::STATUS_DIPINJAM)
            ->with('buku')
            ->latest()
            ->get();

        $selesai = $anggota->peminjaman()
            ->where('status', Peminjaman::STATUS_DIKEMBALIKAN)
            ->with(['buku', 'pengembalian', 'ulasan'])
            ->latest()
            ->get();

        $denda = $aktif
            ->filter(fn (Peminjaman $peminjaman): bool => $peminjaman->tanggal_jatuh_tempo->isPast())
            ->values();

        $ratings = $anggota->ulasan()
            ->with('buku')
            ->latest()
            ->get();

        return view('admin.anggota.show', compact(
            'anggota',
            'aktif',
            'selesai',
            'denda',
            'ratings'
        ));
    }
}
