<?php

namespace App\Http\Requests\Api\HrCore;

use Illuminate\Foundation\Http\FormRequest;

class DocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'employee_id' => 'required|uuid|exists:employees,id',
            'document_type_id' => 'required|uuid|exists:document_types,id',
            'document_name' => 'required|string|max:255',
            'document_number' => 'sometimes|string|max:100',
            'issue_date' => 'sometimes|date',
            'expiry_date' => 'sometimes|date|after_or_equal:issue_date',
            'issuing_authority' => 'sometimes|string|max:200',
            'file' => 'sometimes|file|max:10240|mimes:pdf,jpg,jpeg,png,doc,docx',
            'notes' => 'sometimes|string',
        ];

        return $rules;
    }
}