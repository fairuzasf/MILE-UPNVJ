<?php

namespace App\Http\Controllers;

use App\Models\Revision;
use App\Models\Submission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

        DB::transaction(function () use ($user, $submission, $validated) {
            Revision::create([
                'submission_id'  => $submission->id,
                'user_id'        => $user->id,
                'version_number' => $submission->current_version ?? 1,
                'body'           => $validated['body'],
            ]);

            $canUpdateStatus = $user->isAdmin()
                || ($user->isDosen() && (int) $submission->dosen_id === (int) $user->id);

            if (! empty($validated['status']) && $canUpdateStatus) {
                $submission->update([
                    'status' => $validated['status'],
                ]);
            }
        });

        return redirect()
            ->route('submissions.show', $submission)
            ->with('status', 'Catatan revisi berhasil disimpan.');
    }
}