<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    @php
        $pintasan = match (auth()->user()->role) {
            'admin' => [
                ['admin.events.index', 'Kelola Kegiatan', 'Atur kegiatan dan lihat pendaftar.', 'Buka Kelola Kegiatan'],
                ['submissions.index', 'Pengajuan Dokumen', 'Lihat proposal dan laporan PJBL.', 'Buka Pengajuan Dokumen'],
                ['deadlines.index', 'Deadline', 'Atur jadwal dan pengingat kegiatan.', 'Buka Deadline'],
            ],
            'mahasiswa' => [
                ['events.index', 'Lihat Kegiatan', 'Cari dan daftar kegiatan MKWK.', 'Buka Daftar Kegiatan'],
                ['registrations.mine', 'Kegiatan Saya', 'Cek status pendaftaranmu.', 'Buka Kegiatan Saya'],
                ['submissions.index', 'Dokumen PJBL', 'Unggah dan pantau proposal atau laporanmu.', 'Buka Dokumen PJBL'],
            ],
            default => [],
        };

        $pintasan[] = [
            'izin.index',
            'Pengajuan Izin Wawancara & Lapangan',
            'Unggah surat pengantar izin format PDF untuk dipindai otomatis oleh sistem.',
            'Buka Pengajuan Izin',
        ];
    @endphp

    <div class="py-12">
        <div class="w-full px-4 sm:px-6 lg:px-10">
            <section class="header-mkwk mb-6 rounded-2xl px-6 py-5"
                     style="background-color: var(--warna-utama, #8d193c); color: #fff;">
                <h2 class="text-2xl font-bold">Selamat datang!</h2>
                <p class="mt-2 text-sm text-white">
                    Pantau kegiatan, deadline, dan pengajuanmu di sini.
                </p>
            </section>

            <div class="grid grid-cols-1 gap-4">
                @foreach ($pintasan as [$rute, $judul, $deskripsi, $labelTombol])
                    <div class="card-pengumuman flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">{{ $judul }}</h3>
                            <p class="mt-1 text-sm text-gray-600">{{ $deskripsi }}</p>
                        </div>

                        <a href="{{ route($rute) }}" class="btn-merah shrink-0 self-start sm:self-auto">
                            {{ $labelTombol }} &rarr;
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>