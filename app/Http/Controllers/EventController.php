<?php

namespace App\Http\Controllers;

use App\Models\Event;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::withCount('registrations')
            ->orderBy('starts_at')
            ->paginate(10);

        $myEventIds = auth()->user()->registrations()->pluck('event_id');

        return view('events.index', compact('events', 'myEventIds'));
    }
}
