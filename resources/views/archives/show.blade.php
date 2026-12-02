<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $archive->title }}</h2>
            <a href="{{ route('archives.index') }}" class="btn-putih">Kembali</a>
        </div>
    </x-slot>
    <div class="py-8 max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-4">
        @if(session('status'))
            <div class="p-4 rounded-lg bg-green-50 border border-green-200 text-green-800 text-sm">{{ session('status') }}</div>
        @endif

        <div class="card-mkwk space-y-3 text-sm">
            <p><strong>Kategori:</strong> {{ $archive->category ?? '-' }} | <strong>Tahun:</strong> {{ $archive->year }}</p>
            <p><strong>Penulis / Kelompok:</strong> {{ $archive->author_name ?? '-' }}</p>
            <p><strong>Diunggah oleh:</strong> {{ $archive->uploader->name ?? '-' }}</p>
            <p><strong>Berkas:</strong> {{ $archive->original_name }} ({{ $archive->file_size ? number_format($archive->file_size / 1024, 1) . ' KB' : '-' }})</p>
            <p><strong>Total Unduhan:</strong> {{ $archive->download_count }}x</p>
            <p class="pt-2">{{ $archive->description ?? 'Tidak ada deskripsi.' }}</p>
            <div class="pt-3 flex gap-2">
                <a href="{{ route('archives.download', $archive) }}" class="btn-merah">Unduh Laporan</a>
                @if(auth()->user()->isAdmin() || auth()->user()->isDosen())
                    <a href="{{ route('archives.edit', $archive) }}" class="btn-putih">Ubah</a>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
