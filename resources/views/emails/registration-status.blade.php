<x-mail::message>
# Halo, {{ $registration->user->name }}

Status pendaftaranmu untuk **{{ $registration->event->title }}**: **{{ strtoupper($registration->status) }}**

@if ($registration->status === 'ditolak')
Alasan: {{ $registration->reject_reason }}
@endif

<x-mail::button :url="route('registrations.mine')">
Lihat status pendaftaran
</x-mail::button>
</x-mail::message>