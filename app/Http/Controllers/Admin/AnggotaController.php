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

        if ($request->filled('kelas')) {
            $query->where('kelas', $request->string('kelas')->toString());
        }

        $anggota = $query->latest()->paginate(10)->onEachSide(0)->withQueryString();

        $kelasList = Anggota::query()
            ->whereNotNull('kelas')
            ->where('kelas', '!=', '')
            ->distinct()
            ->orderBy('kelas')
            ->pluck('kelas');

        return view('admin.anggota.index', compact('anggota', 'kelasList'));
    }

    public function create()
    {
        return view('admin.anggota.create');
    }

    public function edit(Anggota $anggota)
    {
        return view('admin.anggota.edit', compact('anggota'));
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
        // Akun yang masih menunggu persetujuan menyimpan NIS baru di temp_nis,
        // bukan di kolom nis (yang sengaja dikosongkan agar tidak bentrok).
        $isPendingApproval = $anggota->status === 'pending_approval';
        $nisColumn = $isPendingApproval ? 'temp_nis' : 'nis';

        $data = $request->validate([
            'nis' => 'required|string|max:20|unique:anggota,'.$nisColumn.','.$anggota->id,
            'nama' => 'required|string|max:255',
            'kelas' => 'nullable|string|max:50',
            'email' => 'nullable|email|unique:anggota,email,'.$anggota->id,
            'telepon' => 'nullable|string|max:30',
            'password' => 'nullable|string|min:8|max:25',
        ]);

        if ($isPendingApproval) {
            $data['temp_nis'] = $data['nis'];
            unset($data['nis']);
        }

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        // Email baru harus diverifikasi ulang sebelum dipakai untuk reset password.
        if (array_key_exists('email', $data) && $data['email'] !== $anggota->email) {
            $data['email_verified_at'] = null;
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

    /**
     * Blokir akun agar tidak bisa login dari aplikasi siswa.
     */
    public function block(Anggota $anggota)
    {
        if ($anggota->status === 'blocked') {
            return back()->with('error', 'Akun ini sudah diblokir.');
        }

        $anggota->forceFill([
            'status' => 'blocked',
            'api_token_hash' => null,
        ])->save();

        return back()->with('success', "Akun {$anggota->nama} berhasil diblokir.");
    }

    /**
     * Buka blokir akun. Akun kembali aktif bila sudah terverifikasi,
     * atau kembali "Belum Aktif" bila belum pernah mendaftar.
     */
    public function unblock(Anggota $anggota)
    {
        if ($anggota->status !== 'blocked') {
            return back()->with('error', 'Akun ini tidak sedang diblokir.');
        }

        // Kembalikan ke status yang sesuai: pengajuan yang ditolak kembali
        // menunggu persetujuan, akun terverifikasi kembali aktif, dan akun
        // bulk add yang belum diklaim kembali "Belum Aktif".
        $status = match (true) {
            $anggota->temp_nis !== null => 'pending_approval',
            $anggota->password && $anggota->email_verified_at => 'active',
            default => 'pending',
        };

        $anggota->forceFill(['status' => $status])->save();

        return back()->with('success', "Blokir akun {$anggota->nama} dibuka.");
    }

    public function bulkForm()
    {
        return view('admin.anggota.bulk');
    }

    /**
     * Parse CSV (Nama, NIS, Kelas) dan tampilkan preview sebelum disimpan.
     */
    public function bulkPreview(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:5120',
        ], [
            'file.required' => 'File CSV wajib dipilih.',
            'file.mimes' => 'File harus berformat CSV.',
            'file.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        $handle = fopen($request->file('file')->getRealPath(), 'r');

        if ($handle === false) {
            return back()->withErrors(['file' => 'File tidak dapat dibaca.']);
        }

        $headers = fgetcsv($handle) ?: [];
        $normalized = array_map(fn ($header): string => strtolower(trim((string) $header)), $headers);

        $column = function (array $aliases, int $fallback) use ($normalized): int {
            foreach ($normalized as $index => $header) {
                if (in_array($header, $aliases, true)) {
                    return $index;
                }
            }

            return $fallback;
        };

        $namaIndex = $column(['nama', 'nama lengkap', 'name'], 0);
        $nisIndex = $column(['nis', 'nomor induk siswa'], 1);
        $kelasIndex = $column(['kelas', 'jurusan', 'kelas / jurusan', 'class'], 2);

        $rows = [];
        $seenNis = [];

        while (($row = fgetcsv($handle)) !== false) {
            $row = array_map(fn ($value): string => trim((string) $value), $row);

            if (implode('', $row) === '') {
                continue;
            }

            $nama = $row[$namaIndex] ?? '';
            $nis = $row[$nisIndex] ?? '';
            $kelas = $row[$kelasIndex] ?? '';

            $alasan = null;

            if ($nama === '') {
                $alasan = 'Nama kosong';
            } elseif ($nis === '') {
                $alasan = 'NIS kosong';
            } elseif (! preg_match('/^[a-zA-Z0-9]+$/', $nis)) {
                $alasan = 'NIS hanya boleh huruf dan angka';
            } elseif (mb_strlen($nis) > 20) {
                $alasan = 'NIS maksimal 20 karakter';
            } elseif (isset($seenNis[$nis])) {
                $alasan = 'NIS duplikat di file ini';
            } elseif (Anggota::where('nis', $nis)->orWhere('temp_nis', $nis)->exists()) {
                $alasan = 'NIS sudah terdaftar';
            } else {
                $seenNis[$nis] = true;
            }

            $rows[] = [
                'nama' => $nama,
                'nis' => $nis,
                'kelas' => $kelas,
                'valid' => $alasan === null,
                'alasan' => $alasan,
            ];
        }

        fclose($handle);

        if ($rows === []) {
            return back()->withErrors(['file' => 'File CSV tidak berisi baris data.']);
        }

        return view('admin.anggota.bulk-preview', compact('rows'));
    }

    /**
     * Simpan baris terpilih sebagai akun "Belum Aktif" (pre-registered).
     */
    public function bulkStore(Request $request)
    {
        $selected = $request->input('selected', []);
        $rows = $request->input('rows', []);

        $berhasil = 0;
        $dilewati = 0;

        foreach ($selected as $index) {
            $row = $rows[$index] ?? null;

            if (! is_array($row)) {
                $dilewati++;

                continue;
            }

            $nama = trim((string) ($row['nama'] ?? ''));
            $nis = trim((string) ($row['nis'] ?? ''));
            $kelas = trim((string) ($row['kelas'] ?? ''));

            if ($nama === '' || $nis === '' || ! preg_match('/^[a-zA-Z0-9]+$/', $nis) || mb_strlen($nis) > 20) {
                $dilewati++;

                continue;
            }

            if (Anggota::where('nis', $nis)->orWhere('temp_nis', $nis)->exists()) {
                $dilewati++;

                continue;
            }

            Anggota::create([
                'nis' => $nis,
                'nama' => $nama,
                'kelas' => $kelas !== '' ? $kelas : null,
                'status' => 'pending',
                'pre_registered' => true,
            ]);

            $berhasil++;
        }

        return redirect()->route('admin.anggota.index')->with(
            'success',
            "Bulk add selesai. Ditambahkan: {$berhasil}, dilewati: {$dilewati}."
        );
    }

    public function bulkTemplate()
    {
        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Nama', 'NIS', 'Kelas']);
            fputcsv($handle, ['Ahmad Fauzan', '20241001', 'XII RPL 1']);
            fputcsv($handle, ['Siti Aminah', '20241002', 'XI TKJ 2']);
            fclose($handle);
        }, 'template_anggota.csv', ['Content-Type' => 'text/csv']);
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
