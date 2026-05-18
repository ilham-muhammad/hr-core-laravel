<?php

namespace App\Http\Controllers\Api\HrCore;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\HrCore\MasterDataRequest;
use App\Models\HrMasterSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MasterDataController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = HrMasterSetting::active();

        if ($request->has('category')) {
            $query->where('category', $request->get('category'));
        }
        if ($request->has('setting_type')) {
            $query->where('setting_type', $request->get('setting_type'));
        }

        $settings = $query->orderBy('category')->orderBy('setting_key')->get();

        return response()->json([
            'success' => true,
            'data' => $settings->groupBy('category')->map(function ($items) {
                return $items->values();
            }),
        ]);
    }

    public function show(string $id): JsonResponse
    {
        $setting = HrMasterSetting::active()->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $setting,
        ]);
    }

    public function store(MasterDataRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['created_by'] = $request->user()->id;

        $setting = HrMasterSetting::create($data);

        return response()->json([
            'success' => true,
            'data' => $setting,
            'message' => 'Master setting created successfully',
        ], 201);
    }

    public function update(MasterDataRequest $request, string $id): JsonResponse
    {
        $setting = HrMasterSetting::findOrFail($id);
        $setting->update($request->validated());

        return response()->json([
            'success' => true,
            'data' => $setting->fresh(),
            'message' => 'Master setting updated successfully',
        ]);
    }

    public function destroy(Request $request, string $id): JsonResponse
    {
        $setting = HrMasterSetting::findOrFail($id);
        $setting->delete();

        return response()->json([
            'success' => true,
            'message' => 'Master setting deleted successfully',
        ]);
    }
}