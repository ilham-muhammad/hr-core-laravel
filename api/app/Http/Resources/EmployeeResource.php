<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'employee_number' => $this->employee_number,
            'first_name' => $this->first_name,
            'middle_name' => $this->middle_name,
            'last_name' => $this->last_name,
            'full_name' => $this->full_name,
            'preferred_name' => $this->preferred_name,
            'national_id' => $this->national_id,
            'gender' => $this->gender,
            'date_of_birth' => $this->date_of_birth?->format('Y-m-d'),
            'marital_status' => $this->marital_status,
            'nationality' => $this->nationality,
            'birth_country' => $this->birth_country,
            'birth_city' => $this->birth_city,
            'is_active' => $this->is_active,
            'hire_date' => $this->hire_date?->format('Y-m-d'),
            'termination_date' => $this->termination_date?->format('Y-m-d'),
            'termination_reason' => $this->termination_reason,
            'current_status' => $this->current_status,
            'employment_type' => $this->employment_type,
            'employment_status' => $this->employment_status,
            'corporate_email' => $this->corporate_email,
            'source_system' => $this->source_system,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
            'profile' => $this->whenLoaded('profile', function () {
                return [
                    'id' => $this->profile->id,
                    'personal_email' => $this->profile->personal_email,
                    'work_email' => $this->profile->work_email,
                    'phone_mobile' => $this->profile->phone_mobile,
                    'phone_home' => $this->profile->phone_home,
                    'phone_work' => $this->profile->phone_work,
                    'emergency_contact_name' => $this->profile->emergency_contact_name,
                    'emergency_contact_phone' => $this->profile->emergency_contact_phone,
                    'emergency_contact_relationship' => $this->profile->emergency_contact_relationship,
                    'blood_type' => $this->profile->blood_type,
                    'height_cm' => $this->profile->height_cm,
                    'weight_kg' => $this->profile->weight_kg,
                    'religion' => $this->profile->religion,
                    'driving_license_number' => $this->profile->driving_license_number,
                    'driving_license_expiry' => $this->profile->driving_license_expiry?->format('Y-m-d'),
                    'profile_image_url' => $this->profile->profile_image_url,
                ];
            }),
            'active_assignment' => $this->whenLoaded('activeAssignment', function () {
                if (!$this->activeAssignment) return null;
                return [
                    'id' => $this->activeAssignment->id,
                    'org_unit_id' => $this->activeAssignment->org_unit_id,
                    'position_id' => $this->activeAssignment->position_id,
                    'employment_type' => $this->activeAssignment->employment_type,
                    'is_primary' => $this->activeAssignment->is_primary,
                    'start_date' => $this->activeAssignment->start_date?->format('Y-m-d'),
                    'end_date' => $this->activeAssignment->end_date?->format('Y-m-d'),
                    'status' => $this->activeAssignment->status,
                    'org_unit' => $this->activeAssignment->orgUnit ? [
                        'id' => $this->activeAssignment->orgUnit->id,
                        'unit_code' => $this->activeAssignment->orgUnit->unit_code,
                        'unit_name' => $this->activeAssignment->orgUnit->unit_name,
                    ] : null,
                    'position' => $this->activeAssignment->position ? [
                        'id' => $this->activeAssignment->position->id,
                        'position_code' => $this->activeAssignment->position->position_code,
                        'position_title' => $this->activeAssignment->position->position_title,
                    ] : null,
                ];
            }),
        ];
    }
}