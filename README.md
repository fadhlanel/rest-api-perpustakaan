# OurLibrary — Sistem Perpustakaan Sekolah

OurLibrary adalah aplikasi perpustakaan sekolah berbasis **Laravel 12** yang menggabungkan tiga antarmuka dalam satu basis kode:

1. **Katalog publik** — pencarian dan detail koleksi buku, informasi ketersediaan, statistik, pengumuman, dan unduhan APK aplikasi Android.
2. **Panel admin** — pengelolaan katalog, master data, anggota, sirkulasi peminjaman/pengembalian, pengumuman, persetujuan profil, dan pengaturan sistem.
3. **REST API `v1`** — backend untuk aplikasi Android siswa, termasuk pendaftaran dengan OTP email, login berbasis token, reservasi/peminjaman, bukti pengembalian, dan rating buku.

## Akses Production

| Layanan | URL | Keterangan |
|---|---|---|
| Katalog publik | `https://ourlibrary.my.id` | Host utama (apex) |
| Panel admin | `https://admin.ourlibrary.my.id/admin/login` | Login session admin |
| Status API | `https://api.ourlibrary.my.id/` | Halaman status database dan 20 log request API terakhir |
| Base URL REST API | `https://api.ourlibrary.my.id/api/v1` | Untuk aplikasi Android/klien API |
| Redirect `www` | `https://www.ourlibrary.my.id` | Redirect `301` ke `https://ourlibrary.my.id` |
| Health check | `https://ourlibrary.my.id/health` | JSON status aplikasi dan database |

Routing di Laravel memakai kombinasi **host-based routing** dan route global:

- Root `/`: host `admin.ourlibrary.my.id` diarahkan ke login admin, host `api.ourlibrary.my.id` menampilkan halaman status API, dan host lain (apex) menampilkan katalog publik.
- Group `/admin/*` dibatasi ke host `admin.ourlibrary.my.id`.
- Route `/cari`, `/buku/{buku}`, `/health`, dan `/up` bersifat global (dapat diakses dari host mana pun yang diarahkan ke aplikasi).
- Route `/api/v1/*` melayani API dari host mana pun yang diarahkan ke aplikasi.

## Fitur Utama

### Katalog Publik

- Beranda menampilkan buku populer dan rilisan terbaru, filter kategori, pencarian, statistik perpustakaan (total judul, anggota aktif, peminjaman bulan ini), pengumuman aktif, jam layanan, FAQ, dan bagian unduh APK.
- Pencarian AJAX ke `GET /cari` berdasarkan judul, ISBN, penulis, penerbit, atau kategori; mendukung filter kategori, tab `all`/`popular`/`latest`, dan pagination.
- Klik kartu buku membuka halaman detail `GET /buku/{buku}` yang memuat sampul, stok, sinopsis, metadata, panduan peminjaman, rating dan ulasan pembaca, serta koleksi terkait. Request dengan `Accept: application/json` tetap menerima payload detail JSON.
- APK diambil dari pengaturan `apk_url`; jika kosong, sistem mencari berkas di `public/downloads/` dengan urutan: `pustaka-digital-release.apk`, `OurLibrary-release.apk`, `OurLibrary-v2.4.1-release.apk`.
- Aset frontend dibangun dengan Vite + Tailwind CSS v4 dan font lokal Manrope.

### Panel Admin

- **Autentikasi admin**: login session dengan email dan password, rate limit `5` percobaan per menit, wajib `users.role = admin`, logout, dan halaman profil admin (nama, email, foto, ganti password).
- **Dashboard**: ringkasan jumlah judul, eksemplar fisik, stok tersedia, peminjaman aktif, pendaftaran menunggu persetujuan, daftar buku dengan filter kategori/ketersediaan/pencarian, serta pintasan tambah/import/export buku.
- **Katalog buku**: CRUD buku, tag, filter kategori/penulis/penerbit/tag, pencarian, detail buku dengan riwayat peminjaman dan rating, unggah sampul (di-crop `300×450` rasio `2:3` JPEG kualitas 80 lewat Intervention Image), ekspor CSV, import CSV dengan template/preview/proses, dan halaman cetak label buku.
- **Master data**: CRUD `kategori`, `penulis`, `penerbit`, dan `tag`. Menghapus kategori/penulis/penerbit membuat FK pada buku menjadi `NULL` (`nullOnDelete`), lalu banner peringatan + halaman reassign (bulk atau per item) tersedia untuk memperbaiki data buku.
- **Anggota**: CRUD siswa/anggota, filter status/kelas/pencarian, detail anggota dengan peminjaman aktif/selesai, keterlambatan, dan rating, serta aksi approve/reject untuk status `pending_approval`, block/unblock, dan hapus anggota (token API otomatis tidak berlaku). Tersedia bulk add CSV (`Nama, NIS, Kelas`) dengan preview dan status `pre_registered`.
- **Sirkulasi**: daftar peminjaman dengan filter (`booking`, `siap_diambil`, `expired`, `dibatalkan`, `bukti_pending`, `kembali_mandiri`, `terlambat`, `dipinjam`, `dikembalikan`, `hampir_tenggat`), aksi siapkan buku, serahkan buku, kembalikan oleh petugas, konfirmasi bukti pengembalian mandiri, dan lihat foto bukti.
- **Pengumuman**: CRUD pengumuman (judul, isi, aktif, tanggal terbit).
- **Persetujuan profil**: daftar permintaan perubahan profil siswa, setujui (menerapkan `nis`, `nama`, `kelas`, `email`, `telepon`) atau tolak.
- **Pengaturan sistem**: nama perpustakaan, nama sekolah, durasi peminjaman, tarif denda per hari, batas buku, durasi perpanjangan, status layanan (`aktif`, `pemeliharaan`, `tutup`), nomor dan template WhatsApp.
- **Status API**: status koneksi database, jumlah buku, dan 20 log request API terakhir yang disimpan di cache file.

### REST API & Aplikasi Siswa

- Registrasi siswa dengan verifikasi OTP email (6 digit, berlaku 5 menit, maksimal 5 percobaan, jeda kirim ulang 60 detik, maksimal 5 kirim ulang per jam).
- Dua alur registrasi: satu langkah (`register` → `verify`) dan bertahap (`register/start` → `register/verify-staged` → `register/complete`).
- Login siswa memakai **NIS + password** dan menghasilkan Bearer token; token disimpan dalam bentuk hash SHA-256 di `anggota.api_token_hash`.
- Profil siswa, pengajuan perubahan profil (menunggu persetujuan admin), riwayat pengajuan, dan ganti password.
- Lupa/reset password via email dengan link token.
- Katalog buku, kategori, penulis, penerbit, pengumuman, konfigurasi sistem, dan statistik publik.
- Reservasi/peminjaman buku, pembatalan reservasi, perpanjangan, unggah/batalkan bukti pengembalian mandiri, daftar pengembalian, dan rating buku setelah pengembalian.
- Semua request API dicatat ke cache file (maksimal 20 entri) dan ditampilkan di halaman status API.

