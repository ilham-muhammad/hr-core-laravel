<?php

namespace App\Http\Requests\Api\HrCore;

use Illuminate\Foundation\Http\FormRequest;

class LifecycleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employee_id' => 'required|uuid|exists:employees,id',
            'event_type' => 'required|string|in:Transfer,Promotion,Resignation,Retirement,Demotion,Salary Adjustment',
            'event_date' => 'required|date',
            'previous_value' => 'sometimes|string',
            'new_value' => 'sometimes|string',
            'change_reason' => 'sometimes|string|max:255',
            'notes' => 'sometimes|string',
        ];
    }
}