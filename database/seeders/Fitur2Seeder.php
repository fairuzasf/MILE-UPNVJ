<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Deadline;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;

class Fitur2Seeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $dosen = User::where('role', 'dosen')->first();
        $authorId = $dosen?->id ?? $admin?->id;

        if (! $authorId) {
            return;
        }

        $eventLentera = Event::where('type', 'lentera')->first();
        $eventBimtek  = Event::where('type', 'bimtek')->first();

        // 1. Data Dummy Pengumuman (Umum & Terkait Kegiatan)
        $announcements = [
            [
                'title'    => 'Pembukaan Pendaftaran & Sosialisasi PJBL MKWK 2026',
                'event_id' => null, // Pengumuman Umum
                'user_id'  => $admin?->id ?? $authorId,
                'body'     => "Seluruh mahasiswa peserta MKWK wajib membentuk kelompok beranggotakan maksimal 5 orang.\nPastikan ketua kelompok mendaftarkan judul proyek sebelum batas waktu pengumpulan proposal berakhir.",
            ],
            [
                'title'    => 'Jadwal Pelaksanaan & Ketentuan Peserta Kegiatan Lentera',
                'event_id' => $eventLentera?->id,
                'user_id'  => $authorId,
                'body'     => "Peserta yang berstatus DITERIMA pada kegiatan Lentera diwajibkan hadir 15 menit sebelum acara dimulai.\nSertifikat keikutsertaan hanya diberikan kepada mahasiswa yang mengisi presensi kehadiran.",
            ],
            [
                'title'    => 'Materi & Panduan Penulisan Laporan Akhir Pasca Bimtek',
                'event_id' => $eventBimtek?->id,
                'user_id'  => $authorId,
                'body'     => "Template laporan akhir PJBL mengikuti format resmi yang telah dibagikan pada sesi Bimbingan Teknis.\nUnggah berkas dalam format PDF maksimal 10 MB pada menu pengumpulan.",
            ],
            [
                'title'    => 'Peringatan Batas Waktu Unggah Luaran Akhir PJBL',
                'event_id' => null,
                'user_id'  => $dosen?->id ?? $authorId,
                'body'     => "Sistem akan mengirimkan email pengingat otomatis H-1 kepada mahasiswa yang belum mengunggah berkas.\nKeterlambatan pengumpulan akan memengaruhi komponen penilaian akhir MKWK.",
            ],
        ];

        foreach ($announcements as $item) {
            Announcement::updateOrCreate(
                ['title' => $item['title']],
                $item
            );
        }

        // 2. Data Dummy Deadline (Mencakup status: Terlewat, Mendesak <24 jam untuk tes email, dan Aktif)
        $deadlines = [
            [
                'title'            => 'Pengumpulan Proposal PJBL',
                'type'             => 'proposal',
                'due_at'           => now()->addDays(10),
                'reminder_sent_at' => null,
            ],
            [
                'title'            => 'Batas Akhir Revisi Proposal & Lembar Pengesahan',
                'type'             => 'proposal',
                'due_at'           => now()->addHours(12), // Kurang dari 24 jam -> siap dites dengan mkwk:send-deadline-reminders
                'reminder_sent_at' => null,
            ],
            [
                'title'            => 'Pengumpulan Laporan Akhir & Poster Luaran PJBL',
                'type'             => 'laporan_akhir',
                'due_at'           => now()->addDays(25),
                'reminder_sent_at' => null,
            ],
            [
                'title'            => 'Konfirmasi Kehadiran Kegiatan Seminar Nasional MKWK',
                'type'             => 'kegiatan',
                'due_at'           => now()->addDays(5),
                'reminder_sent_at' => null,
            ],
            [
                'title'            => 'Pendaftaran Kelompok Awal PJBL',
                'type'             => 'proposal',
                'due_at'           => now()->subDays(3), // Sudah terlewat (untuk tes tampilan status 'Terlewat')
                'reminder_sent_at' => now()->subDays(4),
            ],
        ];

        foreach ($deadlines as $dl) {
            Deadline::updateOrCreate(
                ['title' => $dl['title']],
                $dl
            );
        }
    }
}