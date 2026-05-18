<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class JobFamily extends Model
{
    use HasUuids;

    protected $table = 'job_families';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'family_name', 'family_code', 'job_function_id', 'description', 'is_active',
    ];

    public function jobFunction(): BelongsTo
    {
        return $this->belongsTo(JobFunction::class, 'job_function_id');
    }

    public function positions(): HasMany
    {
        return $this->hasMany(Position::class, 'job_family_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}