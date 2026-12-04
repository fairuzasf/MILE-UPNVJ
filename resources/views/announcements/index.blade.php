<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/fitur4.css') }}">

    <div class="navbar-merah-putih py-4 px-6 mb-6 shadow">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div>
                <h1 class="text-xl font-bold">Pengumuman MKWK</h1>
                <p class="text-xs text-red-100">Informasi terbaru kegiatan dan pelaksanaan PJBL</p>
                <div>
                <a href="{{ route('deadlines.index') }}" class="btn-putih !py-1.5 !px-3 !text-xs">
                    Lihat Jadwal Deadline &rarr;
                </a>
            </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 pb-12">
        @if (session('success'))
        <div class="alert-auto-hide bg-green-50 border border-green-300 text-green-800 px-4 py-3 rounded-lg text-sm">
            {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-lg text-sm">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Tambah Pengumuman (Khusus Admin/Dosen) -->
        @if(auth()->user()->role !== 'mahasiswa')
        <div class="card-mkwk">
            <h2 class="text-lg font-bold mb-4">Buat Pengumuman Baru</h2>
            <form action="{{ route('announcements.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium mb-1">Judul Pengumuman</label>
                        <input type="text" name="title" value="{{ old('title') }}" required class="w-full rounded-lg border-gray-300 text-sm" placeholder="Contoh: Batas Akhir Pengumpulan Proposal PJBL">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Terkait Kegiatan (Opsional)</label>
                        <select name="event_id" class="w-full rounded-lg border-gray-300 text-sm">
                            <option value="">-- Umum / Semua Kegiatan --</option>
                            @foreach($events as $event)
                                <option value="{{ $event->id }}" {{ old('event_id') == $event->id ? 'selected' : '' }}>
                                    {{ $event->title ?? $event->name ?? 'Event #' . $event->id }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Isi Pengumuman</label>
                    <textarea name="body" rows="3" required class="w-full rounded-lg border-gray-300 text-sm" placeholder="Tuliskan detail pengumuman...">{{ old('body') }}</textarea>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="btn-merah">+ Publikasikan Pengumuman</button>
                </div>
            </form>
        </div>
        @endif

        <!-- Daftar Pengumuman -->
        <div class="space-y-4">
            @forelse ($announcements as $item)
                <div class="card-pengumuman flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                    <div class="space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2">
                            @if($item->event)
                                <span class="badge-pjbl">{{ $item->event->title ?? $item->event->name ?? 'Kegiatan' }}</span>
                            @else
                                <span class="badge-kegiatan">INFO UMUM</span>
                            @endif
                            <span class="text-xs text-gray-500">
                                Oleh <strong>{{ $item->author->name ?? 'Admin' }}</strong> • {{ $item->created_at->diffForHumans() }}
                            </span>
                        </div>
                        <h3 class="text-base font-bold text-gray-900">{{ $item->title }}</h3>
                        <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-line">{{ $item->body }}</p>
                    </div>

                    @if(auth()->user()->role !== 'mahasiswa')
                    <form action="{{ route('announcements.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus pengumuman ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-putih !py-1 !px-3 !text-xs shrink-0">Hapus</button>
                    </form>
                    @endif
                </div>
            @empty
                <div class="card-pengumuman text-center text-sm text-gray-500 py-8">
                    Belum ada pengumuman yang dipublikasikan.
                </div>
            @endforelse
            @if(method_exists($announcements, 'links'))
                <div class="pt-2">
                    {{ $announcements->links() }}
                </div>
            @endif
        </div>
    </div>
    <script src="{{ asset('js/fitur4.js') }}"></script>
</x-app-layout>