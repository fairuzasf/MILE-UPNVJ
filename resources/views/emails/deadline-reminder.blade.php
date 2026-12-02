<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
</head>
<body style="font-family: Arial, sans-serif; background-color: #f9fafb; padding: 20px; color: #1f2937;">
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 8px; border-top: 4px solid #dc2626; padding: 24px; border: 1px solid #e5e7eb;">
        <h2 style="color: #dc2626; margin-top: 0;">Pengingat Tenggat Waktu MKWK</h2>
        <p>Halo, <strong>{{ $user->name }}</strong>,</p>
        <p>Kamu belum melakukan pengumpulan untuk jadwal berikut yang akan segera berakhir:</p>
        
        <div style="background-color: #fef2f2; border-left: 4px solid #dc2626; padding: 12px 16px; margin: 16px 0;">
            <p style="margin: 0 0 6px 0;"><strong>Agenda:</strong> {{ $deadline->title }}</p>
            <p style="margin: 0 0 6px 0;"><strong>Jenis:</strong> {{ strtoupper(str_replace('_', ' ', $deadline->type)) }}</p>
            <p style="margin: 0;"><strong>Batas Waktu:</strong> {{ $deadline->due_at->translatedFormat('d F Y, H:i') }} WIB</p>
        </div>

        <p style="font-size: 13px; color: #6b7280;">Segera selesaikan dan unggah berkas kamu melalui Portal MKWK sebelum tenggat waktu berakhir.</p>
    </div>
</body>
</html>