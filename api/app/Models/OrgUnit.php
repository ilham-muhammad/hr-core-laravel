<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class OrgUnit extends Model
{
    use HasUuids;

    protected $table = 'org_units';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'unit_code', 'unit_name', 'unit_short_name', 'unit_type', 'description',
        'parent_unit_id', 'head_employee_id', 'cost_center', 'business_segment',
        'status', 'is_active', 'sort_order', 'effective_date', 'created_by', 'updated_by',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(OrgUnit::class, 'parent_unit_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(OrgUnit::class, 'parent_unit_id');
    }

    public function headEmployee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'head_employee_id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(EmployeeAssignment::class, 'org_unit_id');
    }

    public function positions(): HasMany
    {
        return $this->hasMany(Position::class, 'org_unit_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->where('status', 'active');
    }
}