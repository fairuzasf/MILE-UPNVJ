<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
            <br>
            
            {{-- Kotak Tambahan Baru untuk Pintasan Pengajuan Izin --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Pengajuan Izin Wawancara &amp; Lapangan</h3>
                    <p class="text-sm text-gray-600 mt-1">Unggah surat pengantar izin format PDF untuk dipindai otomatis oleh sistem.</p>
                </div>

                <a href="{{ route('izin.index') }}"
                    style="background-color: #2563eb; color: #ffffff;"
                    class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg text-sm font-semibold shadow-sm hover:opacity-90 transition shrink-0">
                    Buka Pengajuan Izin &rarr;
                </a>
            </div>
            
        </div>
    </div>
</x-app-layout>
