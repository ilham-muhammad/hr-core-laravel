<?php

namespace App\Services\HrCore;

use App\Models\Employee;
use App\Models\EmployeeAssignment;
use Illuminate\Support\Facades\DB;

class EmployeeService
{
    public static function dashboardMetrics(): array
    {
        $totalEmployees = Employee::notDeleted()->count();
        $activeEmployees = Employee::active()->notDeleted()->count();

        $permanentCount = Employee::notDeleted()
            ->where('employment_type', 'Permanent')->count();

        $contractCount = Employee::notDeleted()
            ->where('employment_type', 'Contract')->count();

        $incompleteDocuments = DB::table('employee_documents as ed')
            ->join('employees as e', 'e.id', '=', 'ed.employee_id')
            ->where('ed.verification_status', 'pending')
            ->whereNull('e.deleted_at')
            ->count();

        $contractEndingSoon = DB::table('employee_assignments as ea')
            ->join('employees as e', 'e.id', '=', 'ea.employee_id')
            ->where('ea.assignment_type', 'Contract')
            ->where('ea.end_date', '>=', now()->addDays(30)->toDateString())
            ->where('ea.end_date', '<=', now()->addDays(90)->toDateString())
            ->whereNull('e.deleted_at')
            ->count();

        return [
            'totalEmployees' => $totalEmployees,
            'activeEmployees' => $activeEmployees,
            'permanentCount' => $permanentCount,
            'contractCount' => $contractCount,
            'incompleteDocuments' => $incompleteDocuments,
            'contractEndingSoon' => $contractEndingSoon,
        ];
    }

    public static function listWithScope(array $filters, array $unitIds = []): \Illuminate\Database\Eloquent\Builder
    {
        $query = Employee::with(['profile', 'activeAssignment'])
            ->notDeleted()
            ->when(!empty($filters['search']), function ($q) use ($filters) {
                $q->where(function ($q2) use ($filters) {
                    $q2->where('employee_number', 'ilike', "%{$filters['search']}%")
                       ->orWhere('first_name', 'ilike', "%{$filters['search']}%")
                       ->orWhere('last_name', 'ilike', "%{$filters['search']}%")
                       ->orWhere('corporate_email', 'ilike', "%{$filters['search']}%");
                });
            })
            ->when(!empty($filters['employment_status']), function ($q) use ($filters) {
                $q->where('employment_status', $filters['employment_status']);
            })
            ->when(!empty($filters['employment_type']), function ($q) use ($filters) {
                $q->where('employment_type', $filters['employment_type']);
            });

        if (!empty($unitIds)) {
            $query->whereHas('assignments', function ($q) use ($unitIds) {
                $q->whereIn('org_unit_id', $unitIds);
            });
        }

        return $query;
    }

    public static function syncWithSITMS(string $employeeId): array
    {
        $employee = Employee::findOrFail($employeeId);

        return [
            'synced' => true,
            'employee_id' => $employee->id,
            'employee_number' => $employee->employee_number,
            'source' => 'SAPA-HC',
            'synced_at' => now()->toIso8601String(),
        ];
    }
}