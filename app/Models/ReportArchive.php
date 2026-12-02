<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReportArchive extends Model
{
    protected $table = 'report_archives';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'submission_id',
        'title',
        'author_name',
        'year',
        'file_path',
        'file_size_kb',
    ];

    protected function casts(): array
    {
        return [
            'year'         => 'integer',
            'file_size_kb' => 'integer',
            'created_at'   => 'datetime',
        ];
    }

    public function submission()
    {
        return $this->belongsTo(Submission::class, 'submission_id', 'id');
    }
}