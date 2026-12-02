<?php

namespace App\Http\Controllers;

use App\Models\deadline;
use Illuminate\Http\Request;

class DeadlineController extends Controller
{
    public function index(Request $request)
    {
        $query = Deadline::query()->orderBy('due_at', 'asc');

        if ($request->filled('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $deadlines = $query->get();
        return view('deadlines.index', compact('deadlines'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'  => 'required|string|max:255',
            'type'   => 'required|in:proposal,laporan_akhir,kegiatan',
            'due_at' => 'required|date',
        ]);

        Deadline::create($validated);

        return redirect()->route('deadlines.index')
            ->with('success', 'Jadwal deadline berhasil ditambahkan!');
    }

    public function destroy(Deadline $deadline)
    {
        $deadline->delete();

        return redirect()->route('deadlines.index')
            ->with('success', 'Deadline berhasil dihapus!');
    }
}