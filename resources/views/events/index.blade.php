<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/fitur1.css') }}">

    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Kegiatan MKWK</h2>
    </x-slot>

    <div class="w-full space-y-6 px-4 py-6 sm:px-6 lg:px-10">
        @if (session('success'))
            <div class="f1-alert f1-alert-success" role="status">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="f1-alert f1-alert-error" role="alert">{{ session('error') }}</div>
        @endif

        <div class="f1-event-grid">
            @forelse ($events as $event)
                @php
                    $percent = $event->quota > 0
                        ? min(100, round($event->registrations_count / $event->quota * 100))
                        : 0;
                @endphp

                <div class="f1-event-card">
                    @if ($event->poster_path)
                        <img class="f1-event-poster"
                             src="{{ asset('storage/' . $event->poster_path) }}"
                             alt="Poster {{ $event->title }}">
                    @endif

                    <div class="f1-event-body">
                        <h3 class="f1-event-title">{{ $event->title }}</h3>
                        <p class="f1-event-meta">
                            Tutup: {{ $event->registration_deadline->translatedFormat('d F Y H:i') }}
                        </p>

                        <div class="f1-quota" aria-hidden="true">
                            <div class="f1-quota-bar {{ $percent >= 100 ? 'is-full' : '' }}"
                                 style="width: {{ $percent }}%"></div>
                        </div>
                        <p class="f1-event-meta">Kuota {{ $event->registrations_count }}/{{ $event->quota }}</p>

                        <div class="mt-auto pt-1">
                            @if ($myEventIds->contains($event->id))
                                <span class="f1-status f1-status-diterima">Sudah terdaftar</span>
                            @elseif ($event->isOpen())
                                <form method="POST" action="{{ route('registrations.store', $event) }}">
                                    @csrf
                                    <button type="submit" class="btn-merah">Daftar</button>
                                </form>
                            @else
                                <span class="f1-status f1-status-terdaftar">Pendaftaran ditutup</span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <p class="f1-event-meta">Belum ada kegiatan.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>