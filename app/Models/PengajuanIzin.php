<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PengajuanIzin extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'judul_kegiatan',
        'jenis_izin',
        'tanggal_kegiatan',
        'file_pdf',
        'hasil_ekstraksi_teks',
        'skor_kelayakan',
        'status',
        'catatan_scan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
