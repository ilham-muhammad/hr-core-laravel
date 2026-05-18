<?php

namespace App\Http\Requests\Api\HrCore;

use Illuminate\Foundation\Http\FormRequest;

class MasterDataRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'setting_key' => 'required|string|max:100|unique:hr_master_settings,setting_key' . ($this->isMethod('PUT') ? ',' . $this->route('id') : ''),
            'setting_value' => 'required|string',
            'setting_type' => 'sometimes|string|max:50',
            'category' => 'required|string|max:50',
            'description' => 'sometimes|string',
            'is_encrypted' => 'sometimes|boolean',
            'is_active' => 'sometimes|boolean',
            'effective_date' => 'sometimes|date',
        ];
    }
}