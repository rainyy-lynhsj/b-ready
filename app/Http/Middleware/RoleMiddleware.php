<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $roles = array_merge(...array_map(fn ($role) => explode(',', $role), $roles));

        if (! $request->user()) {
            abort(403);
        }

        // Administrators have full oversight across all platform workspaces
        if ($request->user()->isAdmin()) {
            return $next($request);
        }

        if (! in_array($request->user()->role, $roles, true)) {
            $currentRole = ucfirst($request->user()->role);
            $requiredRoles = implode(' or ', array_map('ucfirst', $roles));

            if ($request->expectsJson()) {
                abort(403, "This workspace requires a {$requiredRoles} account.");
            }

            return response()->view('errors.workspace-access', compact('currentRole', 'requiredRoles'), 403);
        }

        return $next($request);
    }
}
