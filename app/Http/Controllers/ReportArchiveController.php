<?php

namespace App\Http\Controllers;

use App\Models\ReportArchive;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReportArchiveController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->input('cari');

        $archives = ReportArchive::with(['submission', 'uploader'])
            ->where('is_published', true)
            ->when($keyword, function ($query, $keyword) {
                $query->where('title', 'like', "%{$keyword}%")
                      ->orWhere('author_name', 'like', "%{$keyword}%")
                      ->orWhere('category', 'like', "%{$keyword}%");
            })
            ->orderBy('year', 'desc')
            ->paginate(10);

        $statistik = [
            'total_arsip' => ReportArchive::count(),
            'rata_ukuran' => round((ReportArchive::avg('file_size') ?? 0) / 1024, 1),
            'ukuran_min'  => round((ReportArchive::min('file_size') ?? 0) / 1024, 1),
            'ukuran_max'  => round((ReportArchive::max('file_size') ?? 0) / 1024, 1),
        ];

        return view('archives.index', compact('archives', 'statistik', 'keyword'));
    }

    public function download($id)
    {
        $archive = ReportArchive::findOrFail($id);

        if (!Storage::disk('public')->exists($archive->file_path)) {
            return back()->with('error', 'Berkas arsip tidak ditemukan di penyimpanan.');
        }

        $archive->increment('download_count');

        return Storage::disk('public')->download($archive->file_path, $archive->original_name);
    }
}