<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/fitur1.css') }}">

    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __('Kelola Kegiatan') }}
            </h2>

            <a href="{{ route('admin.events.create') }}" class="btn-merah">
                Tambah kegiatan
            </a>
        </div>
    </x-slot>

    <div class="w-full space-y-6 px-4 py-6 sm:px-6 lg:px-10">
        @if (session('success'))
            <div class="f1-alert f1-alert-success" role="status">
                {{ session('success') }}
            </div>
        @endif

        <div class="card-mkwk overflow-x-auto">
            <table class="f1-admin-table w-full text-left text-sm">
                <thead>
                    <tr>
                        <th scope="col" class="p-3">Kegiatan</th>
                        <th scope="col" class="p-3">Pendaftaran tutup</th>
                        <th scope="col" class="p-3">Pendaftar</th>
                        <th scope="col" class="p-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($events as $event)
                        <tr class="border-t">
                            <td class="p-3">{{ $event->title }}</td>
                            <td class="p-3">
                                {{ $event->registration_deadline->translatedFormat('d M Y H:i') }}
                            </td>
                            <td class="p-3">{{ $event->registrations_count }}/{{ $event->quota }}</td>
                            <td class="p-3">
                                <div class="flex flex-wrap items-center gap-3">
                                    <a href="{{ route('admin.registrations.index', $event) }}" class="f1-admin-link">
                                        Peserta
                                    </a>
                                    <a href="{{ route('admin.events.edit', $event) }}" class="f1-admin-link">
                                        Ubah
                                    </a>
                                    <form method="POST"
                                          action="{{ route('admin.events.destroy', $event) }}"
                                          onsubmit="return confirm('Hapus kegiatan ini beserta seluruh pendaftarnya?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="f1-link-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-3 text-center text-gray-500">
                                Belum ada kegiatan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $events->links() }}</div>
    </div>
</x-app-layout>