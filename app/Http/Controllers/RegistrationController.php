<?php

namespace App\Http\Controllers;

use App\Mail\RegistrationStatusMail;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class RegistrationController extends Controller
{
    public function store(Event $event)
    {
        $registration = DB::transaction(function () use ($event) {
            // lockForUpdate mencegah dua orang mengambil kuota terakhir bersamaan
            $event = Event::lockForUpdate()->findOrFail($event->id);

            if (! $event->isOpen()) {
                return null;
            }

            return Registration::firstOrCreate(
                ['event_id' => $event->id, 'user_id' => auth()->id()],
                ['status' => 'terdaftar']
            );
        });

        if (! $registration) {
            return back()->with('error', 'Pendaftaran ditutup atau kuota penuh.');
        }

        // email konfirmasi hanya dikirim untuk pendaftaran yang baru dibuat
        if ($registration->wasRecentlyCreated) {
            Mail::to(auth()->user())->queue(new RegistrationStatusMail($registration));
        }

        return redirect()->route('registrations.mine')
            ->with('success', 'Pendaftaran berhasil. Cek statusnya di sini.');
    }

    public function mine()
    {
        $registrations = auth()->user()->registrations()
            ->with('event')
            ->latest()
            ->paginate(10);

        return view('registrations.mine', compact('registrations'));
    }

    public function destroy(Registration $registration)
    {
        abort_unless($registration->user_id === auth()->id(), 403);
        abort_unless($registration->status === 'terdaftar', 422, 'Pendaftaran yang sudah diproses tidak bisa dibatalkan.');

        $registration->delete();

        return back()->with('success', 'Pendaftaran dibatalkan.');
    }
}
