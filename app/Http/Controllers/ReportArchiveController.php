<?php

namespace App\Http\Controllers;

use App\Models\ReportArchive;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportArchiveController extends Controller
{
    /**
     * Tampilkan daftar arsip laporan PJBL dengan pencarian dan filter.
     */
    public function index(Request $request): View
    {
        $query = ReportArchive::with(['uploader', 'submission'])->latest();

        if ($request->user()->isMahasiswa()) {
            $query->published();
        }

        if ($search = $request->string('q')->trim()->value()) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('author_name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($category = $request->string('category')->trim()->value()) {
            $query->where('category', $category);
        }

        if ($year = $request->integer('year')) {
            $query->where('year', $year);
        }

        $archives = $query->paginate(10)->withQueryString();
        $categories = ReportArchive::query()->whereNotNull('category')->distinct()->orderBy('category')->pluck('category');
        $years = ReportArchive::query()->distinct()->orderByDesc('year')->pluck('year');

        return view('archives.index', compact('archives', 'categories', 'years'));
    }

    /**
     * Tampilkan ringkasan statistik arsip menggunakan agregat Eloquent.
     */
    public function summary(): View
    {
        $base = ReportArchive::query();

        $stats = [
            'total_archives'     => (clone $base)->count(),
            'published_archives' => (clone $base)->where('is_published', true)->count(),
            'total_downloads'    => (clone $base)->sum('download_count'),
            'avg_file_size'      => (clone $base)->avg('file_size') ?? 0,
            'min_file_size'      => (clone $base)->min('file_size') ?? 0,
            'max_file_size'      => (clone $base)->max('file_size') ?? 0,
            'min_year'           => (clone $base)->min('year'),
            'max_year'           => (clone $base)->max('year'),
        ];

        $perYear = ReportArchive::selectRaw('year, COUNT(*) as total, SUM(download_count) as downloads')
            ->groupBy('year')
            ->orderByDesc('year')
            ->get();

        return view('archives.summary', compact('stats', 'perYear'));
    }

    /**
     * Tampilkan form tambah arsip laporan baru.
     */
    public function create(Request $request): View
    {
        $this->ensureStaff($request->user());
        $submissions = Submission::where('type', 'laporan_akhir')->orderBy('title')->get();

        return view('archives.create', compact('submissions'));
    }

    /**
     * Simpan arsip laporan baru ke database dan storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->ensureStaff($request->user());
        $validated = $this->validateArchive($request);

        $file = $request->file('file');
        $path = $file->store('report_archives', 'local');

        ReportArchive::create([
            'title'         => $validated['title'],
            'description'   => $validated['description'] ?? null,
            'category'      => $validated['category'] ?? null,
            'year'          => $validated['year'],
            'author_name'   => $validated['author_name'] ?? null,
            'submission_id' => $validated['submission_id'] ?? null,
            'file_path'     => $path,
            'original_name' => $file->getClientOriginalName(),
            'file_size'     => $file->getSize(),
            'is_published'  => $request->boolean('is_published'),
            'uploaded_by'   => $request->user()->id,
        ]);

        return redirect()->route('archives.index')->with('status', 'Arsip laporan PJBL berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail satu arsip laporan.
     */
    public function show(Request $request, ReportArchive $archive): View
    {
        $this->authorizeView($request->user(), $archive);
        $archive->load(['uploader', 'submission']);

        return view('archives.show', compact('archive'));
    }

    /**
     * Tampilkan form ubah arsip laporan.
     */
    public function edit(Request $request, ReportArchive $archive): View
    {
        $this->ensureStaff($request->user());
        $submissions = Submission::where('type', 'laporan_akhir')->orderBy('title')->get();

        return view('archives.edit', compact('archive', 'submissions'));
    }

    /**
     * Perbarui metadata dan opsional berkas arsip laporan.
     */
    public function update(Request $request, ReportArchive $archive): RedirectResponse
    {
        $this->ensureStaff($request->user());
        $validated = $this->validateArchive($request, $archive);

        $data = [
            'title'         => $validated['title'],
            'description'   => $validated['description'] ?? null,
            'category'      => $validated['category'] ?? null,
            'year'          => $validated['year'],
            'author_name'   => $validated['author_name'] ?? null,
            'submission_id' => $validated['submission_id'] ?? null,
            'is_published'  => $request->boolean('is_published'),
        ];

        if ($request->hasFile('file')) {
            $this->deleteStoredFile($archive->file_path);
            $file = $request->file('file');
            $data['file_path'] = $file->store('report_archives', 'local');
            $data['original_name'] = $file->getClientOriginalName();
            $data['file_size'] = $file->getSize();
        }

        $archive->update($data);

        return redirect()->route('archives.show', $archive)->with('status', 'Data arsip berhasil diperbarui.');
    }

    /**
     * Hapus arsip beserta berkas fisiknya dari storage.
     */
    public function destroy(Request $request, ReportArchive $archive): RedirectResponse
    {
        $this->ensureStaff($request->user());
        $this->deleteStoredFile($archive->file_path);
        $archive->delete();

        return redirect()->route('archives.index')->with('status', 'Arsip laporan berhasil dihapus.');
    }

    /**
     * Unduh berkas arsip dan catat jumlah unduhan.
     */
    public function download(Request $request, ReportArchive $archive): StreamedResponse
    {
        $this->authorizeView($request->user(), $archive);

        if (!Storage::disk('local')->exists($archive->file_path)) {
            abort(404, 'Berkas arsip tidak ditemukan.');
        }

        $archive->increment('download_count');

        return Storage::disk('local')->download($archive->file_path, $archive->original_name);
    }

    private function validateArchive(Request $request, ?ReportArchive $archive = null): array
    {
        $titleRule = Rule::unique('report_archives', 'title');
        if ($archive !== null) {
            $titleRule->ignore($archive->id);
        }

        $fileRequirement = $archive === null ? 'required' : 'nullable';

        return $request->validate([
            'title'         => ['required', 'string', 'max:255', $titleRule],
            'description'   => ['nullable', 'string'],
            'category'      => ['nullable', 'string', 'max:100'],
            'year'          => ['required', 'integer', 'min:2020', 'max:' . ((int) date('Y') + 1)],
            'author_name'   => ['nullable', 'string', 'max:255'],
            'submission_id' => ['nullable', 'exists:submissions,id'],
            'file'          => [$fileRequirement, 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'],
            'is_published'  => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Judul arsip wajib diisi.',
            'title.unique'   => 'Judul arsip ini sudah terdaftar.',
            'year.required'  => 'Tahun laporan wajib diisi.',
            'file.required'  => 'Berkas laporan wajib diunggah.',
            'file.mimes'     => 'Format berkas harus PDF, DOC, DOCX, JPG, atau PNG.',
            'file.max'       => 'Ukuran berkas maksimal 5 MB.',
        ]);
    }

    private function deleteStoredFile(?string $path): void
    {
        if ($path && Storage::disk('local')->exists($path)) {
            Storage::disk('local')->delete($path);
        }
    }

    private function authorizeView(User $user, ReportArchive $archive): void
    {
        if ($user->isMahasiswa() && !$archive->is_published) {
            abort(403, 'Arsip ini belum dipublikasikan.');
        }
    }

    private function ensureStaff(User $user): void
    {
        if (!$user->isAdmin() && !$user->isDosen()) {
            abort(403, 'Hanya Admin atau Dosen MKWK yang dapat mengelola arsip.');
        }
    }
}
