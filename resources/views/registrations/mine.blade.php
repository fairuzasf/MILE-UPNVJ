<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/fitur1.css') }}">

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Pendaftaran Saya</h2>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto px-4">
        @if (session('success'))
            <div class="f1-alert f1-alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="f1-alert f1-alert-error">{{ session('error') }}</div>
        @endif

        <div class="card-mkwk overflow-x-auto p-0">
            <table class="table-mkwk">
                <thead>
                    <tr>
                        <th class="p-3 text-left">Kegiatan</th>
                        <th class="p-3 text-left">Status</th>
                        <th class="p-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($registrations as $r)
                        <tr>
                            <td class="p-3">{{ $r->event->title }}</td>
                            <td class="p-3">
                                <span class="f1-status f1-status-{{ $r->status }}">{{ ucfirst($r->status) }}</span>
                                @if ($r->status === 'ditolak')
                                    <div class="f1-reject-reason">{{ $r->reject_reason }}</div>
                                @endif
                            </td>
                            <td class="p-3">
                                @if ($r->status === 'terdaftar')
                                    <form method="POST" action="{{ route('registrations.destroy', $r) }}" data-confirm="Batalkan pendaftaran ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button class="f1-link-danger">Batalkan</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="p-3 text-center f1-event-meta">Belum ada pendaftaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script src="{{ asset('js/fitur1.js') }}"></script>
</x-app-layout>