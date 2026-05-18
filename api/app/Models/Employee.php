<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Employee extends Model
{
    use HasUuids, SoftDeletes;

    protected $table = 'employees';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'employee_number', 'first_name', 'middle_name', 'last_name', 'preferred_name',
        'national_id', 'gender', 'date_of_birth', 'marital_status', 'nationality',
        'ethnic_group', 'birth_country', 'birth_city', 'is_active', 'hire_date',
        'termination_date', 'termination_reason', 'current_status', 'user_id',
        'employment_type', 'employment_status', 'corporate_email', 'active_assignment_id',
        'source_system', 'created_by', 'updated_by',
    ];

    public function profile(): HasOne
    {
        return $this->hasOne(EmployeeProfile::class, 'employee_id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(EmployeeAssignment::class, 'employee_id');
    }

    public function activeAssignment(): HasOne
    {
        return $this->hasOne(EmployeeAssignment::class, 'employee_id')->where('is_primary', true);
    }

    public function lifecycleEvents(): HasMany
    {
        return $this->hasMany(EmployeeLifecycleEvent::class, 'employee_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(EmployeeDocument::class, 'employee_id');
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'user_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeNotDeleted($query)
    {
        return $query->whereNull('deleted_at');
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->middle_name} {$this->last_name}");
    }
}