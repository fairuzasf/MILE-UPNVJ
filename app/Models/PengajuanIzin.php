<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengajuanIzin extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_izins';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'user_id',
        'judul_kegiatan',
        'jenis_izin',
        'tanggal_kegiatan',
        'file_pdf',
        'hasil_ekstraksi_teks',
        'skor_kelayakan',
        'status',
        'approved_by',
        'catatan_scan',
        'catatan_admin',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kegiatan' => 'date',
            'skor_kelayakan'   => 'integer',
        ];
    }

    // Relasi ke Mahasiswa yang mengunggah PDF
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    // Relasi ke Admin yang menyetujui / menolak surat
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by', 'id');
    }
}