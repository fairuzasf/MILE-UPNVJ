<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    protected $table = 'submissions';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'user_id',
        'dosen_id',
        'title',
        'type',
        'status',
        'current_version',
        'is_archived',
    ];

    protected function casts(): array
    {
        return [
            'current_version' => 'integer',
            'is_archived'     => 'boolean',
            'created_at'      => 'datetime',
        ];
    }

    public function mahasiswa()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function dosen()
    {
        return $this->belongsTo(User::class, 'dosen_id', 'id');
    }

    public function versions()
    {
        return $this->hasMany(SubmissionVersion::class, 'submission_id', 'id')->orderBy('version_number', 'desc');
    }

    public function latestVersion()
    {
        return $this->hasOne(SubmissionVersion::class, 'submission_id', 'id')->latestOfMany('version_number');
    }

    public function archive()
    {
        return $this->hasOne(ReportArchive::class, 'submission_id', 'id');
    }
}