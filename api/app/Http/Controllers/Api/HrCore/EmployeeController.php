<?php

namespace App\Http\Controllers\Api\HrCore;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\HrCore\EmployeeRequest;
use App\Http\Resources\EmployeeResource;
use App\Http\Resources\EmployeeCollection;
use App\Models\Employee;
use App\Models\EmployeeProfile;
use App\Models\EmployeeAssignment;
use App\Services\HrCore\AuditService;
use App\Services\HrCore\EmployeeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EmployeeController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['search', 'unit_id', 'employment_status', 'employment_type']);
        $page = (int) $request->get('page', 1);
        $limit = min((int) $request->get('limit', 15), 100);

        $user = $request->user();
        $isSuperadmin = $user->roles()->where('role_code', 'superadmin')->exists();
        $unitIds = $isSuperadmin ? [] : self::getUnitScopeIds($user);

        $query = EmployeeService::listWithScope($filters, $unitIds);
        $paginated = $query->orderBy('created_at', 'desc')
            ->paginate($limit, ['*'], 'page', $page);

        return response()->json([
            'success' => true,
            'data' => new EmployeeCollection($paginated),
            'meta' => [
                'current_page' => $paginated->currentPage(),
                'last_page' => $paginated->lastPage(),
                'per_page' => $paginated->perPage(),
                'total' => $paginated->total(),
            ],
        ]);
    }

    public function show(string $id): JsonResponse
    {
        $employee = Employee::with(['profile', 'activeAssignment'])
            ->notDeleted()
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new EmployeeResource($employee),
        ]);
    }

    public function store(EmployeeRequest $request): JsonResponse
    {
        $data = $request->validated();
        $user = $request->user();

        $employee = DB::transaction(function () use ($data, $user) {
            $employee = Employee::create([
                'employee_number' => $data['employee_number'],
                'first_name' => $data['first_name'] ?? $data['full_name'],
                'last_name' => $data['last_name'] ?? '',
                'corporate_email' => $data['corporate_email'],
                'employment_type' => $data['employment_type'],
                'employment_status' => $data['employment_status'] ?? 'Active',
                'current_status' => $data['employment_status'] ?? 'Active',
                'is_active' => true,
                'source_system' => 'SAPA-HC',
                'created_by' => $user->id,
            ]);

            if (!empty($data['profile'])) {
                EmployeeProfile::create(array_merge(
                    ['employee_id' => $employee->id],
                    $data['profile']
                ));
            }

            AuditService::log(
                'Employee',
                $employee->id,
                $employee->id,
                'create',
                null, null, null,
                $user->id,
                'Employee created via API'
            );

            return $employee;
        });

        return response()->json([
            'success' => true,
            'data' => new EmployeeResource($employee->load(['profile', 'activeAssignment'])),
            'message' => 'Employee created successfully',
        ], 201);
    }

    public function update(EmployeeRequest $request, string $id): JsonResponse
    {
        $employee = Employee::notDeleted()->findOrFail($id);
        $data = $request->validated();
        $user = $request->user();

        DB::transaction(function () use ($employee, $data, $user) {
            $oldValues = $employee->only(array_keys($data));

            $employee->update($data);

            AuditService::log(
                'Employee',
                $employee->id,
                $employee->id,
                'update',
                implode(',', array_keys($data)),
                json_encode($oldValues),
                json_encode($data),
                $user->id,
                'Employee updated via API'
            );
        });

        return response()->json([
            'success' => true,
            'data' => new EmployeeResource($employee->load(['profile', 'activeAssignment'])),
            'message' => 'Employee updated successfully',
        ]);
    }

    public function destroy(Request $request, string $id): JsonResponse
    {
        $employee = Employee::notDeleted()->findOrFail($id);
        $employee->delete();

        AuditService::log(
            'Employee',
            $employee->id,
            $employee->id,
            'soft_delete',
            null, null, null,
            $request->user()->id,
            'Employee soft deleted via API'
        );

        return response()->json([
            'success' => true,
            'message' => 'Employee deleted successfully',
        ]);
    }

    public function sync(Request $request, string $id): JsonResponse
    {
        $result = EmployeeService::syncWithSITMS($id);

        return response()->json([
            'success' => true,
            'data' => $result,
        ]);
    }

    private static function getUnitScopeIds($user): array
    {
        return [];
    }
}