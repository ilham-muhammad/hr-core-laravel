<?php

namespace App\Http\Requests\Api\HrCore;

use Illuminate\Foundation\Http\FormRequest;

class OrgUnitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'unit_code' => 'required|string|max:50|unique:org_units,unit_code' . ($this->isMethod('PUT') ? ',' . $this->route('id') : ''),
            'unit_name' => 'required|string|max:200',
            'unit_short_name' => 'sometimes|string|max:100',
            'unit_type' => 'required|string|in:Directorate,Division,Department,Section,Team',
            'description' => 'sometimes|string',
            'parent_unit_id' => 'sometimes|uuid|exists:org_units,id',
            'head_employee_id' => 'sometimes|uuid|exists:employees,id',
            'cost_center' => 'sometimes|string|max:50',
            'business_segment' => 'sometimes|string|max:100',
            'sort_order' => 'sometimes|integer',
            'effective_date' => 'sometimes|date',
        ];
    }
}