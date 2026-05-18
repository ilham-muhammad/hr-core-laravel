<?php

namespace App\Http\Controllers\Api\HrCore;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\HrCore\ChangeRequestRequest;
use App\Models\HrChangeRequest;
use App\Models\HrChangeRequestItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChangeRequestController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = HrChangeRequest::with(['employee', 'submittedBy', 'items']);

        if ($request->has('employee_id')) {
            $query->where('employee_id', $request->get('employee_id'));
        }
        if ($request->has('request_status')) {
            $query->where('request_status', $request->get('request_status'));
        }
        if ($request->has('request_type')) {
            $query->where('request_type', $request->get('request_type'));
        }

        $requests = $query->orderBy('created_at', 'desc')->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $requests->items(),
            'meta' => [
                'current_page' => $requests->currentPage(),
                'last_page' => $requests->lastPage(),
                'per_page' => $requests->perPage(),
                'total' => $requests->total(),
            ],
        ]);
    }

    public function show(string $id): JsonResponse
    {
        $changeRequest = HrChangeRequest::with([
            'employee', 'items', 'submittedBy',
            'currentOrgUnit', 'targetOrgUnit',
            'currentPosition', 'targetPosition',
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $changeRequest,
        ]);
    }

    public function store(ChangeRequestRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['submitted_by'] = $request->user()->id;
        $data['request_number'] = 'CR-' . strtoupper(Str::random(8));

        $items = $data['items'] ?? [];
        unset($data['items']);

        $changeRequest = HrChangeRequest::create($data);

        foreach ($items as $item) {
            HrChangeRequestItem::create(array_merge(
                ['change_request_id' => $changeRequest->id],
                $item
            ));
        }

        return response()->json([
            'success' => true,
            'data' => $changeRequest->load('items'),
            'message' => 'Change request created successfully',
        ], 201);
    }

    public function update(ChangeRequestRequest $request, string $id): JsonResponse
    {
        $changeRequest = HrChangeRequest::findOrFail($id);

        if ($changeRequest->request_status !== 'draft') {
            return response()->json([
                'success' => false,
                'message' => 'Only draft requests can be updated',
            ], 422);
        }

        $data = $request->validated();
        $items = $data['items'] ?? [];
        unset($data['items']);

        $changeRequest->update($data);

        if (!empty($items)) {
            $changeRequest->items()->delete();
            foreach ($items as $item) {
                HrChangeRequestItem::create(array_merge(
                    ['change_request_id' => $changeRequest->id],
                    $item
                ));
            }
        }

        return response()->json([
            'success' => true,
            'data' => $changeRequest->fresh()->load('items'),
            'message' => 'Change request updated successfully',
        ]);
    }

    public function destroy(Request $request, string $id): JsonResponse
    {
        $changeRequest = HrChangeRequest::findOrFail($id);

        if ($changeRequest->request_status !== 'draft') {
            return response()->json([
                'success' => false,
                'message' => 'Only draft requests can be deleted',
            ], 422);
        }

        $changeRequest->items()->delete();
        $changeRequest->delete();

        return response()->json([
            'success' => true,
            'message' => 'Change request deleted successfully',
        ]);
    }

    public function submit(string $id): JsonResponse
    {
        $changeRequest = HrChangeRequest::findOrFail($id);
        $changeRequest->update([
            'request_status' => 'submitted',
            'submitted_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'data' => $changeRequest->fresh(),
            'message' => 'Change request submitted',
        ]);
    }

    public function review(Request $request, string $id): JsonResponse
    {
        $changeRequest = HrChangeRequest::findOrFail($id);
        $changeRequest->update([
            'request_status' => 'under_review',
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'data' => $changeRequest->fresh(),
            'message' => 'Change request marked under review',
        ]);
    }

    public function approve(Request $request, string $id): JsonResponse
    {
        $changeRequest = HrChangeRequest::findOrFail($id);
        $changeRequest->update([
            'request_status' => 'approved',
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'data' => $changeRequest->fresh(),
            'message' => 'Change request approved',
        ]);
    }

    public function reject(Request $request, string $id): JsonResponse
    {
        $changeRequest = HrChangeRequest::findOrFail($id);
        $changeRequest->update([
            'request_status' => 'rejected',
            'rejected_by' => $request->user()->id,
            'rejected_at' => now(),
            'rejection_reason' => $request->get('reason', 'Rejected'),
        ]);

        return response()->json([
            'success' => true,
            'data' => $changeRequest->fresh(),
            'message' => 'Change request rejected',
        ]);
    }

    public function apply(Request $request, string $id): JsonResponse
    {
        $changeRequest = HrChangeRequest::with('items')->findOrFail($id);

        if ($changeRequest->request_status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Only approved requests can be applied',
            ], 422);
        }

        $changeRequest->update(['request_status' => 'applied']);

        return response()->json([
            'success' => true,
            'data' => $changeRequest->fresh(),
            'message' => 'Changes applied to employee record',
        ]);
    }
}