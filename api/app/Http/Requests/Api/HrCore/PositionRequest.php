<?php

namespace App\Http\Requests\Api\HrCore;

use Illuminate\Foundation\Http\FormRequest;

class PositionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'position_code' => 'required|string|max:50|unique:positions,position_code' . ($this->isMethod('PUT') ? ',' . $this->route('id') : ''),
            'position_title' => 'required|string|max:200',
            'job_family_id' => 'sometimes|uuid|exists:job_families,id',
            'job_function_id' => 'sometimes|uuid|exists:job_functions,id',
            'job_grade_id' => 'sometimes|uuid|exists:job_grades,id',
            'org_unit_id' => 'sometimes|uuid|exists:org_units,id',
            'position_level' => 'sometimes|string|max:20',
            'position_type' => 'sometimes|string|max:50',
            'description' => 'sometimes|string',
            'responsibilities' => 'sometimes|string',
            'requirements' => 'sometimes|string',
            'head_count' => 'sometimes|integer|min:1',
            'effective_date' => 'sometimes|date',
        ];
    }
}