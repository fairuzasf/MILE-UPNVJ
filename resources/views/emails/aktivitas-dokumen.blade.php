<x-mail::message>
# Halo, {{ $namaPenerima }}

{{ $deskripsi }}

@if ($statusDokumen)
**Status Dokumen:** {{ strtoupper($statusDokumen) }}
@endif

@if ($catatan)
<x-mail::panel>
**Catatan:** {{ $catatan }}
</x-mail::panel>
@endif

@if ($urlTujuan)
<x-mail::button :url="$urlTujuan">
Buka Detail Dokumen
</x-mail::button>
@endif

Salam,<br>
**Tim MILE-UPNVJ**
</x-mail::message>