<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/fitur4.css') }}">
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Arsip Laporan PJBL</h2>
            <div class="flex gap-2">
                <a href="{{ route('archives.summary') }}" class="btn-putih">Ringkasan Statistik</a>
                @if(auth()->user()->isAdmin() || auth()->user()->isDosen())
                    <a href="{{ route('archives.create') }}" class="btn-merah">+ Tambah Arsip</a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="w-full px-4 sm:px-6 lg:px-10 py-8 space-y-6">
        @if(session('status'))
            <div class="p-4 rounded-lg bg-green-50 border border-green-200 text-green-800 text-sm">{{ session('status') }}</div>
        @endif

        <form method="GET" action="{{ route('archives.index') }}" class="card-mkwk flex flex-wrap gap-3 items-center">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul, penulis, deskripsi..."
                class="flex-1 min-w-[200px] rounded-md border-gray-300 text-sm">
            <select name="category" class="rounded-md border-gray-300 text-sm">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
            <select name="year" class="rounded-md border-gray-300 text-sm">
                <option value="">Semua Tahun</option>
                @foreach($years as $yr)
                    <option value="{{ $yr }}" @selected((string) request('year') === (string) $yr)>{{ $yr }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-merah">Filter</button>
            <a href="{{ route('archives.index') }}" class="btn-putih">Reset</a>
        </form>

        <div class="card-mkwk overflow-x-auto p-0">
            <table class="table-mkwk">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Tahun</th>
                        <th>Penulis / Kelompok</th>
                        <th>Unduhan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($archives as $arc)
                        <tr>
                            <td class="font-semibold">
                                {{ $arc->title }}
                                @unless($arc->is_published)
                                    <span class="badge-urgent ml-1">Draft</span>
                                @endunless
                            </td>
                            <td><span class="badge-kegiatan">{{ $arc->category ?? 'Umum' }}</span></td>
                            <td>{{ $arc->year }}</td>
                            <td>{{ $arc->author_name ?? ($arc->uploader->name ?? '-') }}</td>
                            <td>{{ $arc->download_count }}x</td>
                            <td>
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('archives.show', $arc) }}" class="btn-putih">Detail</a>
                                    <a href="{{ route('archives.download', $arc) }}" class="btn-merah">Unduh</a>
                                    @if(auth()->user()->isAdmin() || auth()->user()->isDosen())
                                        <a href="{{ route('archives.edit', $arc) }}" class="btn-putih">Ubah</a>
                                        <form method="POST" action="{{ route('archives.destroy', $arc) }}" data-confirm="Hapus arsip ini?">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn-putih">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-gray-500 py-6">Tidak ada arsip laporan ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $archives->links() }}</div>
    </div>
</x-app-layout>
