<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DokumenRevisi extends Model
{
    protected $table = 'dokumen_revisi';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'dokumen_id',
        'versi',
        'nama_file',
        'file_path',
        'ukuran_kb',
        'catatan_revisi',
        'is_arsip',
    ];

    protected function casts(): array
    {
        return [
            'versi'     => 'integer',
            'ukuran_kb' => 'integer',
            'is_arsip'  => 'boolean',
        ];
    }

    public function dokumen(): BelongsTo
    {
        return $this->belongsTo(Submission::class, 'dokumen_id');
    }
}
