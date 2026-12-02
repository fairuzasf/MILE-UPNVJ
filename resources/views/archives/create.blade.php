<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Arsip Laporan PJBL</h2></x-slot>
    <div class="py-8 max-w-4xl mx-auto sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('archives.store') }}" enctype="multipart/form-data" class="card-mkwk space-y-4">
            @include('archives._form')
            <div class="flex gap-2">
                <button type="submit" class="btn-merah">Simpan Arsip</button>
                <a href="{{ route('archives.index') }}" class="btn-putih">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
