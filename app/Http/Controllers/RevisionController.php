<?php

namespace App\Http\Controllers;

use App\Mail\AktivitasDokumenMail;
use App\Models\Revision;
use App\Models\Submission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class RevisionController extends Controller
{
    public function store(Request $request, Submission $submission): RedirectResponse
    {
        $user = $request->user();

        $allowed = $user->isAdmin()
            || (int) $submission->user_id === (int) $user->id
            || (int) $submission->dosen_id === (int) $user->id;

        if (! $allowed) {
            abort(403, 'Anda tidak berhak menambahkan catatan revisi pada dokumen ini.');
        }

        $validated = $request->validate([
            'body'   => ['required', 'string', 'max:2000'],
            'status' => ['nullable', 'in:dikirim,direvisi,disetujui'],
        ], [
            'body.required' => 'Catatan revisi wajib diisi.',
            'body.max'      => 'Catatan revisi maksimal 2000 karakter.',
            'status.in'     => 'Status dokumen tidak valid.',
        ]);

        $statusUpdated = false;

        DB::transaction(function () use ($user, $submission, $validated, &$statusUpdated) {
            Revision::create([
                'submission_id'  => $submission->id,
                'user_id'        => $user->id,
                'version_number' => $submission->current_version ?? 1,
                'body'           => $validated['body'],
            ]);

            $canUpdateStatus = $user->isAdmin()
                || ($user->isDosen() && (int) $submission->dosen_id === (int) $user->id);

            if (! empty($validated['status']) && $canUpdateStatus && $submission->status !== $validated['status']) {
                $submission->update([
                    'status' => $validated['status'],
                ]);
                $statusUpdated = true;
            }
        });

        $submission->refresh()->load(['user', 'dosen']);

        // Kirim notifikasi ke mahasiswa pemilik jika yang bertindak bukan mahasiswa itu sendiri,
        // atau ke dosen pembimbing jika mahasiswa pemilik yang menambahkan catatan.
        $penerima = (int) $user->id === (int) $submission->user_id
            ? $submission->dosen
            : $submission->user;

        if ($penerima && ! empty($penerima->email)) {
            try {
                $judulEmail = $statusUpdated
                    ? "Pembaruan Status & Revisi: {$submission->title}"
                    : "Catatan Revisi Baru: {$submission->title}";

                $deskripsi = $statusUpdated
                    ? "{$user->name} menambahkan catatan revisi dan mengubah status dokumen \"{$submission->title}\" menjadi {$submission->status}."
                    : "{$user->name} menambahkan catatan revisi pada dokumen \"{$submission->title}\".";

                Mail::to($penerima->email)->send(new AktivitasDokumenMail(
                    judulEmail: $judulEmail,
                    namaPenerima: $penerima->name,
                    deskripsi: $deskripsi,
                    statusDokumen: $submission->status,
                    catatan: $validated['body'],
                    urlTujuan: route('submissions.show', $submission),
                ));
            } catch (\Throwable $e) {
                Log::warning('Gagal mengirim email notifikasi revisi: ' . $e->getMessage());
            }
        }

        return redirect()
            ->route('submissions.show', $submission)
            ->with('status', 'Catatan revisi berhasil disimpan.');
    }
}