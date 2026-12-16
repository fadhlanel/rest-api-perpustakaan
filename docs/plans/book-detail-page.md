# Plan Dasar: Halaman Detail Buku Publik

## Tujuan

Mengubah halaman detail buku publik dari modal di halaman katalog menjadi halaman mandiri `GET /buku/{buku}` yang mengikuti struktur dan tampilan `code.html`: breadcrumb, sampul dan stok, informasi buku, sinopsis, metadata, panduan peminjaman, rating dan ulasan, koleksi terkait, serta header/footer yang sama dengan halaman katalog.

## Cakupan

1. **Routing dan controller**
   - `GET /buku/{buku}` tetap memakai route `public.book.show` dengan implicit model binding.
   - Request yang meminta JSON (`Accept: application/json`, termasuk test dan klien lama) tetap menerima payload `bukuPayload()`, sehingga kontrak lama tidak rusak.
   - Request browser menerima view halaman detail.
   - Pindahkan pembacaan `Pengaturan` ke helper controller agar halaman katalog dan detail memakai sumber yang sama.

2. **Data halaman detail**
   - Buku: judul, penulis, penerbit, kategori, ISBN, tahun terbit, stok, stok tersedia, sinopsis (fallback ke ringkasan/deskripsi), sampul, jumlah riwayat peminjaman.
   - Rating: rata-rata, total ulasan, distribusi bintang 1–5, dan maksimal 5 ulasan terbaru. Nama dan kelas pengulas diambil dari relasi `anggota`; NIS tidak ditampilkan.
   - Koleksi terkait: maksimal 4 buku lain, prioritaskan kategori yang sama lalu lengkapi dengan buku terbaru.
   - Metadata yang belum ada di database (`jumlah_halaman`, `bahasa`) tidak ditampilkan sebagai data palsu. Halaman hanya menampilkan field yang tersedia.

3. **Tampilan**
   - Tambahkan view `resources/views/public/buku-show.blade.php` dengan layout responsif mengikuti `code.html`.
   - Ekstrak header dan footer publik ke partial bersama agar halaman katalog dan detail konsisten.
   - Pertahankan token warna, spacing, radius, dan tipografi Manrope yang sudah dipakai situs saat ini; struktur, ukuran, dan komponen mengikuti referensi.
   - Bagian ulasan menampilkan empty state jika belum ada ulasan; koleksi terkait disembunyikan jika tidak ada buku lain.
   - Kartu buku di katalog dan hasil pencarian diarahkan ke halaman detail, bukan modal.

4. **Interaksi**
   - `Kembali ke Katalog`, breadcrumb, dan `Cari Buku Lain` menuju `/#katalog`.
   - `Pinjam via Aplikasi` menuju `/#unduh-apk`.
   - Tautan jumlah ulasan menggulir ke `#ulasan-pembaca`.
   - Kartu koleksi terkait menuju halaman detail masing-masing.

5. **Verifikasi**
   - Feature test untuk render HTML detail (informasi buku, rating, ulasan, koleksi terkait).
   - Test lama untuk respons JSON detail tetap lulus.
   - Jalankan `php artisan test --compact` pada test terkait dan `npm run build`.

## Di Luar Cakupan

- Field baru `jumlah_halaman`/`bahasa` beserta migrasi dan form admin.
- Form ulasan publik atau perubahan aturan rating API.
- Perubahan skema database dan dependensi.
