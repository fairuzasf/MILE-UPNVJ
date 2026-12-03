<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/fitur4.css') }}">

    <div class="f4-container">
        <div class="f4-stat-grid">
            <div class="f4-stat-box">
                <div class="f4-stat-label">Total Arsip</div>
                <div class="f4-stat-value">{{ $statistik['total_arsip'] }}</div>
            </div>
            <div class="f4-stat-box">
                <div class="f4-stat-label">Rata-rata Ukuran</div>
                <div class="f4-stat-value">{{ $statistik['rata_ukuran'] }} KB</div>
            </div>
            <div class="f4-stat-box">
                <div class="f4-stat-label">Ukuran Terkecil</div>
                <div class="f4-stat-value">{{ $statistik['ukuran_min'] }} KB</div>
            </div>
            <div class="f4-stat-box">
                <div class="f4-stat-label">Ukuran Terbesar</div>
                <div class="f4-stat-value">{{ $statistik['ukuran_max'] }} KB</div>
            </div>
        </div>

        <div class="f4-card">
            <h2 class="f4-title">Arsip Laporan PJBL MKWK</h2>

            <form method="GET" action="{{ route('archives.index') }}" class="f4-search-bar">
                <input type="text" name="cari" value="{{ $keyword ?? '' }}" class="f4-input" placeholder="Cari judul laporan, kategori, atau kelompok...">
                <button type="submit" class="f4-btn">Cari</button>
                @if(!empty($keyword))
                    <a href="{{ route('archives.index') }}" class="f4-btn-outline">Reset</a>
                @endif
            </form>

            <table class="f4-table">
                <thead>
                    <tr>
                        <th>Judul Laporan</th>
                        <th>Penulis / Kelompok</th>
                        <th>Tahun</th>
                        <th>Ukuran</th>
                        <th>Diunduh</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($archives as $item)
                        <tr>
                            <td><strong>{{ $item->title }}</strong></td>
                            <td>{{ $item->author_name }}</td>
                            <td>{{ $item->year }}</td>
                            <td>{{ round($item->file_size / 1024, 1) }} KB</td>
                            <td>{{ $item->download_count }}x</td>
                            <td>
                                <a href="{{ route('archives.download', $item->id) }}" class="f4-btn-outline">Unduh PDF</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="f4-empty">Data arsip tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="f4-pagination">
                {{ $archives->withQueryString()->links() }}
            </div>
        </div>
    </div>

    <script src="{{ asset('js/fitur4.js') }}"></script>
</x-app-layout>