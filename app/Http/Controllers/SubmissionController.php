<?php

namespace App\Http\Controllers;

use App\Mail\AktivitasDokumenMail;
use App\Models\Deadline;
use App\Models\Submission;
use App\Models\SubmissionVersion;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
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

        return view('submissions.index', [
            'submissions' => $query->paginate(10)->withQueryString(),
        ]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->isMahasiswa() || $request->user()->isAdmin(), 403, 'Hanya mahasiswa yang dapat mengunggah dokumen.');

        return view('submissions.create', [
            'dosens'    => User::where('role', 'dosen')->orderBy('name')->get(),
            'deadlines' => Deadline::orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isMahasiswa() || $user->isAdmin(), 403, 'Hanya mahasiswa yang dapat mengunggah dokumen.');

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

        $submission = DB::transaction(function () use ($user, $validated, $file) {
            $item = Submission::create([
                'user_id'         => $user->id,
                'dosen_id'        => $validated['dosen_id'],
                'deadline_id'     => $validated['deadline_id'] ?? null,
                'title'           => $validated['title'],
                'type'            => $validated['type'],
                'status'          => 'dikirim',
                'current_version' => 1,
                'is_archived'     => false,
            ]);

            SubmissionVersion::create([
                'submission_id'  => $item->id,
                'version_number' => 1,
                'file_name'      => $file->getClientOriginalName(),
                'file_path'      => $file->store("submission_versions/{$item->id}", 'local'),
                'file_size_kb'   => max(1, (int) ceil($file->getSize() / 1024)),
                'revision_note'  => $validated['note'] ?? null,
            ]);

            return $item;
        });

        if (! empty($user->email)) {
            try {
                $jenisLabel = $validated['type'] === 'proposal' ? 'Proposal' : 'Laporan Akhir';

                Mail::to($user->email)->send(new AktivitasDokumenMail(
                    judulEmail: "Bukti Unggah {$jenisLabel}",
                    namaPenerima: $user->name,
                    deskripsi: "Dokumen {$jenisLabel} \"{$submission->title}\" telah berhasil diunggah.",
                    statusDokumen: $submission->status,
                    catatan: $validated['note'] ?? "Berkas: {$file->getClientOriginalName()}",
                    urlTujuan: route('submissions.show', $submission),
                ));
            } catch (\Throwable $e) {
                Log::warning('Gagal mengirim email bukti unggah: ' . $e->getMessage());
            }
        }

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

        abort_unless($allowed, 403, 'Anda tidak memiliki akses ke dokumen ini.');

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