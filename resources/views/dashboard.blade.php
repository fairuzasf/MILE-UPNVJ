<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <section class="header-mkwk">
            <h2 class="text-2xl font-bold">Selamat datang!</h2>
            <p class="mt-2">Pantau kegiatan, deadline, dan pengajuanmu di sini.</p>
        </section>

        @if (auth()->user()->role === 'admin')
        <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-3">
            @foreach ([
            ['admin.events.index', 'Kelola Kegiatan', 'Atur kegiatan dan lihat pendaftar.'],
            ['submissions.index', 'Pengajuan Dokumen', 'Lihat proposal dan laporan PJBL.'],
            ['deadlines.index', 'Deadline', 'Atur jadwal dan pengingat kegiatan.'],
            ] as [$routeName, $title, $description])
            <a href="{{ route($routeName) }}" class="card-mkwk block">
               <h3 class="font-semibold text-gray-900">{{ $title }}</h3>
                <p class="mt-1 text-sm text-gray-600">{{ $description }}</p>
            </a>
            @endforeach
        </div>
        @elseif (auth()->user()->role === 'mahasiswa')
        <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-3">
            @foreach ([
            ['events.index', 'Lihat Kegiatan', 'Cari dan daftar kegiatan MKWK.'],
            ['registrations.mine', 'Kegiatan Saya', 'Cek status pendaftaranmu.'],
            ['submissions.index', 'Dokumen PJBL', 'Unggah dan pantau proposal atau laporanmu.'],
            ] as [$routeName, $title, $description])
            <a href="{{ route($routeName) }}" class="card-mkwk block">
                <h3 class="font-semibold text-gray-900">{{ $title }}</h3>
                <p class="mt-1 text-sm text-gray-600">{{ $description }}</p>
            </a>
            @endforeach
        </div>
        @endif
            
        <div class="card-pengumuman flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">
                Pengajuan Izin Wawancara &amp; Lapangan</h3>
                <p class="text-sm text-gray-600 mt-1">Unggah surat pengantar izin format PDF untuk dipindai otomatis oleh sistem.
                    </p>
            </div>

            <a href="{{ route('izin.index') }}" class="btn-merah shrink-0">
            Buka Pengajuan Izin &rarr; </a>
        </div>
    </div>
</x-app-layout>