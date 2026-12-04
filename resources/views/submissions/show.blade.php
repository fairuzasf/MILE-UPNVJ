<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Dokumen: {{ $submission->title }}
            </h2>
            <a href="{{ route('submissions.index') }}"
               class="text-sm px-3 py-1.5 rounded border border-gray-300 text-gray-700 hover:bg-gray-50">
                Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="p-4 rounded bg-green-50 border border-green-200 text-green-800 text-sm">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Informasi Utama Dokumen --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-gray-500 block">Jenis Dokumen</span>
                        <span class="font-medium text-gray-900">{{ ucfirst(str_replace('_', ' ', $submission->type)) }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500 block">Status Saat Ini</span>
                        <span class="font-semibold text-indigo-700">{{ $submission->status }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500 block">Mahasiswa Pengaju</span>
                        <span class="font-medium text-gray-900">{{ $submission->user?->name ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500 block">Dosen Pembimbing</span>
                        <span class="font-medium text-gray-900">{{ $submission->dosen?->name ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500 block">Versi Aktif</span>
                        <span class="font-medium text-gray-900">v{{ $submission->current_version }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500 block">Tenggat Waktu</span>
                        <span class="font-medium text-gray-900">{{ $submission->deadline?->title ?? $submission->deadline?->name ?? '-' }}</span>
                    </div>
                </div>
            </div>

            {{-- Riwayat Versi Berkas --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-base text-gray-800 mb-3">Riwayat Versi Dokumen</h3>
                @if ($submission->versions->isEmpty())
                    <p class="text-sm text-gray-500">Belum ada versi berkas yang tercatat.</p>
                @else
                    <ul class="divide-y divide-gray-200 text-sm">
                        @foreach ($submission->versions as $version)
                            <li class="py-3 flex items-center justify-between gap-4">
                                <div>
                                    <span class="font-semibold text-gray-900">Versi {{ $version->version_number }}</span>
                                    <span class="text-gray-600">
                                        — {{ $version->original_name ?? $version->file_name ?? basename($version->file_path) }}
                                    </span>
                                    @if ($version->note ?? $version->revision_note)
                                        <p class="text-xs text-gray-500 mt-1">Catatan: {{ $version->note ?? $version->revision_note }}</p>
                                    @endif
                                </div>
                                <span class="text-xs text-gray-400">
                                    {{ $version->created_at?->format('d M Y H:i') }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            {{-- Riwayat Revisi & Catatan --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-base text-gray-800 mb-3">Riwayat Revisi</h3>
                @if ($submission->revisions->isEmpty())
                    <p class="text-sm text-gray-500">Belum ada catatan revisi untuk dokumen ini.</p>
                @else
                    <div class="space-y-3 text-sm">
                        @foreach ($submission->revisions as $revision)
                            <div class="p-3 rounded border border-gray-200">
                                <div class="flex items-center justify-between text-xs text-gray-500 mb-1">
                                    <span class="font-medium text-gray-700">{{ $revision->user?->name ?? 'Pengguna' }}</span>
                                    <span>{{ $revision->created_at?->format('d M Y H:i') }}</span>
                                </div>
                                <p class="text-gray-800">{{ $revision->note ?? $revision->comment ?? $revision->description ?? '-' }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>