<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Riwayat Versi: {{ $submission->title }}
            </h2>
            <a href="{{ route('versions.index') }}" class="btn-putih">Kembali</a>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        @if(session('status'))
            <div class="p-4 rounded-lg bg-green-50 border border-green-200 text-green-800 text-sm">
                {{ session('status') }}
            </div>
        @endif

        @if(auth()->user()->isAdmin() || $submission->user_id === auth()->id())
            <div class="card-mkwk">
                <h3 class="font-semibold text-lg mb-3">Unggah Versi Baru (v{{ $submission->current_version + 1 }})</h3>
                <form method="POST" action="{{ route('versions.store', $submission) }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium mb-1">Berkas Dokumen (PDF/DOC/DOCX/JPG/PNG, maks 5 MB)</label>
                        <input type="file" name="document" data-file-preview="version-file-info"
                            class="block w-full text-sm border border-gray-300 rounded-md p-2">
                        <p id="version-file-info"></p>
                        @error('document') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Catatan Perubahan (opsional)</label>
                        <input type="text" name="note" value="{{ old('note') }}" placeholder="Contoh: Perbaikan BAB 2 sesuai revisi dosen"
                            class="w-full rounded-md border-gray-300 text-sm">
                        @error('note') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="btn-merah">Simpan Versi Baru</button>
                </form>
            </div>
        @endif

        <div class="card-mkwk overflow-x-auto p-0">
            <table class="table-mkwk">
                <thead>
                    <tr>
                        <th>Versi</th>
                        <th>Nama Berkas</th>
                        <th>Ukuran</th>
                        <th>Catatan</th>
                        <th>Diunggah Oleh</th>
                        <th>Waktu</th>
                        <th>Unduh</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($versions as $ver)
                        <tr>
                            <td><span class="badge-pjbl">v{{ $ver->version_number }}</span></td>
                            <td>{{ $ver->original_name }}</td>
                            <td>{{ $ver->file_size ? number_format($ver->file_size / 1024, 1) . ' KB' : '-' }}</td>
                            <td>{{ $ver->note ?? '-' }}</td>
                            <td>{{ $ver->uploader->name ?? '-' }}</td>
                            <td>{{ $ver->created_at->format('d M Y H:i') }}</td>
                            <td>
                                <a href="{{ route('versions.download', $ver) }}" class="btn-putih">Unduh</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-gray-500 py-6">Belum ada riwayat versi tersimpan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $versions->links() }}</div>
    </div>
</x-app-layout>
