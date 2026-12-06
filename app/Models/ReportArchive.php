<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ReportArchive extends Model
{
    protected $table = 'report_archives';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'title',
        'description',
        'category',
        'year',
        'author_name',
        'file_path',
        'original_name',
        'file_size',
        'is_published',
        'download_count',
        'submission_id',
        'uploaded_by',
    ];

    protected function casts(): array
    {
        return [
            'year'           => 'integer',
            'file_size'      => 'integer',
            'is_published'   => 'boolean',
            'download_count' => 'integer',
            'created_at'     => 'datetime',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function submission()
    {
        return $this->belongsTo(Submission::class, 'submission_id', 'id');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by', 'id');
    }
}