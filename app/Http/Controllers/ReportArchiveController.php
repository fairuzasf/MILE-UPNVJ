<?php

namespace App\Http\Controllers;

use App\Models\ReportArchive;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ReportArchiveController extends Controller
{
    private function ensureStaff(): void
    {
        if (!in_array(Auth::user()->role, ['admin', 'dosen'], true)) {
            abort(403, 'Hanya dosen atau admin yang dapat mengelola status arsip.');
        }
    }

    public function index(Request $request)
    {
        $keyword = $request->input('cari');

        $archives = ReportArchive::with(['submission', 'uploader'])
            ->where('is_published', true)
            ->when($keyword, function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('title', 'like', "%{$keyword}%")
                      ->orWhere('author_name', 'like', "%{$keyword}%")
                      ->orWhere('category', 'like', "%{$keyword}%");
                });
            })
            ->orderBy('year', 'desc')
            ->paginate(10);

        $statistik = [
            'total_arsip' => ReportArchive::where('is_published', true)->count(),
            'rata_ukuran' => round((ReportArchive::where('is_published', true)->avg('file_size') ?? 0) / 1024, 1),
            'ukuran_min'  => round((ReportArchive::where('is_published', true)->min('file_size') ?? 0) / 1024, 1),
            'ukuran_max'  => round((ReportArchive::where('is_published', true)->max('file_size') ?? 0) / 1024, 1),
        ];

        return view('archives.index', compact('archives', 'statistik', 'keyword'));
    }

    public function download($id)
    {
        $archive = ReportArchive::where('is_published', true)->findOrFail($id);

        if (!Storage::disk('local')->exists($archive->file_path)) {
            return back()->with('error', 'Berkas arsip tidak ditemukan di penyimpanan.');
        }

        $archive->increment('download_count');

        return Storage::disk('local')->download($archive->file_path, $archive->original_name);
    }
}