<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\RegistrationStatusMail;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class RegistrationController extends Controller
{
    public function index(Event $event)
    {
        $registrations = $event->registrations()
            ->with('user')
            ->latest()
            ->paginate(15);

        return view('admin.registrations.index', compact('event', 'registrations'));
    }

    public function update(Request $request, Registration $registration)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['terdaftar', 'diverifikasi', 'diterima', 'ditolak'])],
            'reject_reason' => ['required_if:status,ditolak', 'nullable', 'string', 'max:255'],
            'attended' => ['sometimes', 'boolean'],
        ]);

        if ($data['status'] !== 'ditolak') {
            $data['reject_reason'] = null;
        }

        $registration->update($data);

        // email hanya dikirim kalau statusnya benar-benar berubah
        if ($registration->wasChanged('status')) {
            Mail::to($registration->user)->queue(new RegistrationStatusMail($registration));
        }

        return back()->with('success', 'Status pendaftaran diperbarui.');
    }

    public function export(Event $event)
    {
        return response()->streamDownload(function () use ($event) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");   // agar Excel membaca UTF-8 dengan benar
            fputcsv($out, ['Nama', 'Email', 'NIM', 'Prodi', 'Status', 'Hadir']);

            foreach ($event->registrations()->with('user')->lazy() as $r) {
                fputcsv($out, [
                    $r->user->name, $r->user->email, $r->user->nim, $r->user->prodi,
                    $r->status, $r->attended ? 'Ya' : 'Tidak',
                ]);
            }
            fclose($out);
        }, "peserta-{$event->id}.csv");
    }
}