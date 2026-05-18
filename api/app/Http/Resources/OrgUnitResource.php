<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrgUnitResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'unit_code' => $this->unit_code,
            'unit_name' => $this->unit_name,
            'unit_short_name' => $this->unit_short_name,
            'unit_type' => $this->unit_type,
            'description' => $this->description,
            'parent_unit_id' => $this->parent_unit_id,
            'head_employee_id' => $this->head_employee_id,
            'cost_center' => $this->cost_center,
            'business_segment' => $this->business_segment,
            'is_active' => $this->is_active,
            'sort_order' => $this->sort_order,
            'effective_date' => $this->effective_date?->format('Y-m-d'),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
            'parent' => $this->whenLoaded('parent', function () {
                return $this->parent ? [
                    'id' => $this->parent->id,
                    'unit_code' => $this->parent->unit_code,
                    'unit_name' => $this->parent->unit_name,
                ] : null;
            }),
            'head_employee' => $this->whenLoaded('headEmployee', function () {
                return $this->headEmployee ? [
                    'id' => $this->headEmployee->id,
                    'full_name' => $this->headEmployee->full_name,
                ] : null;
            }),
        ];
    }
}