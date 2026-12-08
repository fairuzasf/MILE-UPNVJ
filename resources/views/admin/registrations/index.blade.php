<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">Peserta: {{ $event->title }}</h2>
            <a href="{{ route('admin.registrations.export', $event) }}" class="px-4 py-2 bg-green-600 text-white rounded text-sm">Ekspor CSV</a>
        </div>
    </x-slot>

    <div class="py-6 max-w-6xl mx-auto px-4">
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ $errors->first() }}</div>
        @endif

        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-3">Nama</th>
                        <th class="p-3">Email</th>
                        <th class="p-3">Verifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($registrations as $r)
                        <tr class="border-t">
                            <td class="p-3">{{ $r->user->name }}</td>
                            <td class="p-3">{{ $r->user->email }}</td>
                            <td class="p-3">
                                <form method="POST" action="{{ route('admin.registrations.update', $r) }}" class="flex flex-wrap items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="border-gray-300 rounded-md text-sm">
                                        @foreach (['terdaftar', 'diverifikasi', 'diterima', 'ditolak'] as $s)
                                            <option value="{{ $s }}" @selected($r->status === $s)>{{ ucfirst($s) }}</option>
                                        @endforeach
                                    </select>
                                    <input type="text" name="reject_reason" value="{{ $r->reject_reason }}"
                                           placeholder="Alasan (jika ditolak)" class="border-gray-300 rounded-md text-sm">
                                    <input type="hidden" name="attended" value="0">
                                    <label class="inline-flex items-center text-sm">
                                        <input type="checkbox" name="attended" value="1" class="rounded border-gray-300" @checked($r->attended)>
                                        <span class="ms-1">Hadir</span>
                                    </label>
                                    <button class="px-3 py-1 bg-indigo-600 text-white rounded text-sm">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="p-3" colspan="3">Belum ada pendaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $registrations->links() }}</div>
    </div>
</x-app-layout>