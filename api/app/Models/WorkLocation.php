<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class WorkLocation extends Model
{
    use HasUuids;

    protected $table = 'work_locations';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'location_code', 'location_name', 'location_type', 'address_line_1',
        'address_line_2', 'city', 'state_province', 'postal_code', 'country',
        'latitude', 'longitude', 'timezone', 'is_active',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}