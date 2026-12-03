<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Pengajuan Dokumen (Proposal & Laporan Akhir)
            </h2>
            @if (auth()->user()->isMahasiswa() || auth()->user()->isAdmin())
                <a href="{{ route('submissions.create') }}"
                   class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700">
                    + Unggah Dokumen
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="p-4 rounded-lg bg-green-100 text-green-800 text-sm">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Filter & Pencarian --}}
            <form method="GET" action="{{ route('submissions.index') }}" class="bg-white p-4 rounded-lg shadow-sm grid grid-cols-1 md:grid-cols-4 gap-3">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul dokumen..."
                       class="border-gray-300 rounded-md text-sm">

                <select name="type" class="border-gray-300 rounded-md text-sm">
                    <option value="">Semua Jenis</option>
                    <option value="proposal" @selected(request('type') === 'proposal')>Proposal</option>
                    <option value="laporan_akhir" @selected(request('type') === 'laporan_akhir')>Laporan Akhir</option>
                </select>

                <select name="status" class="border-gray-300 rounded-md text-sm">
                    <option value="">Semua Status</option>
                    <option value="dikirim" @selected(request('status') === 'dikirim')>Dikirim</option>
                    <option value="direvisi" @selected(request('status') === 'direvisi')>Direvisi</option>
                    <option value="disetujui" @selected(request('status') === 'disetujui')>Disetujui</option>
                </select>

                <div class="flex gap-2">
                    <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-sm rounded-md hover:bg-gray-700">
                        Filter
                    </button>
                    <a href="{{ route('submissions.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 text-sm rounded-md hover:bg-gray-50">
                        Reset
                    </a>
                </div>
            </form>

            {{-- Daftar Dokumen --}}
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase">
                            <tr>
                                <th class="px-4 py-3">Judul</th>
                                <th class="px-4 py-3">Jenis</th>
                                <th class="px-4 py-3">Mahasiswa</th>
                                <th class="px-4 py-3">Dosen Pembimbing</th>
                                <th class="px-4 py-3">Versi</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Revisi</th>
                                <th class="px-4 py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($submissions as $item)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-gray-900">{{ $item->title }}</td>
                                    <td class="px-4 py-3">
                                        {{ $item->type === 'laporan_akhir' ? 'Laporan Akhir' : 'Proposal' }}
                                    </td>
                                    <td class="px-4 py-3">{{ $item->user->name ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ $item->dosen->name ?? '-' }}</td>
                                    <td class="px-4 py-3">v{{ $item->current_version }}</td>
                                    <td class="px-4 py-3">
                                        <span class="px-2.5 py-1 rounded-full text-xs font-medium
                                            @if ($item->status === 'disetujui') bg-green-100 text-green-800
                                            @elseif ($item->status === 'direvisi') bg-amber-100 text-amber-800
                                            @else bg-blue-100 text-blue-800 @endif">
                                            {{ ucfirst($item->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">{{ $item->revisions_count }}</td>
                                    <td class="px-4 py-3">
                                        <a href="{{ route('submissions.show', $item) }}" class="text-blue-600 hover:underline font-medium">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-6 text-center text-gray-500">
                                        Belum ada dokumen pengajuan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4">
                    {{ $submissions->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>