<?php

namespace App\Http\Controllers\Api\HrCore;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\HrCore\PositionRequest;
use App\Http\Resources\PositionResource;
use App\Models\Position;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Position::with(['jobFamily', 'jobFunction', 'jobGrade'])
            ->active();

        if ($request->has('unit_id')) {
            $query->where('org_unit_id', $request->get('unit_id'));
        }
        if ($request->has('job_family_id')) {
            $query->where('job_family_id', $request->get('job_family_id'));
        }
        if ($request->has('grade_id')) {
            $query->where('job_grade_id', $request->get('grade_id'));
        }
        if ($request->has('status')) {
            $query->where('is_active', $request->get('status') === 'active');
        }

        $positions = $query->orderBy('position_title')->get();

        return response()->json([
            'success' => true,
            'data' => PositionResource::collection($positions),
        ]);
    }

    public function show(string $id): JsonResponse
    {
        $position = Position::with(['jobFamily', 'jobFunction', 'jobGrade', 'orgUnit'])
            ->active()
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new PositionResource($position),
        ]);
    }

    public function store(PositionRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['created_by'] = $request->user()->id;

        $position = Position::create($data);

        return response()->json([
            'success' => true,
            'data' => new PositionResource($position->load(['jobFamily', 'jobFunction', 'jobGrade'])),
            'message' => 'Position created successfully',
        ], 201);
    }

    public function update(PositionRequest $request, string $id): JsonResponse
    {
        $position = Position::findOrFail($id);
        $position->update($request->validated());

        return response()->json([
            'success' => true,
            'data' => new PositionResource($position->fresh()->load(['jobFamily', 'jobFunction', 'jobGrade'])),
            'message' => 'Position updated successfully',
        ]);
    }

    public function destroy(Request $request, string $id): JsonResponse
    {
        $position = Position::findOrFail($id);
        $position->delete();

        return response()->json([
            'success' => true,
            'message' => 'Position deleted successfully',
        ]);
    }
}