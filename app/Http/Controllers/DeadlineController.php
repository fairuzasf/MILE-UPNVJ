<?php

namespace App\Http\Controllers;

use App\Models\Deadline;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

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

    public function remind(Deadline $deadline)
    {
        abort_if($deadline->due_at->isPast(), 422, 'Deadline ini sudah lewat.');

        $exitCode = Artisan::call('mkwk:send-deadline-reminders', [
            '--deadline_id' => $deadline->id,
        ]);

        if ($exitCode !== 0) {
            return back()->withErrors(['remind' => 'Pengiriman pengingat gagal. Cek storage/logs/laravel.log.']);
        }

        return back()->with('success', trim(Artisan::output()) ?: 'Perintah pengingat dijalankan.');
    }
    
    public function destroy(Deadline $deadline)
    {
        $deadline->delete();

        return redirect()->route('deadlines.index')
            ->with('success', 'Deadline berhasil dihapus!');
    }
}