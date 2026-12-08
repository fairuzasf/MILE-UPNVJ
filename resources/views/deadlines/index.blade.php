<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/fitur2.css') }}">
    <div class="navbar-merah-putih py-4 px-6 mb-6 shadow">
        <div class="max-w-full mx-auto flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <div>
                <h1 class="text-xl font-bold">Jadwal & Deadline Kegiatan / PJBL</h1>
                <p class="text-xs text-red-100">Monitoring tenggat waktu luaran dan pengingat email otomatis</p>
            </div>
            <div>
                <a href="{{ route('announcements.index') }}" class="btn-putih !py-1.5 !px-3 !text-xs">
                    &larr; Lihat Pengumuman
                </a>
            </div>
        </div>
    </div>

    <div class="w-full px-4 sm:px-6 lg:px-10 space-y-6 pb-12">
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

        <!-- Form Tambah Deadline (Admin/Dosen) -->
        @if(auth()->user()->role !== 'mahasiswa')
        <div class="card-mkwk">
            <h2 class="text-lg font-bold mb-4">Tambah Deadline</h2>
            <form action="{{ route('deadlines.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                @csrf
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Nama Kegiatan / Tahapan PJBL</label>
                    <input type="text" name="title" value="{{ old('title') }}" required class="w-full rounded-lg border-gray-300 text-sm" placeholder="Contoh: Pengumpulan Proposal PJBL">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Jenis Luaran</label>
                    <select name="type" class="w-full rounded-lg border-gray-300 text-sm">
                        <option value="proposal" {{ old('type') === 'proposal' ? 'selected' : '' }}>Proposal PJBL</option>
                        <option value="laporan_akhir" {{ old('type') === 'laporan_akhir' ? 'selected' : '' }}>Laporan Akhir PJBL</option>
                        <option value="kegiatan" {{ old('type') === 'kegiatan' ? 'selected' : '' }}>Kegiatan MKWK</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Batas Waktu</label>
                    <input type="datetime-local" name="due_at" value="{{ old('due_at') }}" required class="w-full rounded-lg border-gray-300 text-sm">
                </div>
                <div class="md:col-span-4 flex justify-end">
                    <button type="submit" class="btn-merah">+ Simpan Deadline</button>
                </div>
            </form>
        </div>
        @endif

        <!-- Filter & Tabel Deadline -->
        <div class="card-mkwk">
            <form method="GET" action="{{ route('deadlines.index') }}" class="flex flex-col sm:flex-row gap-3 mb-5">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama deadline..." class="rounded-lg border-gray-300 text-sm sm:w-64">
                <select name="type" class="rounded-lg border-gray-300 text-sm">
                    <option value="all">Semua Jenis</option>
                    <option value="proposal" {{ request('type') === 'proposal' ? 'selected' : '' }}>Proposal PJBL</option>
                    <option value="laporan_akhir" {{ request('type') === 'laporan_akhir' ? 'selected' : '' }}>Laporan Akhir PJBL</option>
                    <option value="kegiatan" {{ request('type') === 'kegiatan' ? 'selected' : '' }}>Kegiatan MKWK</option>
                </select>
                <button type="submit" class="btn-putih">Filter</button>
            </form>

            <div class="overflow-x-auto">
                <table class="table-mkwk text-sm">
                    <thead>
                        <tr>
                            <th>Kegiatan / Tahapan</th>
                            <th>Jenis</th>
                            <th>Batas Waktu</th>
                            <th>Status</th>
                            @if(auth()->user()->role !== 'mahasiswa')
                                <th>Pengingat Email</th>
                                <th class="text-right">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($deadlines as $deadline)
                            @php
                                $isUrgent = $deadline->due_at->isFuture() && now()->diffInHours($deadline->due_at) <= 48;
                                $isPassed = $deadline->due_at->isPast();
                            @endphp
                            <tr>
                                <td class="font-bold text-gray-900">{{ $deadline->title }}</td>
                                <td>
                                    @if($deadline->type === 'proposal')
                                        <span class="badge-pjbl whitespace-nowrap">PROPOSAL PJBL</span>
                                    @elseif($deadline->type === 'laporan_akhir')
                                        <span class="badge-pjbl whitespace-nowrap">LAPORAN AKHIR</span>
                                    @else
                                        <span class="badge-kegiatan whitespace-nowrap">KEGIATAN</span>
                                    @endif
                                </td>
                                <td class="font-medium">
                                    {{ $deadline->due_at->translatedFormat('d M Y, H:i') }} WIB
                                </td>
                                <td>
                                    @if($isPassed)
                                        <span class="text-xs font-semibold text-gray-400 whitespace-nowrap">Terlewat</span>
                                    @elseif($isUrgent)
                                        <span class="badge-urgent whitespace-nowrap">Segera Berakhir ({{ $deadline->due_at->diffForHumans() }})</span>
                                    @else
                                        <span class="text-xs font-semibold text-green-700 whitespace-nowrap">Aktif ({{ $deadline->due_at->diffForHumans() }})</span>
                                    @endif
                                </td>
                                @if(auth()->user()->role !== 'mahasiswa')
                                    <td class="text-xs">
                                        @if($deadline->reminder_sent_at)
                                            <span class="text-green-700 font-semibold">Terkirim ({{ $deadline->reminder_sent_at->format('d/m H:i') }})</span>
                                        @elseif($isPassed)
                                            <span class="text-gray-400 font-medium">Terlewat</span>
                                        @else
                                            <span class="text-amber-600 font-medium">Terjadwal H-1 Otomatis</span>
                                        @endif
                                    </td>
                                    <td class="text-right">
                                        <div class="inline-flex items-center justify-end gap-2">
                                            @if(! $isPassed)
                                                <form action="{{ route('deadlines.remind', $deadline) }}" method="POST" onsubmit="return confirm('Kirim email pengingat sekarang ke mahasiswa yang belum mengumpulkan?')">
                                                    @csrf
                                                    <button type="submit" class="btn-merah !py-1 !px-2.5 !text-xs">Kirim Email</button>
                                                </form>
                                            @endif
                                            <form action="{{ route('deadlines.destroy', $deadline) }}" method="POST" onsubmit="return confirm('Hapus deadline ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-putih !py-1 !px-2.5 !text-xs">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->role !== 'mahasiswa' ? 6 : 4 }}" class="text-center py-6 text-gray-500">
                                    Belum ada jadwal deadline terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>