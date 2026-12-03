<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/fitur4.css') }}">

    <div class="f4-container">
        @if(session('success'))
            <div style="background:#dcfce7; color:#166534; padding:12px; border-radius:8px; margin-bottom:16px;">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div style="background:#fee2e2; color:#991b1b; padding:12px; border-radius:8px; margin-bottom:16px;">
                {{ session('error') }}
            </div>
        @endif
        @if($errors->any())
            <div style="background:#fee2e2; color:#991b1b; padding:12px; border-radius:8px; margin-bottom:16px;">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="f4-card">
            <h2 style="font-size: 1.25rem; font-weight: 700;">Riwayat Versi: {{ $submission->title }}</h2>
            <p style="color:#6b7280; margin-bottom:16px;">Unggah revisi baru di bawah ini. Seluruh versi sebelumnya tetap tersimpan.</p>

            <form action="{{ route('versions.store', $submission->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div style="margin-bottom: 12px;">
                    <label><strong>Pilih Berkas (PDF/DOC/DOCX, Maks 5MB):</strong></label><br>
                    <input type="file" id="file_dokumen" name="file_dokumen" required style="margin-top:4px;">
                </div>
                <div style="margin-bottom: 12px;">
                    <label><strong>Catatan Revisi:</strong></label><br>
                    <input type="text" name="revision_note" placeholder="Contoh: Perbaikan Bab 2 dan daftar pustaka" style="width:100%; padding:8px; border:1px solid #d1d5db; border-radius:6px; margin-top:4px;">
                </div>
                <button type="submit" class="f4-btn">Unggah Versi Baru</button>
            </form>
        </div>

        <div class="f4-card">
            <h3 style="font-weight: 700;">Daftar Versi Tersimpan</h3>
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
                            <td>{{ basename($v->file_path) }}</td>
                            <td>{{ $v->revision_note ?? '-' }}</td>
                            <td>{{ $v->file_size_kb }} KB</td>
                            <td>{{ $v->created_at->format('d M Y, H:i') }}</td>
                            <td>
                                <a href="{{ route('versions.download', $v->id) }}" class="f4-btn-outline">Unduh</a>
                                <form action="{{ route('versions.destroy', $v->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus versi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="color:#dc2626; background:none; border:none; cursor:pointer; margin-left:8px; font-weight:600;">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; padding:16px; color:#6b7280;">Belum ada riwayat versi dokumen.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script src="{{ asset('js/fitur4.js') }}"></script>
</x-app-layout>