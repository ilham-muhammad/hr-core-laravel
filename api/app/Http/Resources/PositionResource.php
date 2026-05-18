<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PositionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'position_code' => $this->position_code,
            'position_title' => $this->position_title,
            'position_level' => $this->position_level,
            'position_type' => $this->position_type,
            'description' => $this->description,
            'responsibilities' => $this->responsibilities,
            'requirements' => $this->requirements,
            'is_active' => $this->is_active,
            'head_count' => $this->head_count,
            'effective_date' => $this->effective_date?->format('Y-m-d'),
            'job_family' => $this->whenLoaded('jobFamily', function () {
                return $this->jobFamily ? [
                    'id' => $this->jobFamily->id,
                    'family_code' => $this->jobFamily->family_code,
                    'family_name' => $this->jobFamily->family_name,
                ] : null;
            }),
            'job_function' => $this->whenLoaded('jobFunction', function () {
                return $this->jobFunction ? [
                    'id' => $this->jobFunction->id,
                    'function_code' => $this->jobFunction->function_code,
                    'function_name' => $this->jobFunction->function_name,
                ] : null;
            }),
            'job_grade' => $this->whenLoaded('jobGrade', function () {
                return $this->jobGrade ? [
                    'id' => $this->jobGrade->id,
                    'grade_code' => $this->jobGrade->grade_code,
                    'grade_name' => $this->jobGrade->grade_name,
                    'grade_level' => $this->jobGrade->grade_level,
                ] : null;
            }),
            'org_unit' => $this->whenLoaded('orgUnit', function () {
                return $this->orgUnit ? [
                    'id' => $this->orgUnit->id,
                    'unit_code' => $this->orgUnit->unit_code,
                    'unit_name' => $this->orgUnit->unit_name,
                ] : null;
            }),
        ];
    }
}