## Teknologi & Dependensi

| Komponen | Versi / Keterangan |
|---|---|
| Backend | PHP `^8.2` (production memakai PHP 8.3), Laravel `^12.20` |
| Database | MariaDB/MySQL (`pdo_mysql`); test memakai SQLite in-memory |
| Gambar sampul | `intervention/image` `^4.4` dengan driver GD |
| Frontend | Tailwind CSS `^4.0`, Vite `^8.0`, `laravel-vite-plugin` `^3.1`, Manrope |
| Auth admin | Session guard Laravel (`users`), middleware `auth` + `admin` |
| Auth siswa | Bearer token acak 60/80 karakter, hash SHA-256 di kolom `anggota.api_token_hash` (tanpa package Sanctum) |
| Email | SMTP (production: **SMTP Gmail**, `MAIL_MAILER=smtp`) — OTP registrasi dan reset password |
| Cache log API | Cache store `file` (`api_request_logs`) |
| Scheduler | Command `app:expire-book-reservations` setiap jam |
| Tambahan | `doctrine/dbal`, `laravel/tinker`; dev: Pint, PHPUnit, Faker, Collision |

## Struktur Proyek (Ringkas)

```text
app/
  Console/Commands/ExpireBookReservations.php
  Http/Controllers/
    PublicController.php
    Admin/           # Login, Dashboard, Buku, Master, Anggota, Peminjaman, Pengumuman, PermintaanEdit, Pengaturan, Profil, ApiStatus
    Api/             # Auth, Register, PasswordReset, Buku, Kategori, Penulis, Penerbit, Peminjaman, Pengembalian, Ulasan, Pengumuman, Config
  Http/Middleware/   # LogApiRequest, EnsureLibraryOperational, EnsureAdmin, Authenticate
  Models/            # Anggota, Buku, Peminjaman, Pengembalian, Ulasan, Denda, Pengaturan, dll.
  Services/          # EmailDomainService, OtpService
  Support/           # MasterDataIssues
config/              # Konfigurasi Laravel (app, mail, filesystems, cors, dll.)
database/
  migrations/        # Skema lengkap
  seeders/           # Kategori, Penulis, Penerbit, Buku, Peminjaman, AdminUserSeeder
resources/views/
  welcome.blade.php  # Katalog publik
  status.blade.php   # Halaman status API (host api)
  admin/             # Panel admin
  emails/            # Template OTP dan reset password
routes/
  web.php            # Katalog publik, admin (host admin), health
  api.php            # REST API /api/v1
  console.php        # Jadwal scheduler
```

## Menjalankan di Lokal

### Kebutuhan

- PHP 8.2+ dengan ekstensi `pdo_mysql` (atau `pdo_sqlite` untuk test), `mbstring`, `openssl`, `gd`, `intl`, `bcmath`, dan `iconv` (untuk test).
- Composer, Node.js + npm, MySQL/MariaDB.
- Server web lokal atau `php artisan serve`.

### 1. Clone & Install Dependensi

```bash
git clone https://github.com/fadhlanel/rest-api-perpustakaan.git
cd rest-api-perpustakaan
composer install
```

### 2. Konfigurasi `.env`

```bash
cp .env.example .env
php artisan key:generate
```

Sesuaikan untuk lokal, misalnya:

```env
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
FRONTEND_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_perpustakaan
DB_USERNAME=root
DB_PASSWORD=

# Untuk pengembangan tanpa mengirim email sungguhan:
MAIL_MAILER=log
```

