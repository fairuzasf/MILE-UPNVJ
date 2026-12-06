<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Dokumen: {{ $submission->title }}</h2>
            <a href="{{ route('submissions.index') }}" class="btn-putih text-sm px-3 py-1.5 rounded border border-red-200 text-red-700 hover:bg-red-50">Kembali</a>
        </div>
    </x-slot>
    @php
        $authUser = auth()->user();
        $canRevise = $authUser && (
            $authUser->isAdmin()
            || ($authUser->isDosen() && (int) $submission->dosen_id === (int) $authUser->id)
        );
        $canUpdateStatus = $authUser && (
            $authUser->isAdmin()
            || ($authUser->isDosen() && (int) $submission->dosen_id === (int) $authUser->id)
        );
        [$badgeClass, $statusLabel] = match ($submission->status) {
            'disetujui' => ['bg-emerald-100 text-emerald-800 border-emerald-200', 'Disetujui'],
            'direvisi'  => ['bg-amber-100 text-amber-800 border-amber-200', 'Direvisi'],
            default     => ['bg-red-100 text-red-800 border-red-200', 'Dikirim'],
        };
    @endphp
    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="p-4 rounded-lg bg-red-50 border border-red-200 text-red-800 text-sm">
                    <ul class="list-disc list-inside text-xs space-y-0.5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            <div class="card-mkwk bg-white shadow-sm sm:rounded-lg border border-red-100 p-6 grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div><span class="text-gray-500 block">Jenis Dokumen</span><span class="badge-pjbl inline-flex mt-1 px-2.5 py-0.5 rounded-full text-xs font-medium">{{ $submission->type === 'laporan_akhir' ? 'Laporan Akhir' : 'Proposal' }}</span></div>
                <div><span class="text-gray-500 block mb-1">Status Saat Ini</span><span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $badgeClass }}">{{ $statusLabel }}</span></div>
                <div><span class="text-gray-500 block">Mahasiswa Pengaju</span><span class="font-medium text-gray-900">{{ $submission->user?->name ?? '-' }}</span></div>
                <div><span class="text-gray-500 block">Dosen Pembimbing</span><span class="font-medium text-gray-900">{{ $submission->dosen?->name ?? '-' }}</span></div>
                <div><span class="text-gray-500 block">Versi Aktif</span><span class="font-medium text-gray-900">v{{ $submission->current_version }}</span></div>
                <div><span class="text-gray-500 block">Tenggat Waktu</span><span class="font-medium text-gray-900">{{ $submission->deadline?->title ?? $submission->deadline?->judul ?? '-' }}</span></div>
            </div>
            <div class="card-mkwk bg-white shadow-sm sm:rounded-lg border border-red-100 p-6">
                <h3 class="font-semibold text-base text-gray-800 mb-3">Riwayat Versi Dokumen</h3>
                @forelse ($submission->versions as $version)
                    @php
                        $downloadUrl = \Illuminate\Support\Facades\Route::has('versions.download')
                            ? route('versions.download', $version)
                            : (\Illuminate\Support\Facades\Route::has('riwayat.download') ? route('riwayat.download', $version) : null);
                    @endphp
                    <div class="py-3 border-b last:border-b-0 border-gray-200 flex items-center justify-between gap-4 text-sm">
                        <div>
                            <span class="font-semibold text-gray-900">Versi {{ $version->version_number }}</span>
                            <span class="text-gray-600">— {{ $version->original_name ?? basename($version->file_path) }}</span>
                            @if (!empty($version->file_size))<span class="text-xs text-gray-400">({{ number_format($version->file_size / 1024, 1) }} KB)</span>@endif
                            @if (!empty($version->note))<p class="text-xs text-gray-500 mt-1">Catatan: {{ $version->note }}</p>@endif
                        </div>
                        <div class="flex items-center gap-3 shrink-0">
                            @if ($downloadUrl)<a href="{{ $downloadUrl }}" class="btn-putih px-2.5 py-1 rounded border border-red-200 text-xs font-medium text-red-700 hover:bg-red-50">Unduh</a>@endif
                            <span class="text-xs text-gray-400">{{ $version->created_at?->format('d M Y H:i') }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">Belum ada versi berkas yang tercatat.</p>
                @endforelse
            </div>
            <div class="card-mkwk bg-white shadow-sm sm:rounded-lg border border-red-100 p-6">
                <h3 class="font-semibold text-base text-gray-800 mb-3">Riwayat Revisi</h3>
                <div class="space-y-3 text-sm mb-6">
                    @forelse ($submission->revisions as $revision)
                        <div class="p-3.5 rounded-lg border border-gray-200 bg-gray-50/50 {{ $loop->first ? 'revisi-item-terbaru' : '' }}">
                            <div class="flex items-center justify-between gap-2 text-xs text-gray-500 mb-1.5">
                                <div class="flex items-center gap-2">
                                    <span class="font-semibold text-gray-800">{{ $revision->user?->name ?? 'Pengguna' }}</span>
                                    @if (!empty($revision->user?->role))<span class="badge-kegiatan px-1.5 py-0.5 rounded text-[11px] font-medium">{{ ucfirst($revision->user->role) }}</span>@endif
                                    @if (!empty($revision->version_number))<span class="text-gray-400">(v{{ $revision->version_number }})</span>@endif
                                </div>
                                <span class="shrink-0">{{ $revision->created_at?->format('d M Y H:i') }}</span>
                            </div>
                            <p class="text-gray-800 whitespace-pre-line">{{ $revision->body ?? '-' }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">Belum ada catatan revisi untuk dokumen ini.</p>
                    @endforelse
                </div>
                @if ($canRevise)
                    <form id="form-revisi" action="{{ route('submissions.revisions.store', $submission) }}" method="POST" class="pt-4 border-t border-gray-200 space-y-4">
                        @csrf
                        <h4 class="font-medium text-sm text-gray-800">Tambah Catatan Revisi</h4>
                        <div>
                            <label for="body" class="block text-sm font-medium text-gray-700 mb-1">Catatan Revisi <span class="text-red-500">*</span></label>
                            <textarea id="body" name="body" rows="4" required placeholder="Tuliskan catatan atau arahan revisi dokumen..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 text-sm">{{ old('body') }}</textarea>
                            @error('body')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        @if ($canUpdateStatus)
                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Perbarui Status Dokumen (Opsional)</label>
                                <select id="status" name="status" class="w-full md:w-72 rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 text-sm">
                                    <option value="">-- Biarkan Status Tetap ({{ $statusLabel }}) --</option>
                                    <option value="dikirim" @selected(old('status') === 'dikirim')>Dikirim</option>
                                    <option value="direvisi" @selected(old('status') === 'direvisi')>Direvisi</option>
                                    <option value="disetujui" @selected(old('status') === 'disetujui')>Disetujui</option>
                                </select>
                                @error('status')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                                <p id="status-hint" class="mt-1 text-xs text-gray-500"></p>
                            </div>
                        @endif
                        <div class="flex justify-end">
                            <button id="btn-submit-revisi" type="submit" class="btn-merah px-4 py-2 rounded-md bg-red-600 text-white text-sm font-medium hover:bg-red-700 transition">Kirim Catatan Revisi</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
    <link rel="stylesheet" href="{{ asset('css/fitur3.css') }}">
    <script src="{{ asset('js/fitur3.js') }}" defer></script>
</x-app-layout>