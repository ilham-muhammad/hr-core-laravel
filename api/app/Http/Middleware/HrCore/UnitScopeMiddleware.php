<?php

namespace App\Http\Middleware\HrCore;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UnitScopeMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $isSuperadmin = $user->roles()->where('role_code', 'superadmin')->exists();

        $request->attributes->set('canAccessAllUnits', $isSuperadmin);

        if (!$isSuperadmin) {
            $unitScopeIds = $user->roles()
                ->with('permissions')
                ->get()
                ->pluck('permissions')
                ->flatten()
                ->filter(fn($p) => str_starts_with($p->permission_code ?? '', 'hrcore.unit.'))
                ->map(fn($p) => Str::after($p->permission_code, 'hrcore.unit.'))
                ->values()
                ->all();

            $request->attributes->set('unitScopeIds', $unitScopeIds);
        } else {
            $request->attributes->set('unitScopeIds', []);
        }

        return $next($request);
    }
}