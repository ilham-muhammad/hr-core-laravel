<?php

namespace App\Http\Controllers\Api\HrCore;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\HrCore\LifecycleRequest;
use App\Models\EmployeeLifecycleEvent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LifecycleController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = EmployeeLifecycleEvent::with(['employee', 'approver']);

        if ($request->has('employee_id')) {
            $query->where('employee_id', $request->get('employee_id'));
        }
        if ($request->has('event_type')) {
            $query->where('event_type', $request->get('event_type'));
        }
        if ($request->has('status')) {
            $query->where('status', $request->get('status'));
        }

        $events = $query->orderBy('event_date', 'desc')->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $events->items(),
            'meta' => [
                'current_page' => $events->currentPage(),
                'last_page' => $events->lastPage(),
                'per_page' => $events->perPage(),
                'total' => $events->total(),
            ],
        ]);
    }

    public function show(string $id): JsonResponse
    {
        $event = EmployeeLifecycleEvent::with(['employee', 'approver'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $event,
        ]);
    }

    public function store(LifecycleRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['created_by'] = $request->user()->id;

        $event = EmployeeLifecycleEvent::create($data);

        return response()->json([
            'success' => true,
            'data' => $event->load(['employee', 'approver']),
            'message' => 'Lifecycle event created successfully',
        ], 201);
    }

    public function submit(Request $request, string $id): JsonResponse
    {
        $event = EmployeeLifecycleEvent::findOrFail($id);
        $event->update(['status' => 'submitted']);

        return response()->json([
            'success' => true,
            'data' => $event,
            'message' => 'Lifecycle event submitted for approval',
        ]);
    }

    public function approve(Request $request, string $id): JsonResponse
    {
        $event = EmployeeLifecycleEvent::findOrFail($id);
        $event->update([
            'status' => 'approved',
            'approver_employee_id' => $request->user()->employee->id ?? null,
            'approved_date' => now()->toDateString(),
        ]);

        return response()->json([
            'success' => true,
            'data' => $event,
            'message' => 'Lifecycle event approved',
        ]);
    }

    public function reject(Request $request, string $id): JsonResponse
    {
        $event = EmployeeLifecycleEvent::findOrFail($id);
        $event->update([
            'status' => 'rejected',
            'notes' => $request->get('reason', 'Rejected'),
        ]);

        return response()->json([
            'success' => true,
            'data' => $event,
            'message' => 'Lifecycle event rejected',
        ]);
    }

    public function apply(Request $request, string $id): JsonResponse
    {
        $event = EmployeeLifecycleEvent::findOrFail($id);

        if ($event->status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Only approved events can be applied',
            ], 422);
        }

        $event->update(['status' => 'applied']);

        return response()->json([
            'success' => true,
            'data' => $event,
            'message' => 'Lifecycle event applied successfully',
        ]);
    }
}