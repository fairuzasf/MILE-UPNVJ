# MILE-UPNVJ — Website Pusat Kegiatan MKWK UPN "Veteran" Jakarta

Sistem informasi terpusat berbasis Laravel 12 dan MySQL untuk mengelola kegiatan Mata Kuliah Wajib Kurikulum (MKWK) UPN "Veteran" Jakarta, mencakup pendaftaran kegiatan, pengumuman dan deadline, pengumpulan serta revisi dokumen PJBL, riwayat versi dokumen & arsip laporan PJBL, serta pengajuan surat izin.

## Prasyarat

- PHP >= 8.2
- Composer
- Node.js & npm
- MySQL / MariaDB (buat database kosong bernama `db_mkwk`)

## Langkah Pemasangan dari Nol

1. **Clone repositori**
   ```bash
   git clone https://github.com/fairuzasf/MILE-UPNVJ.git
   cd MILE-UPNVJ
   ```

2. **Pasang dependensi PHP dan JavaScript**
   ```bash
   composer install
   npm install
   ```

3. **Salin dan atur berkas lingkungan (`.env`)**
   - Windows (PowerShell / CMD):
     ```powershell
     copy .env.example .env
     ```
   - macOS / Linux:
     ```bash
     cp .env.example .env
     ```
   Pastikan konfigurasi database di `.env` sesuai dengan MySQL lokal Anda (`DB_DATABASE=db_mkwk`).

4. **Generate application key dan buat symlink storage**
   ```bash
   php artisan key:generate
   php artisan storage:link
   ```

5. **Jalankan migrasi dan seeder database**
   ```bash
   php artisan migrate:fresh --seed
   ```
   Akun uji bawaan dari `DatabaseSeeder` (password: `password`):
   - Admin: `admin@test.com`
   - Dosen: `dosen@test.com`
   - Mahasiswa: `mhs@test.com` (serta `mhs1@test.com` s.d. `mhs20@test.com`)

6. **Jalankan server pengembangan**
   Buka dua terminal terpisah:
   ```bash
   npm run dev
   ```
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui `http://127.0.0.1:8000`. (Untuk produksi, jalankan `npm run build`.)

   ## Pengingat Email Deadline Otomatis
   Untuk menjalankan pengiriman email pengingat deadline secara manual di lokal (hasil email tersimpan di `storage/logs/laravel.log` jika `MAIL_MAILER=log`):
   ```bash
   php artisan mkwk:send-deadline-reminders
   ```
   (Scheduler otomatis terdaftar di `routes/console.php` untuk berjalan setiap jam).

## Pembagian tugas

| Nama | NIM | Peran | Bagian yang dikerjakan |
|------|-----|-------|------------------------|
| Fairuz Assegaf | 2510514027 | Ketua, Pengembang Fitur 1 | Kerangka proyek (database, hak akses per peran, layout), pendaftaran kegiatan, status pendaftaran, email konfirmasi, penggabungan Pull Request |
| Misya Adina | 2510514009 | Pengembang Fitur 2 | Pengumuman, deadline kegiatan dan PJBL, pengingat email otomatis |
| Fitri Aulia | 2510514005 | Pengembang Fitur 3 | Upload proposal dan laporan, komentar revisi dosen, status dokumen |
| Muhammad Attar Rahman | 2510514001 | Pengembang Fitur 4 | Riwayat versi dokumen, arsip laporan PJBL |
| Abimanyu Daffa | 2510514032| Pengembang Fitur 5 | Pengajuan Izin untuk wawancara atau kebutuhan lapangan |
