@csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="md:col-span-2">
        <label class="block text-sm font-medium mb-1">Judul Arsip</label>
        <input type="text" name="title" value="{{ old('title', $archive->title ?? '') }}" class="w-full rounded-md border-gray-300 text-sm">
        @error('title') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Kategori / Mata Kuliah</label>
        <input type="text" name="category" value="{{ old('category', $archive->category ?? '') }}" placeholder="Contoh: Pendidikan Pancasila" class="w-full rounded-md border-gray-300 text-sm">
        @error('category') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Tahun</label>
        <input type="number" name="year" value="{{ old('year', $archive->year ?? date('Y')) }}" class="w-full rounded-md border-gray-300 text-sm">
        @error('year') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Nama Penulis / Kelompok</label>
        <input type="text" name="author_name" value="{{ old('author_name', $archive->author_name ?? '') }}" class="w-full rounded-md border-gray-300 text-sm">
        @error('author_name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Tautkan ke Laporan Akhir (Opsional)</label>
        <select name="submission_id" class="w-full rounded-md border-gray-300 text-sm">
            <option value="">-- Tidak ditautkan --</option>
            @foreach($submissions as $sub)
                <option value="{{ $sub->id }}" @selected((string) old('submission_id', $archive->submission_id ?? '') === (string) $sub->id)>
                    {{ $sub->title }}
                </option>
            @endforeach
        </select>
        @error('submission_id') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium mb-1">Deskripsi</label>
        <textarea name="description" rows="3" class="w-full rounded-md border-gray-300 text-sm">{{ old('description', $archive->description ?? '') }}</textarea>
        @error('description') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium mb-1">
            Berkas Laporan (PDF/DOC/DOCX/JPG/PNG, maks 5 MB) {{ isset($archive) ? '(kosongkan jika tidak diganti)' : '' }}
        </label>
        <input type="file" name="file" data-file-preview="archive-file-info" class="block w-full text-sm border border-gray-300 rounded-md p-2">
        <p id="archive-file-info"></p>
        @error('file') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div class="md:col-span-2 flex items-center gap-2">
        <input type="checkbox" id="is_published" name="is_published" value="1"
            @checked(old('is_published', $archive->is_published ?? true))>
        <label for="is_published" class="text-sm">Publikasikan agar dapat dilihat mahasiswa</label>
    </div>
</div>
