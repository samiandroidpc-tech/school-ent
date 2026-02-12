<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUserType
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$types): Response
    {
        $user = $request->user();
        if (!$user) {
            abort(403, 'Unauthorized access.');
        }

        // If no specific types are provided, check if the user has at least one role
        if (empty($types)) {
            if ($user->roles()->count() === 0 && empty($user->user_type)) {
                abort(403, 'Unauthorized access. No role assigned.');
            }
            return $next($request);
        }

        // Check if user has one of the required user_types (case-insensitive)
        $hasType = collect($types)->contains(function($type) use ($user) {
            return strtolower($user->user_type) === strtolower($type);
        });

        // Also check if user has one of the Spatie roles
        $hasRole = $user->hasAnyRole($types);

        if (!$hasType && !$hasRole) {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}
