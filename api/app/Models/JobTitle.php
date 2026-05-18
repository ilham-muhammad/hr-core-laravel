<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class JobTitle extends Model
{
    use HasUuids;

    protected $table = 'job_titles';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'title_name', 'title_code', 'job_family_id', 'job_grade_id', 'description', 'is_active',
    ];

    public function jobFamily(): BelongsTo
    {
        return $this->belongsTo(JobFamily::class, 'job_family_id');
    }

    public function jobGrade(): BelongsTo
    {
        return $this->belongsTo(JobGrade::class, 'job_grade_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}