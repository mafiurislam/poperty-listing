<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect(route('login'));
        }

        $user = Auth::user();

        // Check if user has one of the required roles
        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        // If not authorized, redirect based on user's actual role
        if ($user->role === 'super_admin') {
            return redirect(route('admin.dashboard'))->with('error', 'You do not have permission to access that section.');
        } elseif ($user->role === 'seller') {
            return redirect(route('seller.dashboard'))->with('error', 'You do not have permission to access that section.');
        }

        return redirect('/')->with('error', 'Unauthorized access.');
    }
}
