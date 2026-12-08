<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/fitur3.css') }}">
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pengajuan Dokumen (Proposal & Laporan Akhir)</h2>
            @if (auth()->user()->isMahasiswa() || auth()->user()->isAdmin())
                <a href="{{ route('submissions.create') }}" class="btn-merah px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700">+ Unggah Dokumen</a>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="w-full px-4 sm:px-6 lg:px-10 space-y-6">
            @if (session('status'))
                <div class="p-4 rounded-lg bg-emerald-100 text-emerald-800 text-sm">{{ session('status') }}</div>
            @endif

            <form method="GET" action="{{ route('submissions.index') }}" class="card-mkwk bg-white p-4 rounded-lg shadow-sm border border-red-100 grid grid-cols-1 md:grid-cols-4 gap-3">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul dokumen..." class="border-gray-300 focus:border-red-500 focus:ring-red-500 rounded-md text-sm">
                <select name="type" class="border-gray-300 focus:border-red-500 focus:ring-red-500 rounded-md text-sm">
                    <option value="">Semua Jenis</option>
                    <option value="proposal" @selected(request('type') === 'proposal')>Proposal</option>
                    <option value="laporan_akhir" @selected(request('type') === 'laporan_akhir')>Laporan Akhir</option>
                </select>
                <select name="status" class="border-gray-300 focus:border-red-500 focus:ring-red-500 rounded-md text-sm">
                    <option value="">Semua Status</option>
                    <option value="dikirim" @selected(request('status') === 'dikirim')>Dikirim</option>
                    <option value="direvisi" @selected(request('status') === 'direvisi')>Direvisi</option>
                    <option value="disetujui" @selected(request('status') === 'disetujui')>Disetujui</option>
                </select>
                <div class="flex gap-2">
                    <button type="submit" class="btn-merah px-4 py-2 bg-red-600 text-white text-sm rounded-md hover:bg-red-700">Filter</button>
                    <a href="{{ route('submissions.index') }}" class="btn-putih px-4 py-2 border border-red-200 text-red-700 text-sm rounded-md hover:bg-red-50">Reset</a>
                </div>
            </form>

            <div class="table-mkwk card-mkwk bg-white shadow-sm rounded-lg border border-red-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-red-50 text-left text-xs font-medium text-red-900 uppercase">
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
                                @php
                                    [$badge, $labelStatus] = match ($item->status) {
                                        'disetujui' => ['bg-emerald-100 text-emerald-800', 'Disetujui'],
                                        'direvisi'  => ['bg-amber-100 text-amber-800', 'Direvisi'],
                                        default     => ['bg-red-100 text-red-800', 'Dikirim'],
                                    };
                                    $typeBadge = $item->type === 'laporan_akhir' ? 'badge-pjbl' : 'badge-kegiatan';
                                @endphp
                                <tr>
                                    <td class="px-4 py-3 font-medium text-gray-900">{{ $item->title }}</td>
                                    <td class="px-4 py-3">
                                        <span class="{{ $typeBadge }} px-2 py-0.5 rounded-full text-xs font-medium">
                                            {{ $item->type === 'laporan_akhir' ? 'Laporan Akhir' : 'Proposal' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">{{ $item->user->name ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ $item->dosen->name ?? '-' }}</td>
                                    <td class="px-4 py-3">v{{ $item->current_version }}</td>
                                    <td class="px-4 py-3">
                                        <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $badge }}">{{ $labelStatus }}</span>
                                    </td>
                                    <td class="px-4 py-3">{{ $item->revisions_count }}</td>
                                    <td class="px-4 py-3">
                                        <a href="{{ route('submissions.show', $item) }}" class="text-red-600 hover:underline font-medium">Detail</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-6 text-center text-gray-500">Belum ada dokumen pengajuan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4">{{ $submissions->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
