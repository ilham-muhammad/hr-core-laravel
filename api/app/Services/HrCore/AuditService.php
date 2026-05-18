<?php

namespace App\Services\HrCore;

use App\Models\HrAuditLog;
use Illuminate\Support\Facades\Log;

class AuditService
{
    public static function log(
        string $entityType,
        ?string $entityId,
        ?string $employeeId,
        string $action,
        ?string $fieldName = null,
        ?string $oldValue = null,
        ?string $newValue = null,
        ?string $performedBy = null,
        ?string $remarks = null
    ): void {
        try {
            HrAuditLog::create([
                'user_id' => $performedBy,
                'action' => $action,
                'entity_type' => $entityType,
                'entity_id' => $entityId,
                'old_value' => $oldValue ? json_encode($oldValue) : null,
                'new_value' => $newValue ? json_encode($newValue) : null,
                'change_reason' => $remarks,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'session_id' => session()->getId(),
                'request_id' => uniqid('req_'),
            ]);
        } catch (\Throwable $e) {
            Log::error('Audit log failed', ['error' => $e->getMessage()]);
        }
    }
}