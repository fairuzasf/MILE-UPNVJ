<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/fitur1.css') }}">

    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Pendaftaran Saya</h2>
    </x-slot>

    <div class="w-full space-y-6 px-4 py-6 sm:px-6 lg:px-10">
        @if (session('success'))
            <div class="f1-alert f1-alert-success" role="status">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="f1-alert f1-alert-error" role="alert">{{ session('error') }}</div>
        @endif

        <div class="card-mkwk overflow-x-auto">
            <table class="table-mkwk w-full text-left text-sm">
                <thead>
                    <tr>
                        <th scope="col">Kegiatan</th>
                        <th scope="col">Status</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($registrations as $r)
                        <tr>
                            <td>{{ $r->event->title }}</td>
                            <td>
                                <span class="f1-status f1-status-{{ $r->status }}">
                                    {{ ucfirst($r->status) }}
                                </span>
                                @if ($r->status === 'ditolak')
                                    <p class="f1-reject-reason">{{ $r->reject_reason }}</p>
                                @endif
                            </td>
                            <td>
                                @if ($r->status === 'terdaftar')
                                    <form method="POST"
                                          action="{{ route('registrations.destroy', $r) }}"
                                          data-confirm="Batalkan pendaftaran ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="f1-link-danger">Batalkan</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="f1-event-meta text-center">Belum ada pendaftaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script src="{{ asset('js/fitur1.js') }}"></script>
</x-app-layout>