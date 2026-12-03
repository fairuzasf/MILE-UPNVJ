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
                'file_name'      => 'Laporan_PJBL_Kelompok6_v1.pdf',
                'file_path'      => $file1,
                'file_size_kb'   => 320,
                'revision_note'  => 'Draf awal Bab 1 sampai Bab 3',
            ],
            [
                'version_number' => 2,
                'file_name'      => 'Laporan_PJBL_Kelompok6_v2_Final.pdf',
                'file_path'      => $file2,
                'file_size_kb'   => 640,
                'revision_note'  => 'Perbaikan metodologi dan daftar pustaka sesuai masukan dosen',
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
                'title'        => 'Sistem Informasi Pusat Kegiatan MKWK UPNVJ',
                'author_name'  => 'Kelompok 6 - Kelas A Sains Data',
                'year'         => 2026,
                'file_path'    => $file2,
                'file_size_kb' => 640,
            ]
        );
    }
}