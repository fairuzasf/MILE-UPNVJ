<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/fitur4.css') }}">

    <div class="f4-container">
        @if(session('success'))
            <div class="f4-alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="f4-alert-error">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="f4-alert-error">{{ $errors->first() }}</div>
        @endif

        <div class="f4-card">
            <h2 class="f4-title">Riwayat Versi: {{ $submission->title }}</h2>
            <p class="f4-subtitle">Unggah revisi baru di bawah ini. Seluruh versi sebelumnya tetap tersimpan.</p>

            <form action="{{ route('versions.store', $submission->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="f4-form-group">
                    <label for="document" class="f4-label">Pilih Berkas (PDF/DOC/DOCX, Maks 5MB):</label>
                    <input type="file" id="document" name="document" required>
                </div>
                <div class="f4-form-group">
                    <label for="note" class="f4-label">Catatan Revisi:</label>
                    <input type="text" id="note" name="note" class="f4-input" placeholder="Contoh: Perbaikan Bab 2 dan daftar pustaka">
                </div>
                <button type="submit" class="f4-btn">Unggah Versi Baru</button>
            </form>
        </div>

        <div class="f4-card">
            <h3 class="f4-title">Daftar Versi Tersimpan</h3>
            <table class="f4-table">
                <thead>
                    <tr>
                        <th>Versi</th>
                        <th>Nama Berkas</th>
                        <th>Catatan</th>
                        <th>Ukuran</th>
                        <th>Waktu Unggah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($submission->versions as $v)
                        <tr>
                            <td><span class="f4-badge">v{{ $v->version_number }}</span></td>
                            <td>{{ $v->original_name }}</td>
                            <td>{{ $v->note ?? '-' }}</td>
                            <td>{{ round($v->file_size / 1024, 1) }} KB</td>
                            <td>{{ $v->created_at->format('d M Y, H:i') }}</td>
                            <td>
                                <a href="{{ route('versions.download', $v->id) }}" class="f4-btn-outline">Unduh</a>
                                <form action="{{ route('versions.destroy', $v->id) }}" method="POST" class="f4-inline-form" onsubmit="return confirm('Yakin hapus versi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="f4-btn-danger-link">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="f4-empty">Belum ada riwayat versi dokumen.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script src="{{ asset('js/fitur4.js') }}"></script>
</x-app-layout>