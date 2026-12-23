<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $roleName = strtolower(trim((string) $request->user()?->role?->Role_Name));
        $allowedRoles = array_map(
            static fn (string $role): string => strtolower(trim($role)),
            $roles,
        );

        abort_unless(in_array($roleName, $allowedRoles, true), 403);

        return $next($request);
    }
}
