<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Position extends Model
{
    use HasUuids;

    protected $table = 'positions';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'position_code', 'position_title', 'job_function_id', 'job_family_id',
        'job_grade_id', 'position_level', 'position_type', 'description',
        'responsibilities', 'requirements', 'is_active', 'head_count',
        'effective_date', 'created_by', 'updated_by',
    ];

    public function orgUnit(): BelongsTo
    {
        return $this->belongsTo(OrgUnit::class, 'org_unit_id');
    }

    public function jobFunction(): BelongsTo
    {
        return $this->belongsTo(JobFunction::class, 'job_function_id');
    }

    public function jobFamily(): BelongsTo
    {
        return $this->belongsTo(JobFamily::class, 'job_family_id');
    }

    public function jobGrade(): BelongsTo
    {
        return $this->belongsTo(JobGrade::class, 'job_grade_id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(EmployeeAssignment::class, 'position_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}