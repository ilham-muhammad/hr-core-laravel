<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class HrChangeRequestItem extends Model
{
    use HasUuids;

    protected $table = 'hr_change_request_items';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'change_request_id', 'field_name', 'old_value', 'new_value',
        'change_reason', 'change_category',
    ];

    public function changeRequest(): BelongsTo
    {
        return $this->belongsTo(HrChangeRequest::class, 'change_request_id');
    }
}