<?php

namespace App\Http\Controllers;

use App\Mail\AktivitasDokumenMail;
use App\Models\{Deadline, Submission, SubmissionVersion, User};
use Illuminate\Http\{RedirectResponse, Request};
use Illuminate\Support\Facades\{DB, Log, Mail};
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SubmissionController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $q = Submission::with(['user', 'dosen', 'deadline', 'latestVersion'])->withCount('revisions')->latest('updated_at');
        if ($user->isMahasiswa()) { $q->where('user_id', $user->id); } elseif ($user->isDosen()) { $q->where('dosen_id', $user->id); }
        foreach (['type', 'status'] as $c) { if ($v = $request->string($c)->trim()->value()) { $q->where($c, $v); } }
        if ($s = $request->string('q')->trim()->value()) { $q->where('title', 'like', "%{$s}%"); }

        return view('submissions.index', ['submissions' => $q->paginate(10)->withQueryString()]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->isMahasiswa() || $request->user()->isAdmin(), 403, 'Hanya mahasiswa yang dapat mengunggah dokumen.');

        return view('submissions.create', ['dosens' => User::where('role', 'dosen')->orderBy('name')->get(), 'deadlines' => Deadline::orderBy('id')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isMahasiswa() || $user->isAdmin(), 403, 'Hanya mahasiswa yang dapat mengunggah dokumen.');
        $v = $request->validate([
            'title' => ['required', 'string', 'max:255'], 'type' => ['required', 'in:proposal,laporan_akhir'],
            'dosen_id' => ['required', Rule::exists('users', 'id')->where('role', 'dosen')], 'deadline_id' => ['nullable', 'exists:deadlines,id'],
            'document' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'], 'note' => ['nullable', 'string', 'max:1000'],
        ], [
            'title.required' => 'Judul dokumen wajib diisi.', 'type.required' => 'Jenis dokumen wajib dipilih.', 'type.in' => 'Jenis dokumen harus proposal atau laporan akhir.',
            'dosen_id.required' => 'Dosen pembimbing wajib dipilih.', 'dosen_id.exists' => 'Dosen pembimbing yang dipilih tidak valid.',
            'document.required' => 'Berkas dokumen wajib diunggah.', 'document.mimes' => 'Format berkas harus PDF, DOC, atau DOCX.', 'document.max' => 'Ukuran berkas maksimal 5 MB.',
        ]);
        $file = $request->file('document');
        $submission = DB::transaction(function () use ($user, $v, $file) {
            $item = Submission::create(['user_id' => $user->id, 'dosen_id' => $v['dosen_id'], 'deadline_id' => $v['deadline_id'] ?? null, 'title' => $v['title'], 'type' => $v['type'], 'status' => 'dikirim', 'current_version' => 1, 'is_archived' => false]);
            SubmissionVersion::create(['submission_id' => $item->id, 'version_number' => 1, 'original_name' => $file->getClientOriginalName(), 'file_path' => $file->store("submission_versions/{$item->id}", 'local'), 'file_size' => $file->getSize(), 'note' => $v['note'] ?? null, 'uploaded_by' => $user->id]);
            return $item;
        });
        if (! empty($user->email)) {
            try {
                $jenis = $v['type'] === 'proposal' ? 'Proposal' : 'Laporan Akhir';
                Mail::to($user->email)->send(new AktivitasDokumenMail("Bukti Unggah {$jenis}", $user->name, "Dokumen {$jenis} \"{$submission->title}\" telah berhasil diunggah.", $submission->status, $v['note'] ?? "Berkas: {$file->getClientOriginalName()}", route('submissions.show', $submission)));
            } catch (\Throwable $e) { Log::warning('Gagal mengirim email bukti unggah: ' . $e->getMessage()); }
        }

        return redirect()->route('submissions.index')->with('status', 'Dokumen berhasil diunggah dengan status dikirim.');
    }

    public function show(Request $request, Submission $submission): View
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $submission->user_id === $user->id || $submission->dosen_id === $user->id, 403, 'Anda tidak memiliki akses ke dokumen ini.');
        $submission->load(['user', 'dosen', 'deadline', 'versions' => fn ($q) => $q->orderByDesc('version_number'), 'revisions.user']);

        return view('submissions.show', compact('submission'));
    }
}