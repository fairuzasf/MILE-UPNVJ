<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubmissionVersion extends Model
{
    protected $table = 'submission_versions';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'submission_id',
        'version_number',
        'file_path',
        'original_name',
        'file_size',
        'uploaded_by',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'version_number' => 'integer',
            'file_size'      => 'integer',
            'created_at'     => 'datetime',
        ];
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