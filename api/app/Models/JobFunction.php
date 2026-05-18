<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class JobFunction extends Model
{
    use HasUuids;

    protected $table = 'job_functions';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'function_name', 'function_code', 'function_head_id', 'description', 'is_active',
    ];

    public function function head(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'function_head_id');
    }

    public function families(): HasMany
    {
        return $this->hasMany(JobFamily::class, 'job_function_id');
    }

    public function positions(): HasMany
    {
        return $this->hasMany(Position::class, 'job_function_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}