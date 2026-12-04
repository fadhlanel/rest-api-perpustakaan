<?php

namespace App\Http\Resources;

use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PeminjamanResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $now = now();
        $tanggalPinjam = $this->tanggal_pinjam;
        $tanggalJatuhTempo = $this->tanggal_jatuh_tempo;

        $hariBerjalan = $tanggalPinjam ? $tanggalPinjam->diffInDays($now, false) : 0;
        $sisaHari = $tanggalJatuhTempo ? max(0, $now->diffInDays($tanggalJatuhTempo, false)) : 0;
        $durasiHariTotal = $this->durasi_pinjam ?? 7;
        $waktuJatuhTempo = $this->waktu_jatuh_tempo;
        $sisaJam = $this->sisa_jam;
        $isHampirTenggat = $this->is_hampir_tenggat;
        $sudahTerlambat = $tanggalJatuhTempo !== null
            && $this->status === Peminjaman::STATUS_DIPINJAM
            && ($this->status_reservasi === null || $this->status_reservasi === Peminjaman::STATUS_RESERVASI_DIPINJAM)
            && $now->startOfDay()->greaterThan($tanggalJatuhTempo);

        $pengembalian = $this->relationLoaded('pengembalian') ? $this->pengembalian : null;

        return [
            'id' => $this->id,
            'nama_peminjam' => $this->nama_peminjam,
            'nis' => $this->nis,
            'buku' => $this->whenLoaded('buku', fn () => new BukuResource($this->buku)),
            'tanggal_pinjam' => $this->tanggal_pinjam?->toDateString(),
            'tanggal_ambil' => $this->tanggal_ambil?->toDateString(),
            'tanggal_jatuh_tempo' => $this->tanggal_jatuh_tempo?->toDateString(),
            'tanggal_kembali_rencana' => $this->tanggal_kembali_rencana?->toDateString(),
            'jam_pinjam' => $this->created_at?->format('H:i'),
            'waktu_pinjam' => $this->created_at?->toIso8601String(),
            'waktu_jatuh_tempo' => $waktuJatuhTempo?->toIso8601String(),
            'durasi_pinjam' => (int) $durasiHariTotal,
            'durasi_reservasi' => $this->durasi_reservasi,
            'durasi_hari_total' => (int) $durasiHariTotal,
            'sisa_hari' => (int) $sisaHari,
            'sisa_jam' => (int) $sisaJam,
            'hampir_tenggat' => (bool) $isHampirTenggat,
            'jumlah_perpanjangan' => $this->jumlah_perpanjangan,
            'bisa_perpanjang' => $this->status === Peminjaman::STATUS_DIPINJAM
                && ($this->status_reservasi === null || $this->status_reservasi === Peminjaman::STATUS_RESERVASI_DIPINJAM)
                && $this->jumlah_perpanjangan < 1
                && (int) $durasiHariTotal < 7
                && ! $sudahTerlambat,
            'sudah_terlambat' => $sudahTerlambat,
            'status' => $this->status,
            'status_reservasi' => $this->status_reservasi ?? 'dipinjam',
            'status_label' => match ($this->status_reservasi) {
                Peminjaman::STATUS_RESERVASI_BOOKING => 'Dalam Pengajuan',
                Peminjaman::STATUS_RESERVASI_SIAP_DIAMBIL => 'Siap Diambil',
                Peminjaman::STATUS_RESERVASI_DIPINJAM, null => 'Sedang Dipinjam',
                Peminjaman::STATUS_RESERVASI_DIBATALKAN => 'Pengajuan Dibatalkan',
                Peminjaman::STATUS_RESERVASI_EXPIRED => 'Pengajuan Kedaluwarsa',
                default => ucfirst((string) ($this->status_reservasi ?? $this->status)),
            },
            'is_booking' => $this->status_reservasi === Peminjaman::STATUS_RESERVASI_BOOKING,
            'siap_diambil' => $this->status_reservasi === Peminjaman::STATUS_RESERVASI_SIAP_DIAMBIL,
            'bisa_batalkan_reservasi' => $this->bisa_batalkan_reservasi,
            'hari_berjalan' => (int) $hariBerjalan,
            'foto_bukti_url' => $pengembalian?->foto_bukti_url,
            'tipe_kembali' => $pengembalian?->tipe_kembali ?? ($pengembalian ? 'petugas' : null),
            'is_kembali_mandiri' => $this->is_kembali_mandiri,
            'bukti_pending_konfirmasi' => $this->bukti_pending_konfirmasi,
            'pengembalian' => $this->whenLoaded('pengembalian', fn () => new PengembalianResource($this->pengembalian)),
            'ulasan' => $this->whenLoaded('ulasan', fn () => new UlasanResource($this->ulasan)),
            'bisa_rating' => $this->status === Peminjaman::STATUS_DIKEMBALIKAN,
            'dibuat' => $this->created_at?->toDateTimeString(),
            'diubah' => $this->updated_at?->toDateTimeString(),
        ];
    }
}
