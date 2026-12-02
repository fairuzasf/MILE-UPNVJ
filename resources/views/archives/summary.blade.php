<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Ringkasan Statistik Arsip PJBL</h2>
            <a href="{{ route('archives.index') }}" class="btn-putih">Kembali ke Arsip</a>
        </div>
    </x-slot>
    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="card-mkwk">
                <div class="text-xs text-gray-500">Total Arsip (Count)</div>
                <div class="text-2xl font-bold">{{ $stats['total_archives'] }}</div>
                <div class="text-xs text-gray-500">Dipublikasikan: {{ $stats['published_archives'] }} | Total Unduhan: {{ $stats['total_downloads'] }}x</div>
            </div>
            <div class="card-mkwk">
                <div class="text-xs text-gray-500">Rata-rata Ukuran Berkas (Avg)</div>
                <div class="text-2xl font-bold">{{ number_format($stats['avg_file_size'] / 1024, 1) }} KB</div>
            </div>
            <div class="card-mkwk">
                <div class="text-xs text-gray-500">Ukuran Terkecil (Min)</div>
                <div class="text-2xl font-bold">{{ number_format($stats['min_file_size'] / 1024, 1) }} KB</div>
            </div>
            <div class="card-mkwk">
                <div class="text-xs text-gray-500">Ukuran Terbesar (Max)</div>
                <div class="text-2xl font-bold">{{ number_format($stats['max_file_size'] / 1024, 1) }} KB</div>
            </div>
        </div>

        <div class="card-mkwk overflow-x-auto p-0">
            <table class="table-mkwk">
                <thead>
                    <tr>
                        <th>Tahun</th>
                        <th>Jumlah Laporan</th>
                        <th>Total Unduhan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($perYear as $row)
                        <tr>
                            <td>{{ $row->year }}</td>
                            <td>{{ $row->total }}</td>
                            <td>{{ $row->downloads }}x</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center py-6 text-gray-500">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
