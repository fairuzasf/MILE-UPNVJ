<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Riwayat Versi Dokumen PJBL</h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <form method="GET" action="{{ route('versions.index') }}" class="card-mkwk flex flex-wrap gap-3 items-center">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul proposal/laporan..."
                class="flex-1 min-w-[220px] rounded-md border-gray-300 text-sm">
            <button type="submit" class="btn-merah">Cari</button>
            @if(request('q'))
                <a href="{{ route('versions.index') }}" class="btn-putih">Reset</a>
            @endif
        </form>

        <div class="card-mkwk overflow-x-auto p-0">
            <table class="table-mkwk">
                <thead>
                    <tr>
                        <th>Judul Dokumen</th>
                        <th>Jenis</th>
                        <th>Mahasiswa</th>
                        <th>Versi Terbaru</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($submissions as $sub)
                        <tr>
                            <td class="font-semibold">{{ $sub->title }}</td>
                            <td><span class="badge-kegiatan">{{ $sub->type }}</span></td>
                            <td>{{ $sub->user->name ?? '-' }}</td>
                            <td>
                                <span class="badge-pjbl">v{{ $sub->current_version }}</span>
                                <span class="text-xs text-gray-500">({{ $sub->versions_count }} total)</span>
                            </td>
                            <td>{{ ucfirst($sub->status) }}</td>
                            <td>
                                <a href="{{ route('versions.show', $sub) }}" class="btn-putih">Lihat Versi</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-gray-500 py-6">Belum ada dokumen pengajuan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $submissions->links() }}</div>
    </div>
</x-app-layout>
