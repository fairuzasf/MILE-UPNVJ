<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/fitur4.css') }}">

    <div class="f4-container">
        <div class="f4-stat-grid">
            <div class="f4-stat-box">
                <small style="color:#6b7280; font-weight:600;">TOTAL ARSIP</small>
                <div style="font-size:1.5rem; font-weight:700; color:#1f2937;">{{ $statistik['total_arsip'] }}</div>
            </div>
            <div class="f4-stat-box">
                <small style="color:#6b7280; font-weight:600;">RATA-RATA UKURAN</small>
                <div style="font-size:1.5rem; font-weight:700; color:#1f2937;">{{ $statistik['rata_ukuran'] }} KB</div>
            </div>
            <div class="f4-stat-box">
                <small style="color:#6b7280; font-weight:600;">UKURAN TERKECIL</small>
                <div style="font-size:1.5rem; font-weight:700; color:#1f2937;">{{ $statistik['ukuran_min'] }} KB</div>
            </div>
            <div class="f4-stat-box">
                <small style="color:#6b7280; font-weight:600;">UKURAN TERBESAR</small>
                <div style="font-size:1.5rem; font-weight:700; color:#1f2937;">{{ $statistik['ukuran_max'] }} KB</div>
            </div>
        </div>

        <div class="f4-card">
            <h2 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 12px;">Arsip Laporan PJBL MKWK</h2>

            <form method="GET" action="{{ route('archives.index') }}" style="display:flex; gap:8px; margin-bottom:16px;">
                <input type="text" name="cari" value="{{ $keyword ?? '' }}" placeholder="Cari judul laporan, kategori, atau kelompok..." style="flex:1; padding:8px 12px; border:1px solid #d1d5db; border-radius:6px;">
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
                            <td colspan="6" style="text-align:center; padding:16px; color:#6b7280;">Data arsip tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div style="margin-top: 16px;">
                {{ $archives->withQueryString()->links() }}
            </div>
        </div>
    </div>
</x-app-layout>