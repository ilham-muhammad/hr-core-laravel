<?php

namespace App\Services\HrCore;

use App\Models\OrgUnit;
use Illuminate\Support\Collection;

class OrganizationService
{
    public static function buildTree(): Collection
    {
        return OrgUnit::with(['parent', 'headEmployee'])
            ->active()
            ->orderBy('sort_order')
            ->get()
            ->groupBy('parent_unit_id');
    }

    public static function tree(): array
    {
        $allUnits = OrgUnit::with(['headEmployee', 'children'])
            ->active()
            ->orderBy('sort_order')
            ->get();

        $roots = $allUnits->filter(fn($u) => $u->parent_unit_id === null)->values();

        return $roots->map(function ($unit) use ($allUnits) {
            return self::buildNode($unit, $allUnits);
        })->values()->all();
    }

    private static function buildNode(OrgUnit $unit, Collection $allUnits): array
    {
        $children = $allUnits->filter(fn($u) => $u->parent_unit_id === $unit->id)->values();

        return [
            'id' => $unit->id,
            'unit_code' => $unit->unit_code,
            'unit_name' => $unit->unit_name,
            'unit_type' => $unit->unit_type,
            'unit_short_name' => $unit->unit_short_name,
            'description' => $unit->description,
            'cost_center' => $unit->cost_center,
            'business_segment' => $unit->business_segment,
            'is_active' => $unit->is_active,
            'sort_order' => $unit->sort_order,
            'effective_date' => $unit->effective_date,
            'head_employee' => $unit->headEmployee ? [
                'id' => $unit->headEmployee->id,
                'full_name' => $unit->headEmployee->full_name,
            ] : null,
            'children' => $children->map(fn($c) => self::buildNode($c, $allUnits))->values()->all(),
        ];
    }
}