<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">Kelola Kegiatan</h2>
            <a href="{{ route('admin.events.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded text-sm">Tambah kegiatan</a>
        </div>
    </x-slot>

    <div class="py-6 max-w-6xl mx-auto px-4">
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif

        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-3">Kegiatan</th>
                        <th class="p-3">Pendaftaran tutup</th>
                        <th class="p-3">Pendaftar</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($events as $event)
                        <tr class="border-t">
                            <td class="p-3">{{ $event->title }}</td>
                            <td class="p-3">{{ $event->registration_deadline->translatedFormat('d M Y H:i') }}</td>
                            <td class="p-3">{{ $event->registrations_count }}/{{ $event->quota }}</td>
                            <td class="p-3 space-x-3">
                                <a href="{{ route('admin.registrations.index', $event) }}" class="text-indigo-600 underline">Peserta</a>
                                <a href="{{ route('admin.events.edit', $event) }}" class="text-indigo-600 underline">Ubah</a>
                                <form method="POST" action="{{ route('admin.events.destroy', $event) }}" class="inline"
                                      onsubmit="return confirm('Hapus kegiatan ini beserta seluruh pendaftarnya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600 underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="p-3" colspan="4">Belum ada kegiatan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $events->links() }}</div>
    </div>
</x-app-layout>