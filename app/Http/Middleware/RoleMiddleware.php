<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request and enforce RBAC.
     *
     * @param Closure(Request): Response $next
     * @param string ...$roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            return redirect()->guest('/login');
        }

        $user = Auth::user();

        // Admins have access to everything
        if ($user->isAdmin()) {
            return $next($request);
        }

        // Empty roles array means any authenticated user
        if (empty($roles)) {
            return $next($request);
        }

        // Support comma-separated strings like "agent,pseller"
        $allowedRoles = [];
        foreach ($roles as $role) {
            foreach (explode(',', $role) as $r) {
                $allowedRoles[] = trim($r);
            }
        }

        if (! in_array($user->role, $allowedRoles, true)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Forbidden: You do not have permission to access this resource.'], 403);
            }

            abort(403, 'Unauthorized action: Access restricted to authorized roles.');
        }

        return $next($request);
    }
}

