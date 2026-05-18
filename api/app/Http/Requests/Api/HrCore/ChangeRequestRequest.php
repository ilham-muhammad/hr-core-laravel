<?php

namespace App\Http\Requests\Api\HrCore;

use Illuminate\Foundation\Http\FormRequest;

class ChangeRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employee_id' => 'required|uuid|exists:employees,id',
            'request_type' => 'required|string|in:Personal,Employment,Organizational,Compensation',
            'effective_date' => 'sometimes|date',
            'current_org_unit_id' => 'sometimes|uuid|exists:org_units,id',
            'target_org_unit_id' => 'sometimes|uuid|exists:org_units,id',
            'current_position_id' => 'sometimes|uuid|exists:positions,id',
            'target_position_id' => 'sometimes|uuid|exists:positions,id',
            'notes' => 'sometimes|string',
            'items' => 'sometimes|array',
            'items.*.field_name' => 'required_with:items|string|max:100',
            'items.*.old_value' => 'sometimes|string',
            'items.*.new_value' => 'sometimes|string',
            'items.*.change_reason' => 'sometimes|string|max:255',
            'items.*.change_category' => 'sometimes|string|max:50',
        ];
    }
}