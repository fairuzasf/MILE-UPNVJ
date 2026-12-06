<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Unggah Dokumen Pengajuan</h2>
            <a href="{{ route('submissions.index') }}" class="btn-putih px-4 py-2 border border-red-200 text-red-700 text-sm font-medium rounded-lg hover:bg-red-50">
                Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if ($errors->any())
                <div class="mb-4 p-4 rounded-lg bg-red-100 border border-red-300 text-red-800 text-sm">
                    <p class="font-semibold mb-1">Periksa kembali isian formulir:</p>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('submissions.store') }}" enctype="multipart/form-data" class="card-mkwk bg-white p-6 rounded-lg shadow-sm border border-red-100 space-y-4">
                @csrf

                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Judul Dokumen *</label>
                    <input id="title" type="text" name="title" value="{{ old('title') }}" required class="w-full border-gray-300 focus:border-red-500 focus:ring-red-500 rounded-md text-sm">
                    @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Jenis Dokumen *</label>
                    <select id="type" name="type" required class="w-full border-gray-300 focus:border-red-500 focus:ring-red-500 rounded-md text-sm">
                        <option value="">-- Pilih Jenis Dokumen --</option>
                        <option value="proposal" @selected(old('type') === 'proposal')>Proposal</option>
                        <option value="laporan_akhir" @selected(old('type') === 'laporan_akhir')>Laporan Akhir</option>
                    </select>
                    @error('type') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="dosen_id" class="block text-sm font-medium text-gray-700 mb-1">Dosen Pembimbing *</label>
                    <select id="dosen_id" name="dosen_id" required class="w-full border-gray-300 focus:border-red-500 focus:ring-red-500 rounded-md text-sm">
                        <option value="">-- Pilih Dosen Pembimbing --</option>
                        @foreach ($dosens as $dosen)
                            <option value="{{ $dosen->id }}" @selected((string) old('dosen_id') === (string) $dosen->id)>{{ $dosen->name }}</option>
                        @endforeach
                    </select>
                    @error('dosen_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="deadline_id" class="block text-sm font-medium text-gray-700 mb-1">Deadline (Opsional)</label>
                    <select id="deadline_id" name="deadline_id" class="w-full border-gray-300 focus:border-red-500 focus:ring-red-500 rounded-md text-sm">
                        <option value="">-- Tanpa Deadline Khusus --</option>
                        @foreach ($deadlines as $deadline)
                            <option value="{{ $deadline->id }}" @selected((string) old('deadline_id') === (string) $deadline->id)>
                                {{ $deadline->title ?? $deadline->judul ?? ('Deadline #' . $deadline->id) }}
                            </option>
                        @endforeach
                    </select>
                    @error('deadline_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="document" class="block text-sm font-medium text-gray-700 mb-1">Berkas (PDF, DOC, DOCX — Maks. 5 MB) *</label>
                    <input id="document" type="file" name="document" accept=".pdf,.doc,.docx" required class="block w-full text-sm text-gray-700 border border-gray-300 rounded-md p-2 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-red-50 file:text-red-700 hover:file:bg-red-100">
                    @error('document') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="note" class="block text-sm font-medium text-gray-700 mb-1">Catatan (Opsional)</label>
                    <textarea id="note" name="note" rows="3" maxlength="1000" class="w-full border-gray-300 focus:border-red-500 focus:ring-red-500 rounded-md text-sm">{{ old('note') }}</textarea>
                    @error('note') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <a href="{{ route('submissions.index') }}" class="btn-putih px-4 py-2 border border-gray-300 text-gray-700 text-sm rounded-md hover:bg-gray-50">Batal</a>
                    <button type="submit" class="btn-merah px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700">Unggah Dokumen</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>