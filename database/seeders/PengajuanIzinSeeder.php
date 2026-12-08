<?php

namespace Database\Seeders;

use App\Models\PengajuanIzin;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class PengajuanIzinSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil user pertama yang ada, atau buat akun mahasiswa contoh jika tabel users masih kosong
        $user = User::first() ?? User::create([
            'name'     => 'Mahasiswa UPNVJ',
            'email'    => 'mahasiswa@upnvj.ac.id',
            'password' => Hash::make('password123'),
        ]);

        // Pastikan direktori privat tersedia & buat file PDF dummy agar tombol "Lihat PDF" dapat diuji
        Storage::disk('local')->makeDirectory('surat_izin');
        $dummyPdfContent = "%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj 2 0 obj<</Type/Pages/Count 1/Kids[3 0 R]>>endobj 3 0 obj<</Type/Page/MediaBox[0 0 612 792]/Parent 2 0 R>>endobj\nxref\n0 4\n0000000000 65535 f \n0000000009 00000 n \n0000000058 00000 n \n0000000115 00000 n \ntrailer<</Size 4/Root 1 0 R>>\nstartxref\n190\n%%EOF";

        $dataContoh = [
            [
                'judul_kegiatan'       => 'Wawancara UMKM Kantin UPNVJ',
                'jenis_izin'           => 'wawancara',
                'tanggal_kegiatan'     => now()->addDays(3)->toDateString(),
                'file_pdf'             => 'surat_izin/contoh_surat_valid_1.pdf',
                'hasil_ekstraksi_teks' => 'Surat Pengantar Izin Wawancara Mata Kuliah Wajib Kurikulum (MKWK) Universitas Pembangunan Nasional Veteran Jakarta (UPNVJ). Mengetahui Dosen Pengampu dan Koordinator MKWK.',
                'skor_kelayakan'       => 100,
                'status'               => 'disetujui',
                'catatan_scan'         => 'Dokumen valid: Seluruh syarat administrasi terpenuhi.',
            ],
            [
                'judul_kegiatan'       => 'Observasi Lapangan Desa Wisata Depok',
                'jenis_izin'           => 'observasi_lapangan',
                'tanggal_kegiatan'     => now()->addDays(7)->toDateString(),
                'file_pdf'             => 'surat_izin/contoh_surat_valid_2.pdf',
                'hasil_ekstraksi_teks' => 'Surat Pengantar Observasi Lapangan Mahasiswa UPNVJ. Mengetahui Koordinator Mata Kuliah NIP 198501012010121001.',
                'skor_kelayakan'       => 100,
                'status'               => 'disetujui',
                'catatan_scan'         => 'Dokumen valid: Seluruh syarat administrasi terpenuhi.',
            ],
            [
                'judul_kegiatan'       => 'Wawancara Dinas Sosial Kota Jakarta Selatan',
                'jenis_izin'           => 'wawancara',
                'tanggal_kegiatan'     => now()->addDays(10)->toDateString(),
                'file_pdf'             => 'surat_izin/contoh_surat_ditolak.pdf',
                'hasil_ekstraksi_teks' => 'Permohonan izin wawancara untuk tugas kelompok wawancara narasumber.',
                'skor_kelayakan'       => 35,
                'status'               => 'ditolak',
                'catatan_scan'         => 'Pengajuan ditolak sistem: Identitas instansi UPNVJ tidak ditemukan dalam surat. Keterangan pengesahan (Mengetahui/Dosen/Koordinator/NIP) tidak terdeteksi.',
            ],
        ];

        foreach ($dataContoh as $item) {
            Storage::disk('local')->put($item['file_pdf'], $dummyPdfContent);

            PengajuanIzin::create(array_merge($item, [
                'user_id' => $user->id,
            ]));
        }
    }
}