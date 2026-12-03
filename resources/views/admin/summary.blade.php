<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Ringkasan Pendaftaran</h2>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto px-4 grid gap-4 md:grid-cols-3">
        @foreach ([
            'Total pendaftar' => $summary['total_pendaftar'],
            'Total kegiatan' => $summary['total_kegiatan'],
            'Rata-rata kuota' => $summary['rata_kuota'],
            'Kuota terkecil' => $summary['kuota_terkecil'],
            'Kuota terbesar' => $summary['kuota_terbesar'],
        ] as $label => $value)
            <div class="bg-white shadow rounded p-4">
                <p class="text-sm text-gray-500">{{ $label }}</p>
                <p class="text-2xl font-semibold">{{ $value }}</p>
            </div>
        @endforeach

        <div class="bg-white shadow rounded p-4 md:col-span-3">
            <p class="text-sm text-gray-500 mb-2">Pendaftar per status</p>
            @foreach (['terdaftar', 'diverifikasi', 'diterima', 'ditolak'] as $s)
                <p>{{ ucfirst($s) }}: <b>{{ $perStatus[$s] ?? 0 }}</b></p>
            @endforeach
        </div>
    </div>
</x-app-layout>