<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class HrChangeRequest extends Model
{
    use HasUuids;

    protected $table = 'hr_change_requests';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'request_number', 'request_type', 'employee_id', 'current_org_unit_id',
        'target_org_unit_id', 'current_position_id', 'target_position_id',
        'effective_date', 'request_status', 'submitted_by', 'submitted_at',
        'reviewed_by', 'reviewed_at', 'approved_by', 'approved_at',
        'rejected_by', 'rejected_at', 'rejection_reason', 'notes',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function currentOrgUnit(): BelongsTo
    {
        return $this->belongsTo(OrgUnit::class, 'current_org_unit_id');
    }

    public function targetOrgUnit(): BelongsTo
    {
        return $this->belongsTo(OrgUnit::class, 'target_org_unit_id');
    }

    public function currentPosition(): BelongsTo
    {
        return $this->belongsTo(Position::class, 'current_position_id');
    }

    public function targetPosition(): BelongsTo
    {
        return $this->belongsTo(Position::class, 'target_position_id');
    }

    public function submittedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(HrChangeRequestItem::class, 'change_request_id');
    }

    public function scopeDraft($query)
    {
        return $query->where('request_status', 'draft');
    }
}