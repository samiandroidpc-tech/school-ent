<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckUserStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Skip check for guests
        if (!$user) {
            return $next($request);
        }

        // Check if user is inactive
        if ($user->status === 'Inactive') {
            // Log out the user
            Auth::logout();
            
            // Invalidate session
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            // Return suspended view or redirect with message
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'تم تعليق حسابك. يرجى التواصل مع الإدارة.'
                ], 403);
            }

            return response()->view('livewire.suspended', [], 403);
        }

        return $next($request);
    }
}
