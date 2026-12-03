<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use App\Models\SubmissionVersion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SubmissionVersionController extends Controller
{
    private function authorizeAccess(Submission $submission): void
    {
        $user = Auth::user();
        $isStaff = in_array($user->role, ['admin', 'dosen'], true);
        $isOwner = $submission->user_id === $user->id || $submission->dosen_id === $user->id;

        if (!$isStaff && !$isOwner) {
            abort(403, 'Anda tidak memiliki hak akses untuk dokumen ini.');
        }
    }

    public function index()
    {
        $user = Auth::user();
        $query = Submission::with(['user', 'latestVersion']);

        if (!in_array($user->role, ['admin', 'dosen'], true)) {
            $query->where('user_id', $user->id);
        }

        $submissions = $query->orderBy('updated_at', 'desc')->paginate(10);

        return view('versions.index', compact('submissions'));
    }

    public function show($submissionId)
    {
        $submission = Submission::with(['versions.uploader', 'user'])->findOrFail($submissionId);
        $this->authorizeAccess($submission);

        return view('versions.show', compact('submission'));
    }

    public function store(Request $request, $submissionId)
    {
        $submission = Submission::findOrFail($submissionId);
        $this->authorizeAccess($submission);

        $request->validate([
            'document' => 'required|file|mimes:pdf,doc,docx|max:5120',
            'note'     => 'nullable|string|max:255',
        ], [
            'document.max'   => 'Ukuran berkas melebihi batas maksimal 5MB.',
            'document.mimes' => 'Format berkas harus PDF, DOC, atau DOCX.',
        ]);

        $lastVersion = SubmissionVersion::where('submission_id', $submissionId)->max('version_number') ?? 0;
        $nextVersion = $lastVersion + 1;

        $file = $request->file('document');
        $originalName = $file->getClientOriginalName();
        $sizeBytes = $file->getSize();
        $path = $file->store('dokumen_versi', 'local');

        SubmissionVersion::create([
            'submission_id'  => $submissionId,
            'version_number' => $nextVersion,
            'file_path'      => $path,
            'original_name'  => $originalName,
            'file_size'      => $sizeBytes,
            'uploaded_by'    => Auth::id(),
            'note'           => $request->note,
        ]);

        $submission->update([
            'current_version' => $nextVersion,
        ]);

        return back()->with('success', "Berhasil mengunggah dokumen Versi {$nextVersion}.");
    }

    public function download($id)
    {
        $version = SubmissionVersion::with('submission')->findOrFail($id);
        $this->authorizeAccess($version->submission);

        if (!Storage::disk('local')->exists($version->file_path)) {
            return back()->with('error', 'Berkas fisik tidak ditemukan di penyimpanan.');
        }

        return Storage::disk('local')->download($version->file_path, $version->original_name);
    }

    public function destroy($id)
    {
        $version = SubmissionVersion::with('submission')->findOrFail($id);
        $this->authorizeAccess($version->submission);

        if (Storage::disk('local')->exists($version->file_path)) {
            Storage::disk('local')->delete($version->file_path);
        }

        $version->delete();

        return back()->with('success', 'Riwayat versi berhasil dihapus.');
    }
}