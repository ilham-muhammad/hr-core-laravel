<?php

namespace App\Http\Controllers\Api\HrCore;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\HrCore\OrgUnitRequest;
use App\Http\Resources\OrgUnitResource;
use App\Http\Resources\OrgUnitTreeResource;
use App\Models\OrgUnit;
use App\Services\HrCore\OrganizationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrganizationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = OrgUnit::with(['parent', 'headEmployee'])
            ->active()
            ->orderBy('sort_order');

        if ($request->has('type')) {
            $query->where('unit_type', $request->get('type'));
        }

        $units = $query->get();

        return response()->json([
            'success' => true,
            'data' => OrgUnitResource::collection($units),
        ]);
    }

    public function tree(Request $request): JsonResponse
    {
        $tree = OrganizationService::tree();

        return response()->json([
            'success' => true,
            'data' => $tree,
        ]);
    }

    public function show(string $id): JsonResponse
    {
        $unit = OrgUnit::with(['parent', 'headEmployee', 'children'])
            ->active()
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new OrgUnitResource($unit),
        ]);
    }

    public function store(OrgUnitRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['created_by'] = $request->user()->id;

        $unit = OrgUnit::create($data);

        return response()->json([
            'success' => true,
            'data' => new OrgUnitResource($unit),
            'message' => 'Org unit created successfully',
        ], 201);
    }

    public function update(OrgUnitRequest $request, string $id): JsonResponse
    {
        $unit = OrgUnit::findOrFail($id);
        $unit->update($request->validated());

        return response()->json([
            'success' => true,
            'data' => new OrgUnitResource($unit->fresh()),
            'message' => 'Org unit updated successfully',
        ]);
    }

    public function destroy(Request $request, string $id): JsonResponse
    {
        $unit = OrgUnit::findOrFail($id);
        $unit->delete();

        return response()->json([
            'success' => true,
            'message' => 'Org unit deleted successfully',
        ]);
    }
}