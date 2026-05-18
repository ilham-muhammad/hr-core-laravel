<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class JobGrade extends Model
{
    use HasUuids;

    protected $table = 'job_grades';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'grade_name', 'grade_code', 'grade_level', 'job_level', 'description', 'is_active', 'sort_order',
    ];

    public function positions(): HasMany
    {
        return $this->hasMany(Position::class, 'job_grade_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}