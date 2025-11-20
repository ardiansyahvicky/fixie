<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect('/signin');
        }

        // Prefer role check if available, fall back to is_admin
        $user = Auth::user();
        if (method_exists($user, 'getAttribute') && ($user->role ?? null)) {
            if ($user->role !== 'admin') {
                return redirect('/dasboar');
            }
        } else {
            if (!$user->is_admin) {
                return redirect('/dasboar');
            }
        }

        return $next($request);
    }
}
