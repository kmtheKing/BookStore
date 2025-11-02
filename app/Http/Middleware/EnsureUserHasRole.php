<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     *
     * Accepts a single role or a pipe-separated list (e.g. "admin|seller").
     * Supports enum-backed roles or plain strings.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  $role
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, ?string $role = null): Response
    {
        // If no role requirement provided, allow through (this middleware expects a parameter)
        if (empty($role)) {
            return $next($request);
        }

        $user = $request->user();

        // Not authenticated (auth middleware should normally run first)
        if (!$user) {
            abort(403, 'Unauthorized action.');
        }

        // Allow specifying multiple roles using pipe or comma separators
        $allowed = preg_split('/[|,]/', $role);
        $allowed = array_map('trim', $allowed);

        // Normalize user's role to a string value.
        // Support enum-backed roles (BackedEnum), plain UnitEnum, objects with __toString,
        // and plain string values.
        $userRole = $user->role ?? null;
        $userRoleValue = null;

        if (is_object($userRole)) {
            // Backed enums (e.g. enum Role: string) expose ->value
            if ($userRole instanceof \BackedEnum) {
                $userRoleValue = $userRole->value;
            }
            // Pure enums (UnitEnum) expose ->name
            elseif ($userRole instanceof \UnitEnum) {
                $userRoleValue = $userRole->name;
            }
            // Objects that implement __toString
            elseif (method_exists($userRole, '__toString')) {
                $userRoleValue = (string) $userRole;
            }
            // Fallback: leave as null so it will fail authorization
        } else {
            // Not an object: cast scalars to string (null -> null)
            $userRoleValue = $userRole !== null ? (string) $userRole : null;
        }

        if (!in_array($userRoleValue, $allowed, true)) {
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
}
