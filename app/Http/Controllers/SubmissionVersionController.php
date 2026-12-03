<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use App\Models\SubmissionVersion;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubmissionVersionController extends Controller
{
    /**
     * Tampilkan daftar dokumen pengajuan beserta versi terbarunya.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $query = Submission::with(['user', 'dosen', 'latestVersion'])
            ->withCount('versions')
            ->latest('updated_at');

        if ($user->isMahasiswa()) {
            $query->where('user_id', $user->id);
        } elseif ($user->isDosen()) {
            $query->where('dosen_id', $user->id);
        }

        if ($search = $request->string('q')->trim()->value()) {
            $query->where('title', 'like', "%{$search}%");
        }

        $submissions = $query->paginate(10)->withQueryString();

        return view('versions.index', compact('submissions'));
    }

    /**
     * Tampilkan seluruh riwayat versi dari satu dokumen pengajuan.
     */
    public function show(Request $request, Submission $submission): View
    {
        $this->authorizeAccess($request->user(), $submission);

        $submission->load(['user', 'dosen', 'deadline']);
        $versions = $submission->versions()
            ->with('uploader')
            ->orderByDesc('version_number')
            ->paginate(10);

        return view('versions.show', compact('submission', 'versions'));
    }

    /**
     * Simpan versi dokumen baru dan perbarui nomor versi aktif pada submission.
     */
    public function store(Request $request, Submission $submission): RedirectResponse
    {
        $user = $request->user();
        if (!$user->isAdmin() && $submission->user_id !== $user->id) {
            abort(403, 'Hanya mahasiswa pemilik dokumen atau admin yang dapat mengunggah versi baru.');
        }

        $validated = $request->validate([
            'document' => ['required', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'],
            'note'     => ['nullable', 'string', 'max:255'],
        ], [
            'document.required' => 'Berkas dokumen wajib dipilih.',
            'document.mimes'    => 'Format berkas harus PDF, DOC, DOCX, JPG, atau PNG.',
            'document.max'      => 'Ukuran berkas maksimal 5 MB.',
        ]);

        $file = $request->file('document');
        $path = $file->store("submission_versions/{$submission->id}", 'local');

        DB::transaction(function () use ($submission, $user, $file, $path, $validated) {
            $nextVersion = ((int) $submission->versions()->max('version_number')) + 1;

            SubmissionVersion::create([
                'submission_id'  => $submission->id,
                'version_number' => $nextVersion,
                'file_path'      => $path,
                'original_name'  => $file->getClientOriginalName(),
                'file_size'      => $file->getSize(),
                'note'           => $validated['note'] ?? null,
                'uploaded_by'    => $user->id,
            ]);

            $submission->update([
                'current_version' => $nextVersion,
                'status'          => 'dikirim',
            ]);
        });

        return redirect()
            ->route('versions.show', $submission)
            ->with('status', 'Versi dokumen baru berhasil diunggah.');
    }

    /**
     * Unduh berkas untuk versi tertentu.
     */
    public function download(Request $request, SubmissionVersion $version): StreamedResponse
    {
        $version->load('submission');
        $this->authorizeAccess($request->user(), $version->submission);

        if (!Storage::disk('local')->exists($version->file_path)) {
            abort(404, 'Berkas versi tidak ditemukan di server.');
        }

        return Storage::disk('local')->download($version->file_path, $version->original_name);
    }

    private function authorizeAccess(User $user, Submission $submission): void
    {
        $allowed = $user->isAdmin()
            || $submission->user_id === $user->id
            || $submission->dosen_id === $user->id;

        if (!$allowed) {
            abort(403, 'Anda tidak memiliki akses ke dokumen ini.');
        }
    }
}
