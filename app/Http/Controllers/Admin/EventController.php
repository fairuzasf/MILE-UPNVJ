<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::withCount('registrations')
            ->latest('starts_at')
            ->paginate(10);

        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        return view('admin.events.form', ['event' => new Event()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('poster')) {
            $data['poster_path'] = $request->file('poster')->store('posters', 'public');
        }
        unset($data['poster']);
        $data['is_open'] = $request->boolean('is_open');

        Event::create($data);

        return redirect()->route('admin.events.index')->with('success', 'Kegiatan dibuat.');
    }

    public function edit(Event $event)
    {
        return view('admin.events.form', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $data = $this->validated($request, $event);

        if ($request->hasFile('poster')) {
            if ($event->poster_path) {
                Storage::disk('public')->delete($event->poster_path);
            }
            $data['poster_path'] = $request->file('poster')->store('posters', 'public');
        }
        unset($data['poster']);
        $data['is_open'] = $request->boolean('is_open');

        $event->update($data);

        return redirect()->route('admin.events.index')->with('success', 'Kegiatan diperbarui.');
    }

    public function destroy(Event $event)
    {
        if ($event->poster_path) {
            Storage::disk('public')->delete($event->poster_path);
        }
        $event->delete();   // pendaftar ikut terhapus (cascade di migration)

        return redirect()->route('admin.events.index')->with('success', 'Kegiatan dihapus.');
    }

    private function validated(Request $request, ?Event $event = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200', Rule::unique('events', 'title')->ignore($event?->id)],
            'description' => ['nullable', 'string'],
            'type' => ['required', Rule::in(['lentera', 'seminar_mpr', 'bimtek', 'seminar_nasional'])],
            'starts_at' => ['required', 'date'],
            'registration_deadline' => ['required', 'date', 'before_or_equal:starts_at'],
            'quota' => ['required', 'integer', 'min:1'],
            'poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);
    }
}