<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Kegiatan MKWK</h2>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto px-4">
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
        @endif

        <div class="grid gap-4">
            @forelse ($events as $event)
                <div class="bg-white shadow rounded p-4">
                    <h3 class="font-semibold">{{ $event->title }}</h3>

                    @if ($event->poster_path)
                        <img src="{{ asset('storage/'.$event->poster_path) }}" alt="Poster {{ $event->title }}" class="mt-2 h-40 rounded">
                        <a href="{{ asset('storage/'.$event->poster_path) }}" download class="text-sm text-indigo-600 underline">Unduh poster</a>
                    @endif

                    <p class="mt-2 text-sm text-gray-600">
                        Kuota: {{ $event->registrations_count }}/{{ $event->quota }} ·
                        Tutup: {{ $event->registration_deadline->translatedFormat('d F Y H:i') }}
                    </p>

                    <div class="mt-3">
                        @if ($myEventIds->contains($event->id))
                            <span class="text-green-700">Sudah terdaftar</span>
                        @elseif ($event->isOpen())
                            <form method="POST" action="{{ route('registrations.store', $event) }}">
                                @csrf
                                <x-primary-button>Daftar</x-primary-button>
                            </form>
                        @else
                            <span class="text-gray-500">Pendaftaran ditutup</span>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-gray-500">Belum ada kegiatan.</p>
            @endforelse
        </div>

        <div class="mt-4">{{ $events->links() }}</div>
    </div>
</x-app-layout>