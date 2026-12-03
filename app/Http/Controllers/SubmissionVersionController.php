<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use App\Models\SubmissionVersion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SubmissionVersionController extends Controller
{
    public function show($submissionId)
    {
        $submission = Submission::with('versions')->findOrFail($submissionId);
        return view('versions.show', compact('submission'));
    }

    public function store(Request $request, $submissionId)
    {
        $request->validate([
            'file_dokumen' => 'required|file|mimes:pdf,doc,docx|max:5120',
            'note'         => 'nullable|string|max:255',
        ], [
            'file_dokumen.max'   => 'Ukuran berkas melebihi batas maksimal 5MB.',
            'file_dokumen.mimes' => 'Format berkas harus PDF, DOC, atau DOCX.',
        ]);

        $lastVersion = SubmissionVersion::where('submission_id', $submissionId)->max('version_number') ?? 0;
        $nextVersion = $lastVersion + 1;

        $file = $request->file('file_dokumen');
        $originalName = $file->getClientOriginalName();
        $sizeBytes = $file->getSize();
        $path = $file->store('dokumen_versi', 'public');

        SubmissionVersion::create([
            'submission_id'  => $submissionId,
            'version_number' => $nextVersion,
            'file_path'      => $path,
            'original_name'  => $originalName,
            'file_size'      => $sizeBytes,
            'uploaded_by'    => Auth::id(),
            'note'           => $request->note,
        ]);

        Submission::where('id', $submissionId)->update([
            'current_version' => $nextVersion,
        ]);

        return back()->with('success', "Berhasil mengunggah dokumen Versi {$nextVersion}.");
    }

    public function download($id)
    {
        $version = SubmissionVersion::findOrFail($id);

        if (!Storage::disk('public')->exists($version->file_path)) {
            return back()->with('error', 'Berkas fisik tidak ditemukan di penyimpanan.');
        }

        return Storage::disk('public')->download($version->file_path, $version->original_name);
    }

    public function destroy($id)
    {
        $version = SubmissionVersion::findOrFail($id);

        if (Storage::disk('public')->exists($version->file_path)) {
            Storage::disk('public')->delete($version->file_path);
        }

        $version->delete();

        return back()->with('success', 'Riwayat versi berhasil dihapus.');
    }
}