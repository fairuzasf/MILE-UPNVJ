<?php

namespace App\Http\Controllers;

use App\Models\DokumenRevisi;
use App\Models\Submission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DokumenRevisiController extends Controller
{
    public function arsip(Request $request): View
    {
        $baseQuery = DokumenRevisi::query()->where('is_arsip', true);

        $statistik = [
            'total_versi'  => (clone $baseQuery)->count(),
            'rata_rata_kb' => round((float) ((clone $baseQuery)->avg('ukuran_kb') ?? 0), 2),
            'min_kb'       => (int) ((clone $baseQuery)->min('ukuran_kb') ?? 0),
            'max_kb'       => (int) ((clone $baseQuery)->max('ukuran_kb') ?? 0),
        ];

        $query = DokumenRevisi::with(['dokumen.user'])
            ->where('is_arsip', true)
            ->latest('updated_at');

        if ($cari = trim((string) $request->input('cari', ''))) {
            $query->where(function ($q) use ($cari) {
                $q->where('nama_file', 'like', "%{$cari}%")
                  ->orWhere('catatan_revisi', 'like', "%{$cari}%");
            });
        }

        $arsipList = $query->paginate(10)->withQueryString();

        return view('riwayat.arsip', compact('arsipList', 'statistik'));
    }

    public function showDokumen($dokumenId): View
    {
        $dokumen = Submission::with([
            'user',
            'dosen',
            'riwayatVersi' => fn ($q) => $q->orderByDesc('versi'),
        ])->findOrFail($dokumenId);

        return view('riwayat.detail_dokumen', compact('dokumen'));
    }

    public function store(Request $request, $dokumenId): RedirectResponse
    {
        $dokumen = Submission::findOrFail($dokumenId);

        $validated = $request->validate([
            'file'           => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'catatan_revisi' => ['nullable', 'string', 'max:1000'],
            'is_arsip'       => ['nullable', 'boolean'],
        ], [
            'file.required' => 'Berkas dokumen wajib diunggah.',
            'file.mimes'    => 'Format berkas harus PDF, DOC, atau DOCX.',
            'file.max'      => 'Ukuran berkas maksimal 5 MB (5120 KB).',
        ]);

        $file = $request->file('file');
        $path = $file->store('dokumen_versi', 'public');
        $ukuranKb = max(1, (int) ceil($file->getSize() / 1024));
        $versiBerikutnya = ((int) DokumenRevisi::where('dokumen_id', $dokumen->id)->max('versi')) + 1;

        DokumenRevisi::create([
            'dokumen_id'     => $dokumen->id,
            'versi'          => $versiBerikutnya,
            'nama_file'      => $file->getClientOriginalName(),
            'file_path'      => $path,
            'ukuran_kb'      => $ukuranKb,
            'catatan_revisi' => $validated['catatan_revisi'] ?? null,
            'is_arsip'       => $request->boolean('is_arsip'),
        ]);

        $dokumen->update([
            'current_version' => $versiBerikutnya,
            'is_archived'     => $dokumen->is_archived || $request->boolean('is_arsip'),
        ]);

        return back()->with('status', "Versi v{$versiBerikutnya} berhasil diunggah.");
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $revisi = DokumenRevisi::findOrFail($id);

        $validated = $request->validate([
            'catatan_revisi' => ['nullable', 'string', 'max:1000'],
            'is_arsip'       => ['nullable', 'boolean'],
        ]);

        $revisi->update([
            'catatan_revisi' => $validated['catatan_revisi'] ?? null,
            'is_arsip'       => $request->boolean('is_arsip'),
        ]);

        return back()->with('status', "Data revisi v{$revisi->versi} berhasil diperbarui.");
    }

    public function destroy($id): RedirectResponse
    {
        $revisi = DokumenRevisi::findOrFail($id);

        if ($revisi->file_path && Storage::disk('public')->exists($revisi->file_path)) {
            Storage::disk('public')->delete($revisi->file_path);
        }

        $versi = $revisi->versi;
        $revisi->delete();

        return back()->with('status', "Versi v{$versi} berhasil dihapus.");
    }

    public function download($id): StreamedResponse
    {
        $revisi = DokumenRevisi::findOrFail($id);

        if (! Storage::disk('public')->exists($revisi->file_path)) {
            abort(404, 'Berkas tidak ditemukan di penyimpanan.');
        }

        return Storage::disk('public')->download($revisi->file_path, $revisi->nama_file);
    }
}
