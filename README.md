# MILE-UPNVJ

MILE-UPNVJ (MKWK Integrated Learning Environment UPNVJ) adalah portal untuk mengelola kegiatan, tenggat, dokumen PJBL, dan pengajuan izin di UPN “Veteran” Jakarta. Aplikasi ini menggunakan Laravel 12, MySQL, Blade, Tailwind CSS, dan Laravel Socialite untuk login Google.

## Prasyarat

- Git, PHP 8.2 atau lebih baru, dan Composer.
- Ekstensi PHP untuk Laravel dan MySQL (termasuk `pdo_mysql`).
- Node.js 22.12 atau lebih baru dan npm untuk Vite.
- MySQL atau MariaDB yang berjalan.
- Kredensial OAuth Google bertipe **Web application**.

## Pemasangan dari nol

### 1. Unduh proyek dan pasang dependensi

~~~bash
git clone https://github.com/fairuzasf/MILE-UPNVJ.git
cd MILE-UPNVJ
composer install
npm ci
~~~

### 2. Siapkan konfigurasi dan database

Salin `.env.example` menjadi `.env`. Di Windows CMD gunakan `copy .env.example .env`; di PowerShell gunakan `Copy-Item .env.example .env`; di macOS/Linux gunakan `cp .env.example .env`. Jika `.env` sudah ada, edit berkas itu tanpa menimpanya.

Buat database kosong bernama `db_mkwk` di MySQL atau MariaDB, melalui phpMyAdmin atau dengan SQL.

Atur koneksi di `.env`. Sesuaikan nama pengguna dan kata sandi dengan instalasi database setempat.

~~~dotenv
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_mkwk
DB_USERNAME=root
DB_PASSWORD=
~~~

### 3. Siapkan login Google

Buat OAuth Client ID bertipe **Web application** di Google Cloud. Tambahkan `http://127.0.0.1:8000/auth/google/callback` ke **Authorized redirect URIs**. URL ini harus sama persis dengan nilai di `.env`.

~~~dotenv
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=http://127.0.0.1:8000/auth/google/callback
ADMIN_EMAILS=
~~~

Isi Client ID dan Client Secret di `.env` lokal. Jika OAuth eksternal masih dalam mode **Testing**, daftarkan akun demo di **Test users** sebagai persiapan. Google mengecualikan permintaan yang hanya memakai scope login dasar (`openid`, `email`, dan `profile`) dari batas khusus Test users; uji langsung dengan akun kampus yang akan dipakai saat demo. Aplikasi mengenali domain `mahasiswa.upnvj.ac.id` untuk mahasiswa dan `upnvj.ac.id` untuk dosen; email Google terverifikasi yang ada di `ADMIN_EMAILS` diprioritaskan sebagai admin. Pisahkan beberapa alamat admin dengan koma. Jangan commit `.env` atau kredensial Google.

### 4. Siapkan tabel dan penyimpanan poster

~~~bash
php artisan key:generate
php artisan config:clear
php artisan migrate
php artisan storage:link
~~~

Jika butuh data contoh untuk demo, jalankan `php artisan db:seed` **di database lokal khusus demo**. Akun contoh dari seeder bukan pengganti akun Google untuk masuk melalui aplikasi. Jangan gunakan `migrate:fresh` pada database yang berisi data penting karena perintah itu menghapus tabel.

### 5. Jalankan aplikasi

Buka dua terminal dari folder proyek:

- Terminal 1: `php artisan serve`
- Terminal 2: `npm run dev`

Buka [http://127.0.0.1:8000/login](http://127.0.0.1:8000/login) lalu pilih **Masuk dengan akun Google UPNVJ**. Gunakan alamat `127.0.0.1` secara konsisten dengan konfigurasi OAuth.

Untuk menguji email yang masuk antrean, jalankan `php artisan queue:work` di terminal tambahan. Dengan `MAIL_MAILER=log`, email uji ditulis ke log Laravel, bukan dikirim ke inbox. Untuk menguji pengingat deadline secara manual, jalankan `php artisan mkwk:send-deadline-reminders`; untuk menjalankan penjadwal lokal, gunakan `php artisan schedule:work`.

## Pembagian tugas

| Nama | NIM | Tanggung jawab |
| --- | --- | --- |
| Fairuz Assegaf | 2510514027 | Ketua tim; login Google dan hak akses; layout serta integrasi pull request; **Fitur 1:** kegiatan, pendaftaran, status peserta, dan email konfirmasi. |
| Misya Adina | 2510514009 | **Fitur 2:** pengumuman, tenggat kegiatan dan PJBL, serta pengingat email. |
| Fitri Aulia | 2510514005 | **Fitur 3:** pengajuan proposal dan laporan PJBL, catatan revisi dosen, dan status dokumen. |
| Muhammad Attar Rahman | 2510514001 | **Fitur 4:** riwayat versi dokumen dan arsip laporan PJBL. |
| Abimanyu Daffa | 2510514032 | **Fitur 5:** pengajuan izin wawancara dan kegiatan lapangan. |
