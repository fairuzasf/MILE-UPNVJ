<?php

namespace App\Http\Controllers;

use App\Models\Deadline;
use App\Models\Submission;
use App\Models\SubmissionVersion;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SubmissionController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $query = Submission::with(['user', 'dosen', 'deadline', 'latestVersion'])
            ->withCount('revisions')
            ->latest('updated_at');

        if ($user->isMahasiswa()) {
            $query->where('user_id', $user->id);
        } elseif ($user->isDosen()) {
            $query->where('dosen_id', $user->id);
        }

        if ($type = $request->string('type')->trim()->value()) {
            $query->where('type', $type);
        }

        if ($status = $request->string('status')->trim()->value()) {
            $query->where('status', $status);
        }

        if ($search = $request->string('q')->trim()->value()) {
            $query->where('title', 'like', "%{$search}%");
        }

        $submissions = $query->paginate(10)->withQueryString();

        return view('submissions.index', compact('submissions'));
    }

    public function create(Request $request): View
    {
        if (! $request->user()->isMahasiswa() && ! $request->user()->isAdmin()) {
            abort(403, 'Hanya mahasiswa yang dapat mengunggah proposal atau laporan akhir.');
        }

        $dosens = User::where('role', 'dosen')->orderBy('name')->get();
        $deadlines = Deadline::orderBy('id')->get();

        return view('submissions.create', compact('dosens', 'deadlines'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user->isMahasiswa() && ! $user->isAdmin()) {
            abort(403, 'Hanya mahasiswa yang dapat mengunggah proposal atau laporan akhir.');
        }

        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'type'        => ['required', 'in:proposal,laporan_akhir'],
            'dosen_id'    => ['required', 'exists:users,id'],
            'deadline_id' => ['nullable', 'exists:deadlines,id'],
            'document'    => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'note'        => ['nullable', 'string', 'max:1000'],
        ], [
            'title.required'    => 'Judul dokumen wajib diisi.',
            'type.required'     => 'Jenis dokumen wajib dipilih.',
            'type.in'          => 'Jenis dokumen harus proposal atau laporan akhir.',
            'dosen_id.required' => 'Dosen pembimbing wajib dipilih.',
            'document.required' => 'Berkas dokumen wajib diunggah.',
            'document.mimes'    => 'Format berkas harus PDF, DOC, atau DOCX.',
            'document.max'      => 'Ukuran berkas maksimal 5 MB.',
        ]);

        $file = $request->file('document');

        DB::transaction(function () use ($user, $validated, $file) {
            $submission = Submission::create([
                'user_id'         => $user->id,
                'dosen_id'        => $validated['dosen_id'],
                'deadline_id'     => $validated['deadline_id'] ?? null,
                'title'           => $validated['title'],
                'type'            => $validated['type'],
                'status'          => 'dikirim',
                'current_version' => 1,
                'is_archived'     => false,
            ]);

            $path = $file->store("submission_versions/{$submission->id}", 'local');

            SubmissionVersion::create([
                'submission_id'  => $submission->id,
                'version_number' => 1,
                'file_name'      => $file->getClientOriginalName(),
                'file_path'      => $path,
                'file_size_kb'   => max(1, (int) ceil($file->getSize() / 1024)),
                'revision_note'  => $validated['note'] ?? null,
            ]);
        });

        return redirect()
            ->route('submissions.index')
            ->with('status', 'Dokumen berhasil diunggah dengan status dikirim.');
    }

    public function show(Request $request, Submission $submission): View
    {
        $user = $request->user();

        $allowed = $user->isAdmin()
            || $submission->user_id === $user->id
            || $submission->dosen_id === $user->id;

        if (! $allowed) {
            abort(403, 'Anda tidak memiliki akses ke dokumen ini.');
        }

        $submission->load([
            'user',
            'dosen',
            'deadline',
            'versions' => fn ($q) => $q->orderByDesc('version_number'),
            'revisions.user',
        ]);

        return view('submissions.show', compact('submission'));
    }
}