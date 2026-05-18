<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class EmployeeProfile extends Model
{
    use HasUuids;

    protected $table = 'employee_profiles';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'employee_id', 'personal_email', 'work_email', 'phone_mobile', 'phone_home',
        'phone_work', 'emergency_contact_name', 'emergency_contact_phone',
        'emergency_contact_relationship', 'blood_type', 'height_cm', 'weight_kg',
        'religion', 'driving_license_number', 'driving_license_expiry', 'profile_image_url',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}