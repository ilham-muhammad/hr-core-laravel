<?php

namespace App\Http\Middleware\HrCore;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PermissionMiddleware
{
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $isSuperadmin = $user->roles()->where('role_code', 'superadmin')->exists();

        if ($isSuperadmin || $user->hasPermission($permission)) {
            return $next($request);
        }

        return response()->json([
            'success' => false,
            'message' => 'Forbidden: insufficient permissions',
        ], 403);
    }
}