<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/fitur5.css') }}">
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ auth()->user()->isAdmin() ? __('Verifikasi Pengajuan Izin Mahasiswa') : __('Pengajuan Izin Wawancara & Kegiatan Lapangan (Auto-Scan PDF)') }}
            </h2>
    </x-slot>

    <div class="py-8">
        <div class="w-full px-4 sm:px-6 lg:px-10 space-y-6">

            {{-- Notifikasi Sukses / Error --}}
            @if (session('success'))
                <div style="background-color: #f0fdf4; border: 1px solid #86efac; color: #166534;"
                    class="p-4 rounded-xl text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div style="background-color: #fef2f2; border: 1px solid #fca5a5; color: #dc2626;"
                    class="p-4 rounded-xl text-sm font-medium">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li style="color: #dc2626;">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Card Utama Upload Files (Hanya Tampil untuk Mahasiswa / Non-Admin) --}}
            @if (!auth()->user()->isAdmin())
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    
                    {{-- Header Card --}}
                    <div class="px-6 py-5 border-b border-gray-200 flex items-center gap-4">
                        <div class="flex items-center justify-center text-gray-700 shrink-0">
                            <svg style="width: 28px; height: 28px;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V8m0 0l-3 3m3-3l3 3M20 16.58A5 5 0 0018 7h-1.26A8 8 0 104 15.25" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Upload Surat Pengantar Izin</h3>
                            <p class="text-sm text-gray-500">
                                Unggah file surat izin PDF. Dokumen akan dipindai otomatis dan berstatus <strong>Menunggu</strong> hingga disetujui oleh Admin.
                            </p>
                        </div>
                    </div>

                    {{-- Body Form --}}
                    <form action="{{ route('izin.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
                        @csrf

                        {{-- Input Detail Kegiatan --}}
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Judul / Lokasi Kegiatan</label>
                                <input type="text" name="judul_kegiatan" value="{{ old('judul_kegiatan') }}" required placeholder="Contoh: Wawancara UMKM Depok"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:border-blue-600 focus:outline-none">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Izin</label>
                                <select name="jenis_izin" required
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:border-blue-600 focus:outline-none">
                                    <option value="wawancara" {{ old('jenis_izin') === 'wawancara' ? 'selected' : '' }}>Izin Wawancara</option>
                                    <option value="observasi_lapangan" {{ old('jenis_izin') === 'observasi_lapangan' ? 'selected' : '' }}>Kebutuhan / Observasi Lapangan</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pelaksanaan</label>
                                <input type="date" name="tanggal_kegiatan" value="{{ old('tanggal_kegiatan') }}" required
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:border-blue-600 focus:outline-none">
                            </div>
                        </div>

                        {{-- Area Drag & Drop PDF --}}
                        <div id="drop-zone"
                            class="border-2 border-dashed border-gray-300 rounded-2xl p-8 text-center transition-colors hover:border-blue-500 bg-white cursor-pointer">
                            
                            <input type="file" id="file_pdf" name="file_pdf" accept="application/pdf" required class="hidden">

                            <div class="flex flex-col items-center justify-center space-y-3">
                                <div class="text-gray-700">
                                    <svg class="w-9 h-9 mx-auto" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-base font-semibold text-gray-900">Choose a file or drag &amp; drop it here</p>
                                    <p class="text-xs text-gray-400 mt-1">Format PDF saja, maksimal ukuran 5MB</p>
                                </div>

                                <div class="pt-2">
                                    <button type="button" id="browse-btn"
                                        style="background-color: #ffffff; color: #374151; border: 1px solid #d1d5db;"
                                        class="px-5 py-2 rounded-lg text-sm font-medium shadow-sm hover:bg-gray-50 transition">
                                        Browse File
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Preview File PDF Terpilih --}}
                        <div id="file-preview-card" class="hidden rounded-xl bg-slate-100 p-4 flex items-center justify-between border border-slate-200">
                            <div class="flex items-center gap-3 overflow-hidden">
                                <div class="relative w-10 h-11 bg-white border border-gray-300 rounded-md flex items-center justify-center shrink-0">
                                    <span style="background-color: #dc2626; color: #ffffff;"
                                        class="text-[10px] font-bold px-1.5 py-0.5 rounded">
                                        PDF
                                    </span>
                                </div>
                                <div class="truncate">
                                    <p id="preview-file-name" class="text-sm font-semibold text-gray-900 truncate">dokumen.pdf</p>
                                    <p id="preview-file-size" class="text-xs text-gray-500 mt-0.5">0 KB • Siap dipindai</p>
                                </div>
                            </div>

                            <button type="button" id="remove-file-btn" title="Hapus file"
                                class="text-gray-500 hover:text-red-600 p-1 rounded-full transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </button>
                        </div>

                        {{-- Tombol Submit Upload & Scan --}}
                        <div class="pt-2 flex justify-end">
                            <button type="submit"
                                style="background-color: #2563eb; color: #ffffff;"
                                class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl text-sm font-semibold shadow-sm hover:opacity-90 transition cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Upload &amp; Scan Dokumen</span>
                            </button>
                        </div>
                    </form>
                </div>
            @endif

            {{-- Tabel Riwayat & Verifikasi Pengajuan Izin --}}
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 overflow-x-auto">
                <h3 class="text-base font-semibold text-gray-900 mb-4">
                    {{ auth()->user()->isAdmin() ? 'Daftar Semua Pengajuan Izin Mahasiswa' : 'Riwayat & Hasil Pemindaian Pengajuan Izin' }}
                </h3>

                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead style="background-color: #8D193C;">
                        <tr>
                            @if (auth()->user()->isAdmin())
                                <th class="px-4 py-3 text-left font-medium" style="color: #ffffff;">Pengaju (Mahasiswa)</th>
                            @endif
                            <th class="px-4 py-3 text-left font-medium" style="color: #ffffff;">Kegiatan</th>
                            <th class="px-4 py-3 text-left font-medium" style="color: #ffffff;">Jenis</th>
                            <th class="px-4 py-3 text-left font-medium" style="color: #ffffff;">Skor Scan</th>
                            <th class="px-4 py-3 text-left font-medium" style="color: #ffffff;">Status</th>
                            <th class="px-4 py-3 text-left font-medium" style="color: #ffffff;">Diverifikasi Oleh</th>
                            <th class="px-4 py-3 text-left font-medium" style="color: #ffffff;">Hasil Analisis &amp; Catatan</th>
                            <th class="px-4 py-3 text-left font-medium" style="color: #ffffff;">Dokumen &amp; Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($pengajuans as $item)
                            <tr class="hover:bg-gray-50">
                                {{-- Identitas Mahasiswa (Khusus Tampilan Admin) --}}
                                @if (auth()->user()->isAdmin())
                                    <td class="px-4 py-3">
                                        <div class="font-semibold text-gray-900">{{ $item->user->name ?? 'User Terhapus' }}</div>
                                        <div class="text-xs text-gray-500">{{ $item->user->email ?? '-' }}</div>
                                    </td>
                                @endif

                                <td class="px-4 py-3">
                                    <div class="font-semibold text-gray-900">{{ $item->judul_kegiatan }}</div>
                                    <div class="text-xs text-gray-500">{{ $item->tanggal_kegiatan->format('d M Y') }}</div>
                                </td>

                                <td class="px-4 py-3 capitalize">{{ str_replace('_', ' ', $item->jenis_izin) }}</td>

                                <td class="px-4 py-3 font-bold text-gray-900">{{ $item->skor_kelayakan }}%</td>

                                {{-- Status: Menunggu / Disetujui / Ditolak --}}
                                <td class="px-4 py-3">
                                    @if ($item->status === 'disetujui')
                                        <span style="background-color: #dcfce7; color: #166534;"
                                            class="px-2.5 py-1 text-xs font-semibold rounded-full">
                                            Disetujui
                                        </span>
                                    @elseif ($item->status === 'ditolak')
                                        <span style="background-color: #fee2e2; color: #991b1b;"
                                            class="px-2.5 py-1 text-xs font-semibold rounded-full">
                                            Ditolak
                                        </span>
                                    @else
                                        <span style="background-color: #fef9c3; color: #854d0e;"
                                            class="px-2.5 py-1 text-xs font-semibold rounded-full">
                                            Menunggu
                                        </span>
                                    @endif
                                </td>

                                {{-- Nama Admin yang Menyetujui / Menolak --}}
                                <td class="px-4 py-3 text-xs text-gray-700">
                                    @if ($item->approver)
                                        <div class="font-semibold text-gray-900">{{ $item->approver->name }}</div>
                                        <div class="text-gray-400">{{ $item->updated_at->format('d M Y H:i') }}</div>
                                    @else
                                        <span class="text-gray-400 italic">Belum diverifikasi</span>
                                    @endif
                                </td>

                                {{-- Hasil Analisis PDF + Catatan Admin --}}
                                <td class="px-4 py-3 text-gray-700 max-w-xs space-y-1">
                                    <div class="text-xs">{{ $item->catatan_scan }}</div>
                                    @if ($item->catatan_admin)
                                        <div style="background-color: #f8fafc; border-left: 3px solid #2563eb;"
                                            class="px-2 py-1 text-xs text-gray-800 rounded-r">
                                            <strong>Catatan Admin:</strong> {{ $item->catatan_admin }}
                                        </div>
                                    @endif
                                </td>

                                {{-- Dokumen & Aksi --}}
                                <td class="px-4 py-3 whitespace-nowrap space-y-2">
                                    <div class="flex items-center gap-3">
                                        {{-- Rute Unduh / Lihat PDF Privat yang Dijaga Otorisasi --}}
                                        <a href="{{ route('izin.download', $item->id) }}" target="_blank"
                                            style="color: #2563eb;" class="hover:underline font-medium">
                                            Lihat PDF
                                        </a>

                                        {{-- Tombol Hapus (Admin atau Mahasiswa jika status belum disetujui) --}}
                                        @if (auth()->user()->isAdmin() || $item->status !== 'disetujui')
                                            <span class="text-gray-300">|</span>
                                            <form action="{{ route('izin.destroy', $item->id) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus data pengajuan izin ini?');"
                                                class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    style="color: #dc2626;"
                                                    class="inline-flex items-center gap-1 hover:underline font-medium cursor-pointer">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                    <span>Hapus</span>
                                                </button>
                                            </form>
                                        @endif
                                    </div>

                                    {{-- Form Verifikasi Khusus Admin --}}
                                    @if (auth()->user()->isAdmin())
                                        <form action="{{ route('izin.verifikasi', $item->id) }}" method="POST" class="flex flex-col gap-1.5 pt-1">
                                            @csrf
                                            @method('PATCH')
                                            <input type="text" name="catatan_admin" value="{{ $item->catatan_admin }}"
                                                placeholder="Catatan admin (opsional)..."
                                                class="text-xs rounded-lg border border-gray-300 px-2.5 py-1 w-48 focus:border-blue-600 focus:outline-none">
                                            <div class="flex items-center gap-2">
                                                <button type="submit" name="status" value="disetujui"
                                                    style="background-color: #16a34a; color: #ffffff; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 600; border: none; cursor: pointer;">
                                                    Setujui
                                                </button>
                                                <button type="submit" name="status" value="ditolak"
                                                    style="background-color: #dc2626; color: #ffffff; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 600; border: none; cursor: pointer;">
                                                    Tolak
                                                </button>
                                            </div>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->isAdmin() ? 8 : 7 }}" class="px-4 py-6 text-center text-gray-500">
                                    Belum ada pengajuan izin yang diunggah.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- Navigasi Pagination --}}
                <div class="mt-4">
                    {{ $pengajuans->links() }}
                </div>
            </div>

        </div>
    </div>

    {{-- Script Interaksi Drag & Drop + Preview File PDF (Hanya dimuat untuk Mahasiswa) --}}
    @if (!auth()->user()->isAdmin())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const dropZone = document.getElementById('drop-zone');
                const fileInput = document.getElementById('file_pdf');
                const browseBtn = document.getElementById('browse-btn');
                const previewCard = document.getElementById('file-preview-card');
                const previewName = document.getElementById('preview-file-name');
                const previewSize = document.getElementById('preview-file-size');
                const removeBtn = document.getElementById('remove-file-btn');

                browseBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    fileInput.click();
                });

                dropZone.addEventListener('click', function () {
                    fileInput.click();
                });

                dropZone.addEventListener('dragover', function (e) {
                    e.preventDefault();
                    dropZone.style.borderColor = '#2563eb';
                    dropZone.style.backgroundColor = '#eff6ff';
                });

                dropZone.addEventListener('dragleave', function () {
                    dropZone.style.borderColor = '#d1d5db';
                    dropZone.style.backgroundColor = '#ffffff';
                });

                dropZone.addEventListener('drop', function (e) {
                    e.preventDefault();
                    dropZone.style.borderColor = '#d1d5db';
                    dropZone.style.backgroundColor = '#ffffff';

                    if (e.dataTransfer.files.length > 0) {
                        const droppedFile = e.dataTransfer.files[0];
                        if (droppedFile.type !== 'application/pdf') {
                            alert('Harap unggah file dengan format PDF saja.');
                            return;
                        }
                        fileInput.files = e.dataTransfer.files;
                        tampilkanPreview(droppedFile);
                    }
                });

                fileInput.addEventListener('change', function () {
                    if (this.files.length > 0) {
                        tampilkanPreview(this.files[0]);
                    }
                });

                removeBtn.addEventListener('click', function () {
                    fileInput.value = '';
                    previewCard.classList.add('hidden');
                });

                function tampilkanPreview(file) {
                    const ukuranKB = (file.size / 1024).toFixed(1);
                    previewName.textContent = file.name;
                    previewSize.textContent = ukuranKB + ' KB • Siap diunggah & dipindai';
                    previewCard.classList.remove('hidden');
                }
            });
        </script>
    @endif
</x-app-layout>