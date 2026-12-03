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
        $admin = User::where('role', 'admin')->first();
        $dosen = User::where('role', 'dosen')->first();
        $mhs   = User::where('role', 'mahasiswa')->first();
        if (!$admin || !$dosen || !$mhs) {
            return;
        }

        $samplePath = 'submission_versions/sample-v1.pdf';
        if (!Storage::disk('local')->exists($samplePath)) {
            Storage::disk('local')->put($samplePath, "%PDF-1.4\n% Contoh Dokumen PJBL\n");
        }

        $submission = Submission::updateOrCreate(
            ['user_id' => $mhs->id, 'title' => 'Proposal PJBL Literasi Pancasila'],
            [
                'dosen_id'        => $dosen->id,
                'type'            => 'proposal',
                'status'          => 'dikirim',
                'current_version' => 2,
                'is_archived'     => false,
            ]
        );

        foreach ([1, 2] as $v) {
            SubmissionVersion::updateOrCreate(
                ['submission_id' => $submission->id, 'version_number' => $v],
                [
                    'file_path'     => $samplePath,
                    'original_name' => "proposal-pancasila-v{$v}.pdf",
                    'file_size'     => 102400 * $v,
                    'note'          => $v === 1 ? 'Unggahan awal' : 'Perbaikan daftar pustaka',
                    'uploaded_by'   => $mhs->id,
                ]
            );
        }

        $archivePath = 'report_archives/contoh-arsip.pdf';
        if (!Storage::disk('local')->exists($archivePath)) {
            Storage::disk('local')->put($archivePath, "%PDF-1.4\n% Contoh Arsip Laporan PJBL\n");
        }

        foreach (range(1, 5) as $i) {
            ReportArchive::updateOrCreate(
                ['title' => "Arsip Laporan PJBL MKWK #{$i}"],
                [
                    'description'   => 'Contoh laporan akhir kegiatan PJBL mahasiswa UPNVJ.',
                    'category'      => $i % 2 === 0 ? 'Kewarganegaraan' : 'Pancasila',
                    'year'          => 2024 + ($i % 3),
                    'author_name'   => "Kelompok {$i} MKWK",
                    'file_path'     => $archivePath,
                    'original_name' => "laporan-pjbl-{$i}.pdf",
                    'file_size'     => 150000 + ($i * 45000),
                    'is_published'  => true,
                    'uploaded_by'   => $admin->id,
                ]
            );
        }
    }
}
