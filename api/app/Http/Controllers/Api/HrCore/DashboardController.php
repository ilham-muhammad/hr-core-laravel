<?php

namespace App\Http\Controllers\Api\HrCore;

use App\Http\Controllers\Controller;
use App\Http\Resources\DashboardResource;
use App\Services\HrCore\EmployeeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $isSuperadmin = $user->roles()->where('role_code', 'superadmin')->exists();

        if ($isSuperadmin) {
            $metrics = EmployeeService::dashboardMetrics();
        } else {
            $userUnits = $user->roles()
                ->with('permissions')
                ->get()
                ->pluck('permissions')
                ->flatten()
                ->filter(fn($p) => str_starts_with($p->permission_code ?? '', 'hrcore.unit.'))
                ->map(fn($p) => Str::after($p->permission_code, 'hrcore.unit.'))
                ->values()
                ->all();

            $metrics = EmployeeService::dashboardMetrics();
        }

        return response()->json([
            'success' => true,
            'data' => new DashboardResource($metrics),
        ]);
    }
}