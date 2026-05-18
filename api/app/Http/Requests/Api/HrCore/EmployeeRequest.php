<?php

namespace App\Http\Requests\Api\HrCore;

use Illuminate\Foundation\Http\FormRequest;

class EmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'employee_number' => 'required|string|max:50',
            'full_name' => 'sometimes|string|max:300',
            'first_name' => 'sometimes|string|max:100',
            'last_name' => 'sometimes|string|max:100',
            'corporate_email' => 'required|email|max:255',
            'employment_type' => 'required|string|in:Permanent,Contract,Secondment',
            'employment_status' => 'sometimes|string|in:Active,Inactive',
            'profile' => 'sometimes|array',
            'profile.personal_email' => 'sometimes|email|max:255',
            'profile.phone_mobile' => 'sometimes|string|max:50',
            'profile.religion' => 'sometimes|string|max:50',
            'profile.marital_status' => 'sometimes|string|max:20',
        ];

        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['employee_number'] = 'sometimes|string|max:50';
            $rules['corporate_email'] = 'sometimes|email|max:255';
            $rules['employment_type'] = 'sometimes|string|in:Permanent,Contract,Secondment';
        }

        return $rules;
    }
}