<?php

namespace Database\Seeders;

use App\Models\DokumenRevisi;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DokumenRevisiSeeder extends Seeder
{
    public function run(): void
    {
        $mahasiswa = User::where('role', 'mahasiswa')->first();
        $dosen = User::where('role', 'dosen')->first();

        if (! $mahasiswa || ! $dosen) {
            return;
        }

        $dokumen = Submission::updateOrCreate(
            ['user_id' => $mahasiswa->id, 'title' => 'Laporan Akhir PJBL Kelompok 6'],
            [
                'dosen_id'        => $dosen->id,
                'type'            => 'laporan_akhir',
                'status'          => 'direvisi',
                'current_version' => 2,
                'is_archived'     => true,
            ]
        );

        $contohPath1 = 'dokumen_versi/contoh-laporan-v1.pdf';
        $contohPath2 = 'dokumen_versi/contoh-laporan-v2.pdf';

        if (! Storage::disk('public')->exists($contohPath1)) {
            Storage::disk('public')->put($contohPath1, "%PDF-1.4\n% Contoh Dokumen Revisi v1\n");
        }
        if (! Storage::disk('public')->exists($contohPath2)) {
            Storage::disk('public')->put($contohPath2, "%PDF-1.4\n% Contoh Dokumen Revisi v2\n");
        }

        $dataContoh = [
            [
                'versi'          => 1,
                'nama_file'      => 'Laporan_PJBL_Kelompok6_v1.pdf',
                'file_path'      => $contohPath1,
                'ukuran_kb'      => 240,
                'catatan_revisi' => 'Unggahan draf awal bab 1 sampai bab 3.',
                'is_arsip'       => false,
            ],
            [
                'versi'          => 2,
                'nama_file'      => 'Laporan_PJBL_Kelompok6_v2_Final.pdf',
                'file_path'      => $contohPath2,
                'ukuran_kb'      => 512,
                'catatan_revisi' => 'Revisi metodologi dan daftar pustaka sesuai arahan dosen.',
                'is_arsip'       => true,
            ],
        ];

        foreach ($dataContoh as $item) {
            DokumenRevisi::updateOrCreate(
                [
                    'dokumen_id' => $dokumen->id,
                    'versi'      => $item['versi'],
                ],
                [
                    'nama_file'      => $item['nama_file'],
                    'file_path'      => $item['file_path'],
                    'ukuran_kb'      => $item['ukuran_kb'],
                    'catatan_revisi' => $item['catatan_revisi'],
                    'is_arsip'       => $item['is_arsip'],
                ]
            );
        }
    }
}