Untuk menguji alur OTP secara nyata, gunakan SMTP (lihat bagian [Email & OTP](#email--otp-otp-smtp-gmail)).

### 3. Host Lokal untuk Routing Admin

Route panel admin berada di domain `admin.ourlibrary.my.id`. Tambahkan ke `/etc/hosts`:

```text
127.0.0.1 ourlibrary.my.id www.ourlibrary.my.id admin.ourlibrary.my.id api.ourlibrary.my.id
```

Jalankan server lalu akses:

- Publik: `http://ourlibrary.my.id:8000`
- Admin: `http://admin.ourlibrary.my.id:8000/admin/login`
- API: `http://ourlibrary.my.id:8000/api/v1`
- Status API: `http://api.ourlibrary.my.id:8000`

### 4. Database, Seed, dan Admin

```bash
php artisan migrate --seed
```

`DatabaseSeeder` mengisi kategori, penulis, penerbit, 15 buku contoh, dan transaksi peminjaman contoh. Seeder admin **tidak** dipanggil otomatis; isi variabel berikut di `.env` lalu jalankan seeder terpisah:

```env
ADMIN_NAME="Administrator"
ADMIN_EMAIL=admin@example.com
ADMIN_PASSWORD=password-admin-kuat
```

```bash
php artisan db:seed --class=AdminUserSeeder --force
```

`AdminUserSeeder` akan gagal dengan `RuntimeException` jika `ADMIN_EMAIL` atau `ADMIN_PASSWORD` kosong.

### 5. Storage, Aset, dan Jalankan

```bash
php artisan storage:link
npm install
npm run build        # atau: npm run dev
php artisan serve
```

### 6. Scheduler Lokal

Command `app:expire-book-reservations` mengubah reservasi `booking`/`siap_diambil` yang sudah melewati `tanggal_ambil` menjadi `expired` dan mengembalikan `stok_tersedia`.

```bash
php artisan schedule:work
# atau jalankan manual:
php artisan app:expire-book-reservations
```

## Environment Variables Penting

| Variabel | Keterangan |
|---|---|
| `APP_NAME`, `APP_ENV`, `APP_KEY`, `APP_DEBUG`, `APP_URL` | Identitas dan konfigurasi dasar Laravel; production `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://ourlibrary.my.id` |
| `FRONTEND_URL` | Basis URL yang dipakai untuk link reset password (`{FRONTEND_URL}/reset-password?token=...&email=...`) |
| `APP_LOCALE=id`, `APP_FALLBACK_LOCALE=id`, `APP_FAKER_LOCALE=id_ID` | Lokalisasi |
| `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Koneksi database (`.env.example` memakai `mariadb`) |
| `SESSION_DRIVER`, `SESSION_SECURE_COOKIE`, `SESSION_HTTP_ONLY`, `SESSION_SAME_SITE` | Session admin; production memakai cookie aman |
| `CACHE_STORE`, `QUEUE_CONNECTION`, `FILESYSTEM_DISK` | Cache umum, antrean (`sync`), dan disk file |
| `CORS_ALLOWED_ORIGINS` | Daftar origin dipisahkan koma untuk CORS `/api/*`; kosong = tidak ada origin lintas-domain yang diizinkan |
| `ADMIN_NAME`, `ADMIN_EMAIL`, `ADMIN_PASSWORD` | Dipakai `AdminUserSeeder` |
| `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | Pengiriman email OTP dan reset password |
| `MAIL_SCHEME` | Opsional; untuk SMTP port 587 gunakan `null` agar Laravel memilih `smtp` + STARTTLS otomatis (nilai yang didukung: `smtp`/`smtps`) |
| `VITE_APP_NAME` | Nama aplikasi untuk build Vite |

> `LOAN_DURATION_DAYS` dan `LOAN_EXTENSION_DAYS` masih ada di `.env.example`, tetapi aturan peminjaman aktif dibaca dari tabel `pengaturan` (`durasi_peminjaman`, `durasi_perpanjangan`).

## Email & OTP (SMTP Gmail)

Pengiriman OTP registrasi dan link reset password memakai mailer SMTP Laravel. Di production, email dikonfigurasi melalui **SMTP Gmail**, bukan Resend; package `resend/resend-php` sudah dihapus dari dependensi.

Contoh konfigurasi production:

```env
MAIL_MAILER=smtp
MAIL_SCHEME=null
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=akun-perpustakaan@gmail.com
MAIL_PASSWORD=app-password-gmail-16-karakter
MAIL_FROM_ADDRESS=akun-perpustakaan@gmail.com
MAIL_FROM_NAME="OurLibrary"
```

Catatan:

- Gunakan **App Password** Gmail (aktifkan verifikasi 2 langkah pada akun Google terlebih dahulu), bukan password akun utama.
- Port `587` memakai STARTTLS; port `465` memakai `smtps`.
- Setelah mengubah `.env` di server, jalankan `php artisan config:clear` lalu `php artisan config:cache`.
- Jika pengiriman OTP gagal, endpoint registrasi mengembalikan HTTP `503` dengan pesan agar memeriksa konfigurasi email server.

Aturan OTP (`App\Services\OtpService`):

| Aturan | Nilai |
|---|---|
| Panjang kode | 6 digit angka |
| Masa berlaku | 5 menit |
| Maksimal percobaan | 5 kali per verifikasi |
| Jeda kirim ulang | 60 detik |
| Batas kirim ulang | 5 kali per jam per email + purpose |
| Penyimpanan | OTP di-hash di `email_verifications.otp`; verifikasi sebelumnya yang belum terpakai dihapus saat kode baru dibuat |
| Purpose | `registration`, `reset_password`, `change_email` |

Domain email pada registrasi divalidasi `App\Services\EmailDomainService`:

- Diizinkan: provider umum (`gmail.com`, `googlemail.com`, `yahoo.com`, `yahoo.co.id`, `outlook.com`, `hotmail.com`, `live.com`, `icloud.com`, `me.com`, `mail.com`, `protonmail.com`, `proton.me`, `aol.com`, `yandex.com`, `yandex.ru`, `zoho.com`, `tutanota.com`, `gmx.com`, `gmx.de`, `email.com`), domain ISP Indonesia (`telkom.net`, `plasa.com`, `cbn.net.id`, `centrin.net.id`), serta akhiran domain sekolah/kampus `.ac.id`, `.sch.id`, `.edu`.
- Diblokir: daftar domain email sementara (mis. `tempmail.com`, `mailinator.com`, `10minutemail.com`, `yopmail.com`, `temp-mail.org`, dan domain sejenis di `EmailDomainService::$blockedDomains`).

## Autentikasi & Akun

### Admin (Web)

- Login di `https://admin.ourlibrary.my.id/admin/login` menggunakan tabel `users` (email + password) dan session cookie.
- Hanya user dengan `role = admin` yang bisa masuk; percobaan login dibatasi `throttle:5,1`.
- Route admin dilindungi middleware `auth` dan `admin`.

### Siswa (API)

- Login: `POST /api/v1/login` dengan `nis` (atau `temp_nis`) dan `password` (8–25 karakter).
- Respons login: `data.token`, `data.siswa`, dan `data.status`.
- Token dikirim di header `Authorization: Bearer <token>`. Server mencocokkan `sha256(token)` dengan `anggota.api_token_hash`.
- Satu anggota hanya memiliki satu token aktif; login ulang mengganti token lama.
- Akun `blocked` ditolak dengan `403`; akun `pending` (email belum diverifikasi) ditolak dengan `403`; akun `pending_approval` dapat login tetapi belum boleh meminjam (`POST /peminjaman` mengembalikan `403`).

Status akun `anggota.status`:

| Status | Arti |
|---|---|
| `pending` | Belum verifikasi email / akun pra-registrasi hasil bulk add yang belum diklaim |
| `pending_approval` | Email sudah terverifikasi, NIS baru menunggu persetujuan admin; NIS disimpan sementara di `temp_nis` |
| `active` | Aktif dan boleh meminjam (termasuk hasil klaim NIS `pre_registered`) |
| `blocked` | Diblokir; tidak bisa login dan token dihapus |

### Alur Registrasi Siswa

**A. Satu langkah**

1. `GET /api/v1/register/check-nis?nis=...` — cek data anggota; `is_registered`/`is_verified` bernilai `true` hanya jika email sudah terverifikasi.
2. `POST /api/v1/register` — body: `nama`, `nis`, `email`, `password`, `password_confirmation`. Membuat/mengklaim baris `anggota` berstatus `pending`, mengirim OTP, mengembalikan `registration_token` (terenkripsi) dan `email_masked`.
3. `POST /api/v1/register/verify` — body: `otp`, serta `registration_token` **atau** `email`. Jika NIS sudah `pre_registered` atau sudah dipakai anggota lain (kondisi klaim), akun langsung `active`; jika NIS baru, status menjadi `pending_approval` dan NIS dipindah ke `temp_nis`. Respons berisi `token`, `siswa`, dan `status`.
4. `POST /api/v1/register/resend` — kirim ulang OTP dengan batas cooldown/kuota.

**B. Bertahap**

1. `POST /api/v1/register/start` — body: `nama`, `nis`, `email` (validasi domain email); membuat baris `pending` dan mengirim OTP.
2. `POST /api/v1/register/verify-staged` — body: `email`, `otp`; menandai `email_verified_at`.
3. `POST /api/v1/register/complete` — body: `email`, `password`, `password_confirmation`; menyimpan password, menentukan status (`active` untuk `pre_registered`/NIS yang sudah ada, selain itu `pending_approval`), dan mengembalikan token.

Catatan:

- Email yang belum terverifikasi masih bisa didaftarkan ulang oleh pemiliknya dengan memperbarui password dan mengirim OTP baru, tetap mengikuti batas kirim ulang.
- Email yang sudah terverifikasi tidak bisa didaftarkan ulang.
- Bulk add dari admin membuat akun `pending` dengan `pre_registered = true`; saat siswa mengklaim NIS dan memverifikasi email, akun langsung aktif.

### Reset Password

1. `POST /api/v1/forgot-password` — body: `nis`; mencari berdasarkan `nis` atau `temp_nis`. Akun harus memiliki email terverifikasi. Sistem membuat token dan mengirim email berisi link `{FRONTEND_URL}/reset-password?token=...&email=...`.
2. `POST /api/v1/reset-password` — body: `token`, `email`, `password`, `password_confirmation`; memvalidasi token yang belum kedaluwarsa/belum terpakai, memperbarui password, dan menghapus `api_token_hash` sehingga semua sesi lama tidak berlaku.

### Perubahan Profil

- `PUT /api/v1/profile` tidak langsung mengubah data; perubahan yang berbeda dari data saat ini disimpan ke `profile_edit_requests` dengan status `pending`.
- Admin menyetujui/menolak lewat `/admin/permintaan-profil`. Saat disetujui, hanya field `nis`, `nama`, `kelas`, `email`, `telepon` yang diterapkan.
- `PUT /api/v1/profile/password` mengganti password langsung dan memerlukan `current_password`, `password` (konfirmasi `password_confirmation`).

## Aturan Bisnis Perpustakaan

### Pengaturan Sistem (`pengaturan`)

| Kunci | Default | Keterangan |
|---|---|---|
| `nama_perpustakaan` | `OurLibrary` | Nama perpustakaan |
| `nama_sekolah` | `SMK Negeri 6 Jember` | Nama sekolah/unit |
| `durasi_peminjaman` | `7` | Maksimal durasi pinjam (hari), rentang admin 1–7 |
| `batas_buku` | `3` | Maksimal buku aktif per siswa |
| `durasi_perpanjangan` | `1` | Lama perpanjangan (hari); validasi admin 1–1 |
| `tarif_denda_per_hari` | `2000` | Tarif denda keterlambatan per hari |
| `status_layanan` | `aktif` | `aktif`, `pemeliharaan`, atau `tutup` |
| `whatsapp_nomor` | `081234567890` | Nomor WhatsApp admin yang dikembalikan `/config` |
| `whatsapp_template` | Template sapaan | Placeholder `{nama}`, `{nis}`, `{kelas}` |

`GET /api/v1/config` mengembalikan seluruh nilai di atas (angka dikonversi ke integer). Kunci `apk_url` dan `apk_version` juga dibaca untuk bagian unduhan APK jika disimpan di tabel `pengaturan`.

Selain `status_layanan = aktif`, endpoint transaksi yang memakai middleware `operational` (`POST /peminjaman`, `perpanjang`, `upload-bukti`, `batalkan-bukti`, `batalkan-reservasi`) mengembalikan HTTP `503`.

### Siklus Reservasi & Peminjaman

Status reservasi (`peminjaman.status_reservasi`):

```text
booking → siap_diambil → dipinjam → (dikembalikan)
   │            │
   ├─ dibatalkan (siswa, sebelum diserahkan)
   └─ expired    (melewati tanggal_ambil)
```

- `status` transaksi hanya `dipinjam` atau `dikembalikan`; saat reservasi masih `booking`/`siap_diambil`, `status` tetap `dipinjam` dan `status_reservasi` yang membedakan.
- Label status: `booking` = Dalam Pengajuan, `siap_diambil` = Siap Diambil, `dipinjam` = Sedang Dipinjam, `dibatalkan` = Pengajuan Dibatalkan, `expired` = Pengajuan Kedaluwarsa.

Aturan utama:

| Aspek | Aturan |
|---|---|
| Field `POST /peminjaman` | Wajib `nama_peminjam`, `nis`, `buku_id`; opsional `tanggal_ambil` (hari ini s.d. +5 hari), `durasi_hari` (1–7, default pengaturan), `mode` (`booking`/`pinjam`, default `booking`). Setelah validasi, `anggota_id`, `nis`, dan `nama_peminjam` diisi dari anggota yang login. |
| Mode `booking` | Stok tersedia dikurangi dan dikunci; `tanggal_pinjam` = `tanggal_ambil`; jatuh tempo = `tanggal_ambil + durasi`; `status_reservasi = booking`. |
| Mode `pinjam` | Peminjaman langsung aktif; `tanggal_pinjam` = hari ini; `tanggal_ambil` sesuai input/kosong; `status_reservasi = dipinjam`. |
| Kuota | Jumlah peminjaman `status = dipinjam` dengan reservasi `booking`/`siap_diambil`/`dipinjam` dibatasi `batas_buku` (default 3). |
| Ambil buku | Admin menekan **Siapkan Buku** (`booking` → `siap_diambil`), lalu **Serahkan Buku** (`siap_diambil` → `dipinjam`). Saat diserahkan, `tanggal_pinjam` = hari ini dan jatuh tempo = hari ini + `durasi_pinjam`. Aksi ditolak bila `tanggal_ambil` sudah lewat. |
| Batalkan reservasi | Siswa pemilik dapat membatalkan saat `status = dipinjam` dan reservasi `booking`/`siap_diambil`; status menjadi `dibatalkan` dan stok dikembalikan satu kali. |
| Kedaluwarsa | Reservasi `booking`/`siap_diambil` dengan `tanggal_ambil < hari ini` diubah menjadi `expired` dan stok dikembalikan. Dijalankan otomatis tiap jam oleh `app:expire-book-reservations` dan juga saat membuat booking baru untuk buku yang sama. |
| Perpanjangan | Hanya untuk pemilik, saat `status = dipinjam` dan `status_reservasi = dipinjam`. `durasi_hari` harus sama dengan `durasi_perpanjangan` (default 1 hari). Maksimal 1 kali, tidak boleh lewat jatuh tempo, dan total durasi tidak boleh melebihi `durasi_peminjaman` (maks 7 hari). |
| Stok | `stok` = total eksemplar; `stok_tersedia` berkurang saat booking/pinjam dan bertambah saat pembatalan, kedaluwarsa, atau pengembalian. Mengubah `stok` buku tidak boleh lebih kecil dari jumlah eksemplar yang sedang dipinjam. |

### Pengembalian, Bukti, dan Denda

- **Pengembalian oleh petugas** (`POST /admin/peminjaman/{id}/return`): mengubah `status` menjadi `dikembalikan`, membuat `pengembalian` dengan `tipe_kembali = petugas`, mengembalikan stok, dan jika melewati jatuh tempo membuat record `denda` (`jumlah_hari_terlambat`, `nominal = hari × tarif_denda_per_hari`, `status_pembayaran = belum_lunas`).
- **Bukti pengembalian mandiri siswa** (`POST /api/v1/peminjaman/{id}/upload-bukti`): hanya pemilik, buku sudah diserahkan (bukan `booking`/`siap_diambil`), dan belum `dikembalikan`. Menerima multipart `foto_bukti` (JPEG/PNG/JPG, maks 5 MB) atau JSON base64 `data:image/...;base64,...` (maks 5 MB, validasi magic bytes). File disimpan di `storage/app/public/bukti-kembali/`. Status peminjaman **tidak berubah**; `pengembalian` dibuat/diperbarui dengan `tipe_kembali = mandiri`, `dikonfirmasi = false`. Endpoint ini dibatasi `throttle:5,1`.
- **Batalkan bukti** (`POST /api/v1/peminjaman/{id}/batalkan-bukti`): menghapus file bukti dan mengosongkan `foto_bukti` selama belum dikonfirmasi admin.
- **Konfirmasi admin** (`POST /admin/peminjaman/{id}/konfirmasi-kembali`): menandai `pengembalian.dikonfirmasi = true`, `tanggal_konfirmasi = now()`, mengubah status menjadi `dikembalikan`, dan menambah stok tersedia. Tidak membuat denda.
- **Daftar bukti pending**: `GET /api/v1/peminjaman/bukti-pending` terdaftar dengan middleware `auth:sanctum` (package Sanctum tidak terpasang di proyek); admin memakai halaman `/admin/peminjaman` untuk melihat dan mengonfirmasi bukti.
- **Catat pengembalian via API** (`POST /api/v1/pengembalian`): body `peminjaman_id`, opsional `foto_bukti` (file/base64/path), `tipe_kembali`, `catatan`; langsung menandai transaksi `dikembalikan` dan menambah stok.
- **Denda**: tabel `dendas` menyimpan `jumlah_hari_terlambat`, `nominal` (desimal 12,2), `status_pembayaran`, dan `tanggal_bayar`. Saat ini belum ada endpoint/API pembayaran denda; `GET /api/v1/profile` mengembalikan `denda` berupa jumlah record denda anggota (bukan nominal), sedangkan detail anggota admin menampilkan daftar pinjaman terlambat di tab Denda & Telat.

### Rating & Ulasan

- Rating hanya untuk peminjam yang sama dengan peminjaman (`nis` anggota) dan setelah `status = dikembalikan`.
- `POST /api/v1/peminjaman/{peminjaman}/rating` — body `rating` (1–5) dan `komentar` (opsional, maks 1000 karakter). Satu peminjaman punya satu ulasan; kirim ulang akan memperbarui ulasan (`updateOrCreate`).
- `GET /api/v1/peminjaman/{peminjaman}/rating` — detail ulasan peminjaman.
- `GET /api/v1/buku/{buku}/ulasan` — daftar ulasan buku.
- `GET /api/v1/buku/{buku}/rating-stats` — `total_rating`, `rating_rata_rata`, dan 5 ulasan terbaru.
- `BukuResource` juga menyertakan `rating` (rata-rata) dan `ulasan_count` saat relasi `ulasan` dimuat.

### Upload, Import/Export, dan Reassign Master

- **Sampul buku**: file gambar maks 2 MB, diproses dengan Intervention Image `cover(300, 450)` dan disimpan sebagai JPEG kualitas 80 di `storage/app/public/sampul/`. Disajikan lewat `GET /api/v1/buku/{id}/sampul` atau `GET /admin/buku/{id}/sampul` (langsung membaca disk publik, tidak bergantung symlink).
- **Import buku (admin)**: template CSV kolom `Judul, ISBN, Kategori, Penulis, Penerbit, Stok`. Preview menampilkan baris dari CSV (maks 10 MB); baris terpilih diproses, membuat kategori/penulis/penerbit baru bila belum ada (`firstOrCreate`), dengan `tahun_terbit` default `2020`.
- **Export buku (admin)**: CSV UTF-8 BOM (`Judul, ISBN, Kategori, Penulis, Penerbit, Stok, Stok Tersedia`) dan halaman cetak label buku (`/admin/buku/export-pdf`, HTML siap print dengan filter kategori).
- **Bulk add anggota (admin)**: template CSV `Nama, NIS, Kelas`; NIS hanya huruf/angka maks 20, duplikat dicek di file dan database; baris valid disimpan sebagai `anggota` status `pending`, `pre_registered = true`.
- **Hapus master data**: `kategori`/`penulis`/`penerbit` memakai FK `nullOnDelete` di `buku`; jika ada buku dengan FK `NULL`, banner peringatan muncul di halaman admin (auto-hide 15 detik, status dismiss disimpan di `sessionStorage` per admin) dan dapat diperbaiki lewat `/admin/master/{type}/reassign` (bulk/per item). `tag` memakai tabel pivot `buku_tag` dengan `cascadeOnDelete`.
- **WhatsApp**: nilainya disimpan di `pengaturan` (`whatsapp_nomor`, `whatsapp_template`) dan tersedia via `GET /api/v1/config`.

## Daftar Endpoint

### Halaman Publik & Health (Web)

| Method | Path | Host | Fungsi |
|---|---|---|---|
| GET | `/` | semua (per host) | Apex: katalog publik (featured/popular/latest, statistik, pengumuman, APK); admin: redirect ke login; api: halaman status |
| GET | `/cari` | semua | Pencarian katalog (JSON) |
| GET | `/buku/{buku}` | semua | Halaman detail buku (HTML); payload JSON bila diminta dengan `Accept: application/json` |
| GET | `/health` | semua | JSON `{"status":"ok","database":"ok"}` (`503` bila DB gagal) |
| GET | `/up` | semua | Health check bawaan Laravel |

Query `GET /cari`: `q` (judul/ISBN/penulis/penerbit/kategori), `kategori` (ID), `tab=all|popular|latest`, `per_page` (1–50, default 12), `page`. Respons: `data[]`, `total`, `current_page`, `last_page`.

### Panel Admin (Web)

Prefix `/admin`, hanya pada host `admin.ourlibrary.my.id`.

| Area | Method & Path | Fungsi |
|---|---|---|
| Auth | `GET /admin/login`, `POST /admin/login` (throttle `5,1`), `POST /admin/logout` | Login/logout admin |
| Dashboard | `GET /admin/dashboard` | Statistik dan daftar buku |
| Status API | `GET /admin/status-api` | Status DB, jumlah buku, log request API |
| Buku | `GET/POST /admin/buku`, `GET/PUT/DELETE /admin/buku/{buku}`, `GET /admin/buku/create`, `GET /admin/buku/{buku}/edit`, `GET /admin/buku/{buku}/sampul` | CRUD katalog dan sampul |
| Buku (tambahan) | `GET /admin/buku/export`, `GET /admin/buku/export-pdf`, `GET /admin/buku/template`, `GET /admin/buku/import`, `POST /admin/buku/import/preview`, `POST /admin/buku/import/process` | Export/import/template/cetak label |
| Master data | `GET/POST /admin/master/{type}`, `GET /admin/master/{type}/create`, `PUT /admin/master/{type}/{id}`, `DELETE /admin/master/{type}/{id}`, `GET /admin/master/{type}/reassign`, `POST /admin/master/{type}/reassign/bulk`, `POST /admin/master/{type}/reassign/item` | `type`: `kategori`, `penulis`, `penerbit`, `tag` (create/reassign untuk kategori/penulis/penerbit) |
| Anggota | `GET/POST /admin/anggota`, `GET/PUT/DELETE /admin/anggota/{anggota}`, `GET /admin/anggota/create`, `GET /admin/anggota/{anggota}/edit` | CRUD dan detail anggota |
| Anggota (aksi) | `POST /admin/anggota/{anggota}/approve`, `/reject`, `/block`, `/unblock`; `GET /admin/anggota/bulk`, `POST /admin/anggota/bulk/preview`, `POST /admin/anggota/bulk/store`, `GET /admin/anggota/bulk/template` | Persetujuan, blokir, bulk add |
| Sirkulasi | `GET /admin/peminjaman`, `POST /admin/peminjaman/{peminjaman}/siapkan-buku`, `/serahkan-buku`, `/return`, `/konfirmasi-kembali`, `GET /admin/pengembalian/{pengembalian}/bukti` | Pengelolaan peminjaman dan bukti |
| Pengumuman | `GET/POST /admin/pengumuman`, `PUT/PATCH/DELETE /admin/pengumuman/{pengumuman}` | CRUD pengumuman |
| Persetujuan profil | `GET /admin/permintaan-profil`, `POST /admin/permintaan-profil/{permintaan}/setujui`, `POST /admin/permintaan-profil/{permintaan}/tolak` | Review perubahan profil |
| Pengaturan | `GET /admin/pengaturan`, `PUT /admin/pengaturan` | Ubah pengaturan sistem |
| Profil admin | `GET /admin/profil`, `PUT /admin/profil`, `GET /admin/profil/foto` | Profil, foto, password admin |

### REST API `/api/v1`

Envelope sukses:

```json
{
  "success": true,
  "message": "Daftar buku perpustakaan.",
  "data": [],
  "meta": {
    "current_page": 1,
    "per_page": 10,
    "total": 0,
    "last_page": 1,
    "from": null,
    "to": null,
    "next_page_url": null,
    "prev_page_url": null
  }
}
```

Envelope gagal:

```json
{
  "success": false,
  "message": "Data tidak ditemukan."
}
```

Validasi Laravel mengembalikan HTTP `422` dengan `message` dan `errors`. Error `404` pada path `/api/*` juga dibungkus format `{ "success": false, "message": "Data tidak ditemukan." }`.

#### Registrasi & Autentikasi

| Method | Endpoint | Auth | Keterangan |
|---|---|---|---|
| GET | `/register/check-nis?nis=` | Publik | Cek NIS; `404` bila belum ada, `422` bila diblokir |
| POST | `/register` | Publik | Registrasi satu langkah + kirim OTP |
| POST | `/register/verify` | Publik | Verifikasi OTP (`otp` + `registration_token`/`email`) |
| POST | `/register/resend` | Publik | Kirim ulang OTP |
| POST | `/register/start` | Publik | Tahap 1 registrasi bertahap |
| POST | `/register/verify-staged` | Publik | Tahap 2 verifikasi OTP |
| POST | `/register/complete` | Publik | Tahap 3 set password dan ambil token |
| POST | `/forgot-password` | Publik | Minta link reset password |
| POST | `/reset-password` | Publik | Reset password dengan token |
| POST | `/login` | Publik | Login NIS + password (8–25 karakter) |
| GET | `/profile` | Bearer | Profil siswa dan statistik (`buku_dibaca`, `buku_aktif`, `denda` = jumlah record denda) |
| PUT | `/profile` | Bearer | Ajukan perubahan profil (pending admin) |
| GET | `/profile/edits` | Bearer | Riwayat 20 permintaan perubahan terakhir |
| PUT | `/profile/password` | Bearer | Ganti password (`current_password`, `password`, `password_confirmation`) |

#### Katalog & Master Data

| Method | Endpoint | Auth | Keterangan |
|---|---|---|---|
| GET | `/config` | Publik | Konfigurasi sistem dari `pengaturan` |
| GET | `/public/stats` | Publik | `total_books`, `total_members`, `loans_today`, `total_categories` |
| GET | `/buku` | Publik | Daftar buku; query `search`, `kategori_id`, `penulis_id`, `penerbit_id`, `tag_id`, `urutkan`, `arah`, `per_page` (1–100), `page` |
| GET | `/buku/{buku}` | Publik | Detail buku |
| POST/PUT/DELETE | `/buku`, `/buku/{buku}` | Publik* | CRUD buku; `sampul` berupa path string, `tags[]` ID tag |
| GET | `/buku/{buku}/sampul` | Publik | Sajikan file sampul (`image/*`) atau `404` JSON |
| GET | `/kategori`, `/kategori/{kategori}` | Publik | Daftar/detail kategori |
| POST/PUT/DELETE | `/kategori`, `/kategori/{kategori}` | Publik* | CRUD kategori; hapus ditolak `400` bila masih dipakai buku |
| GET | `/penulis`, `/penulis/{penulis}` | Publik | Daftar/detail penulis |
| POST/PUT/DELETE | `/penulis`, `/penulis/{penulis}` | Publik* | CRUD penulis; hapus ditolak `400` bila masih dipakai buku |
| GET | `/penerbit`, `/penerbit/{penerbit}` | Publik | Daftar/detail penerbit |
| POST/PUT/DELETE | `/penerbit`, `/penerbit/{penerbit}` | Publik* | CRUD penerbit; hapus ditolak `400` bila masih dipakai buku |
| GET | `/pengumuman`, `/pengumuman/{pengumuman}` | Publik | Hanya pengumuman `aktif = true` |

\* Route CRUD buku/kategori/penulis/penerbit di `routes/api.php` belum dibungkus middleware autentikasi; pengelolaan katalog seharusnya dilakukan melalui panel admin.

#### Peminjaman, Pengembalian, dan Rating

| Method | Endpoint | Auth | Keterangan |
|---|---|---|---|
| GET | `/peminjaman` | Publik / Bearer | Tanpa token menampilkan semua; dengan Bearer valid hanya milik anggota tsb. Query `search`, `status`, `buku_id`, `per_page` |
| GET | `/peminjaman/{peminjaman}` | Publik | Detail peminjaman + buku + pengembalian + denda + ulasan |
| POST | `/peminjaman` | Bearer | Buat booking/pinjam; middleware `operational`; wajib akun `active` |
| POST | `/peminjaman/{peminjaman}/perpanjang` | Bearer + pemilik | Perpanjang 1× (+`durasi_perpanjangan` hari); `operational` |
| POST | `/peminjaman/{peminjaman}/batalkan-reservasi` | Bearer + pemilik | Batalkan reservasi `booking`/`siap_diambil`; `operational` |
| POST | `/peminjaman/{peminjaman}/upload-bukti` | Bearer + pemilik | Unggah bukti pengembalian mandiri; `operational`, throttle `5,1` |
| POST | `/peminjaman/{peminjaman}/batalkan-bukti` | Bearer + pemilik | Batalkan bukti sebelum dikonfirmasi; `operational` |
| GET | `/peminjaman/bukti-pending` | `auth:sanctum` | Daftar bukti menunggu konfirmasi (lihat catatan Sanctum di bawah) |
| GET | `/peminjaman/{peminjaman}/rating` | Publik | Ulasan peminjaman |
| POST | `/peminjaman/{peminjaman}/rating` | Bearer + peminjam | Simpan/ubah rating (setelah `dikembalikan`) |
| GET | `/buku/{buku}/ulasan` | Publik | Daftar ulasan buku |
| GET | `/buku/{buku}/rating-stats` | Publik | Statistik rating buku |
| GET | `/pengembalian` | Publik | Daftar pengembalian; query `search`, `per_page`, `page` |
| POST | `/pengembalian` | Publik* | Catat pengembalian (`peminjaman_id`, opsional `foto_bukti`, `tipe_kembali`, `catatan`) |
| GET | `/pengembalian/{pengembalian}/bukti` | Publik | Sajikan foto bukti pengembalian |

Catatan:

- Route CRUD katalog dan `POST /pengembalian` belum memiliki middleware auth di `routes/api.php`; batasi akses jaringan/aplikasi klien atau tambahkan middleware sebelum membuka API untuk publik luas.
- `GET /api/v1/peminjaman/bukti-pending` memakai middleware `auth:sanctum`, sedangkan package `laravel/sanctum` tidak ada di `composer.json`. Untuk saat ini konfirmasi bukti dilakukan lewat panel admin.
- Request API dicatat oleh middleware `LogApiRequest` ke cache file (20 entri terakhir) dan bisa dilihat di halaman status API atau `/admin/status-api`.

## Skema Database

Tabel utama dari `database/migrations`:

| Tabel | Kolom / Relasi Penting |
|---|---|
| `users` | `name`, `email` (unik), `password`, `role` (default `user`; admin butuh `admin`), `foto`, timestamps |
| `kategori` | `nama` (unik, maks 100) |
| `penulis` | `nama`, `biografi` |
| `penerbit` | `nama`, `alamat` |
| `buku` | `judul`, `deskripsi`, `sinopsis`, `ringkasan`, `tahun_terbit`, `isbn`, `sampul`, `stok`, `stok_tersedia`, `kategori_id`/`penulis_id`/`penerbit_id` nullable FK `nullOnDelete` |
| `tags` | `nama` (unik) |
| `buku_tag` | Pivot `buku_id` + `tag_id` (unik, `cascadeOnDelete`) |
| `anggota` | `nis` nullable unik, `temp_nis`, `nama`, `kelas`, `email`, `telepon`, `password`, `email_verified_at`, `status` enum `pending|active|pending_approval|blocked`, `pre_registered` boolean, `registered_at`, `api_token_hash` (index) |
| `email_verifications` | `anggota_id` (nullable), `email`, `purpose` enum `registration|reset_password|change_email`, `token` (nullable), `otp` (hash), `expires_at`, `attempts`, `verified_at` |
| `peminjaman` | `anggota_id` nullable FK `nullOnDelete`, `nama_peminjam`, `nis`, `buku_id`, `tanggal_pinjam`, `tanggal_ambil`, `tanggal_jatuh_tempo`, `durasi_pinjam`, `jumlah_perpanjangan`, `status` enum `dipinjam|dikembalikan`, `status_reservasi` enum `booking|siap_diambil|dipinjam|dibatalkan|expired`, `durasi_reservasi`, `tanggal_kembali_rencana` |
| `pengembalian` | `peminjaman_id`, `tanggal_kembali`, `foto_bukti`, `tipe_kembali` (default `petugas`), `catatan`, `dikonfirmasi` boolean, `tanggal_konfirmasi` |
| `ulasan` | `peminjaman_id` (unik), `buku_id`, `anggota_id` nullable, `nis`, `rating` (1–5), `komentar` |
| `dendas` | `peminjaman_id`, `anggota_id` nullable, `jumlah_hari_terlambat`, `nominal` decimal(12,2), `status_pembayaran` (default `belum_lunas`), `tanggal_bayar` |
| `pengumuman` | `judul`, `isi`, `aktif` boolean (default true), `diterbitkan_pada` |
| `pengaturan` | `kunci` (unik), `nilai` (nullable) — key-value |
| `profile_edit_requests` | `anggota_id`, `perubahan` JSON, `status` (`pending|disetujui|ditolak`), `reviewed_by` nullable FK users, `reviewed_at` |
| Tabel bawaan Laravel | `sessions`, `password_reset_tokens`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs` |

Catatan migrasi:

- FK master data pada `buku` awalnya `cascadeOnDelete`, lalu diubah menjadi nullable + `nullOnDelete` oleh migrasi `change_buku_master_fk_to_null_on_delete`.
- Migrasi `migrate_pin_to_password` mengganti kolom kredensial anggota menjadi `password` dan menambahkan kolom verifikasi/status; migrasi `set_existing_anggota_active` mengaktifkan anggota lama.
- `nis` dibuat nullable untuk mendukung status `pending_approval` yang menyimpan NIS sementara di `temp_nis`.
- Model `Peminjaman` dan `Pengembalian` menyediakan accessor status turunan (`is_hampir_tenggat`, `bisa_batalkan_reservasi`, `bukti_pending_konfirmasi`, `foto_bukti_url`, dll.) yang dipakai `PeminjamanResource`.

## Testing

Test menggunakan SQLite in-memory (lihat `phpunit.xml`), bukan database lokal.

```bash
php artisan test
php artisan test --filter=PublicCatalogTest
php artisan test --filter=LoanPolicyTest
php artisan test --filter=PasswordAuthenticationTest
```

Cakupan test feature antara lain:

- `PublicCatalogTest`, `ExampleTest`, `HealthCheckTest` — halaman publik, pencarian, detail buku, health check, routing host admin/api.
- `AdminDashboardTest`, `AdminAnggotaManagementTest`, `AdminModulesTest`, `MasterControllerTest`, `BukuImportTest`, `SampulBukuTest` — panel admin, anggota, pengaturan, master data + reassign, import CSV, upload/serve sampul.
- `ApiAuthTest`, `PasswordAuthenticationTest`, `ApiListingSmokeTest`, `ApiPerpustakaanTest` — autentikasi token, registrasi OTP/bertahap, reset password, pagination/search, CRUD, validasi, stok.
- `LoanPolicyTest`, `UploadBuktiReservationTest`, `RatingTest` — reservasi, perpanjangan, kuota, kedaluwarsa, bukti pengembalian, rating.

Format kode menggunakan Laravel Pint:

```bash
vendor/bin/pint --dirty --format agent
```

## Deployment Production (VPS)

Deployment production berjalan di VPS Ubuntu dengan Nginx, PHP-FPM, MariaDB, dan Cloudflare di depan origin. Tidak memakai Docker/container di production.

### Topologi Saat Ini

| Komponen | Detail |
|---|---|
| OS | Ubuntu 24.04.3 LTS |
| Web server | Nginx 1.24 |
| PHP | PHP 8.3.6 FPM, socket `/run/php/php8.3-fpm-ourlibrary.sock` |
| Database | MariaDB |
| Lokasi aplikasi | `/var/www/ourlibrary` |
| Konfigurasi Nginx | `/etc/nginx/sites-available/ourlibrary` |
| Hostname dilayani | `ourlibrary.my.id`, `www.ourlibrary.my.id` (301 ke apex), `admin.ourlibrary.my.id`, `api.ourlibrary.my.id` |
| TLS | Sertifikat Let's Encrypt untuk keempat hostname, HSTS aktif, auto-renewal Certbot aktif |
| CDN/DNS | Cloudflare proxy |
| Scheduler | Cron menjalankan `php artisan schedule:run` tiap menit sebagai `www-data` |

Pastikan Nginx meneruskan ke Laravel `public/index.php`, `server_name` mencakup keempat hostname, blok `www` mengembalikan `301` ke `https://ourlibrary.my.id`, dan Cloudflare menggunakan SSL/TLS **Full (strict)** agar origin TLS valid.

### Langkah Deploy

1. Push perubahan ke branch `master` di GitHub.
2. Masuk ke VPS lalu update kode:

```bash
cd /var/www/ourlibrary
git pull origin master
composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader
```

3. Jika ada perubahan frontend, build aset:

```bash
npm ci
npm run build
```

4. Jalankan migrasi (aman untuk data production yang sudah ada):

```bash
php artisan migrate --force
```

5. Bersihkan dan bangun cache Laravel:

```bash
php artisan optimize:clear
php artisan storage:link
php artisan config:cache
php artisan view:cache
```

6. Pastikan permission dan reload layanan bila konfigurasi Nginx/PHP berubah:

```bash
chown -R www-data:www-data storage bootstrap/cache
nginx -t && systemctl reload nginx
```

7. Seeder admin hanya perlu dijalankan saat pertama kali atau bila akun admin belum ada:

```bash
php artisan db:seed --class=AdminUserSeeder --force
```

8. Verifikasi:

```bash
curl -sS https://ourlibrary.my.id/health
curl -I https://www.ourlibrary.my.id
curl -I https://admin.ourlibrary.my.id/admin/login
curl -I https://api.ourlibrary.my.id/
```

Hasil yang diharapkan: `/health` mengembalikan `{"status":"ok","database":"ok"}`, `www` mengembalikan `301` ke apex, halaman login admin `200`, dan halaman status API `200`.

### Scheduler Production

Pastikan cron untuk user `www-data` berisi:

```cron
* * * * * cd /var/www/ourlibrary && php artisan schedule:run >> /dev/null 2>&1
```

Laravel menjalankan `app:expire-book-reservations` setiap jam sesuai `routes/console.php`.

### Email Production

Pastikan `.env` VPS memakai SMTP Gmail (lihat bagian [Email & OTP](#email--otp-otp-smtp-gmail)) dengan `MAIL_MAILER=smtp`, lalu verifikasi setelah cache dibangun ulang:

```bash
php artisan config:show mail.default
php artisan tinker --execute "dump(config('mail.mailers.smtp.host'), config('mail.mailers.smtp.port'));"
```

Jangan menaruh kredensial SMTP atau `APP_KEY` di repository; simpan hanya di `.env` server.

### Sertifikat & Renewal

Sertifikat Let's Encrypt mencakup `ourlibrary.my.id`, `www.ourlibrary.my.id`, `admin.ourlibrary.my.id`, dan `api.ourlibrary.my.id`. Cek status dan uji renewal dengan:

```bash
certbot certificates
certbot renew --dry-run
```

## Troubleshooting

| Gejala | Pemeriksaan / Perbaikan |
|---|---|
| Halaman 500 setelah deploy | Cek `storage/logs/laravel.log`; jalankan `php artisan optimize:clear`, `php artisan storage:link`, dan perbaiki permission `storage`/`bootstrap/cache` ke `www-data` |
| CSS/JS tidak berubah atau tampilan rusak | Jalankan `npm run build`, lalu `php artisan view:clear`; pastikan `public/build` terbaru ikut ter-deploy |
| Admin tidak bisa dibuka dari apex | Panel admin memakai host `admin.ourlibrary.my.id`; pastikan DNS/subdomain dan `server_name` Nginx mengarah ke aplikasi yang sama |
| OTP gagal terkirim (`503`) | Periksa `MAIL_MAILER=smtp`, host/port Gmail, App Password, `MAIL_FROM_ADDRESS`, lalu `php artisan config:clear && php artisan config:cache` |
| Email ditolak saat registrasi | Gunakan domain yang diizinkan `EmailDomainService` (provider umum, `.ac.id`, `.sch.id`, `.edu`) dan bukan domain temp-mail |
| Login admin gagal / 419 | Pastikan HTTPS dan cookie session aman; cek `APP_URL`, `SESSION_SECURE_COOKIE`, serta `trustProxies` di `bootstrap/app.php` (sudah `*` untuk proxy Cloudflare) |
| Sampul buku 404 | Pastikan file ada di `storage/app/public/sampul/`, disk `public` dapat diakses, dan endpoint `/api/v1/buku/{id}/sampul` atau `/admin/buku/{id}/sampul` dipanggil dengan ID benar |
| APK tidak tersedia | Letakkan berkas di `public/downloads/` dengan salah satu nama kandidat, atau simpan `apk_url` di tabel `pengaturan` |
| Reservasi tidak kedaluwarsa otomatis | Pastikan cron `schedule:run` berjalan tiap menit dan jalankan `php artisan app:expire-book-reservations` untuk pengecekan manual |
| Route admin 404 saat development | Tambahkan host `admin.ourlibrary.my.id` ke `/etc/hosts` lalu akses lewat host tersebut (bukan `localhost/admin`) |
| `AdminUserSeeder` gagal | Isi `ADMIN_EMAIL` dan `ADMIN_PASSWORD` di `.env` sebelum menjalankan seeder |
| Test gagal karena ekstensi PHP | Pastikan ekstensi `gd`, `intl`, `iconv`, `mbstring`, dan `pdo_sqlite` aktif di environment test |
