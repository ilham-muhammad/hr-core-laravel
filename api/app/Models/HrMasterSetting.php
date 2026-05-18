<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class HrMasterSetting extends Model
{
    use HasUuids;

    protected $table = 'hr_master_settings';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'setting_key', 'setting_value', 'setting_type', 'description',
        'category', 'is_encrypted', 'is_active', 'effective_date',
        'created_by', 'updated_by',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }
}