<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Ubah Arsip Laporan PJBL</h2></x-slot>
    <div class="py-8 max-w-4xl mx-auto sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('archives.update', $archive) }}" enctype="multipart/form-data" class="card-mkwk space-y-4">
            @method('PUT')
            @include('archives._form', ['archive' => $archive])
            <div class="flex gap-2">
                <button type="submit" class="btn-merah">Simpan Perubahan</button>
                <a href="{{ route('archives.index') }}" class="btn-putih">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
