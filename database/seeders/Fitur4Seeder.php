<?php

namespace Database\Seeders;

use App\Models\ReportArchive;
use App\Models\Submission;
use App\Models\SubmissionVersion;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class Fitur4Seeder extends Seeder
{
    public function run(): void
    {
        $mahasiswa = User::where('role', 'mahasiswa')->first();
        $dosen = User::where('role', 'dosen')->first();

        if (!$mahasiswa || !$dosen) {
            return;
        }

        $submission = Submission::updateOrCreate(
            ['user_id' => $mahasiswa->id, 'title' => 'Laporan Akhir PJBL Kelompok 6'],
            [
                'dosen_id'        => $dosen->id,
                'type'            => 'laporan_akhir',
                'status'          => 'direvisi',
                'current_version' => 2,
                'is_archived'     => true,
            ]
        );

        $file1 = 'dokumen_versi/laporan_kelompok6_v1.pdf';
        $file2 = 'dokumen_versi/laporan_kelompok6_v2.pdf';

        if (!Storage::disk('public')->exists($file1)) {
            Storage::disk('public')->put($file1, "%PDF-1.4\n% Contoh File Revisi v1\n");
        }
        if (!Storage::disk('public')->exists($file2)) {
            Storage::disk('public')->put($file2, "%PDF-1.4\n% Contoh File Revisi v2\n");
        }

        $versions = [
            [
                'version_number' => 1,
                'file_path'      => $file1,
                'original_name'  => 'Laporan_PJBL_Kelompok6_v1.pdf',
                'file_size'      => 327680, // dalam bytes (320 KB)
                'uploaded_by'    => $mahasiswa->id,
                'note'           => 'Draf awal Bab 1 sampai Bab 3',
            ],
            [
                'version_number' => 2,
                'file_path'      => $file2,
                'original_name'  => 'Laporan_PJBL_Kelompok6_v2_Final.pdf',
                'file_size'      => 655360, // dalam bytes (640 KB)
                'uploaded_by'    => $mahasiswa->id,
                'note'           => 'Perbaikan metodologi dan daftar pustaka sesuai masukan dosen',
            ],
        ];

        foreach ($versions as $v) {
            SubmissionVersion::updateOrCreate(
                ['submission_id' => $submission->id, 'version_number' => $v['version_number']],
                $v
            );
        }

        ReportArchive::updateOrCreate(
            ['submission_id' => $submission->id],
            [
                'title'          => 'Sistem Informasi Pusat Kegiatan MKWK UPNVJ',
                'description'    => 'Laporan akhir proyek PJBL pengembangan portal MKWK terpadu.',
                'category'       => 'Laporan Akhir PJBL',
                'year'           => 2026,
                'author_name'    => 'Kelompok 6 - Kelas A Sains Data',
                'file_path'      => $file2,
                'original_name'  => 'Laporan_PJBL_Kelompok6_v2_Final.pdf',
                'file_size'      => 655360,
                'is_published'   => true,
                'download_count' => 1,
                'uploaded_by'    => $mahasiswa->id,
            ]
        );
    }
}