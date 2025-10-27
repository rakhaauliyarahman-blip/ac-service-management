<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Jika user sudah login, redirect sesuai role.
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();

            // Arahkan ke dashboard sesuai role
            return match ($user->role) {
                'admin' => redirect('/admin/dashboard'),
                'teknisi' => redirect('/teknisi/dashboard'),
                'client' => redirect('/client/dashboard'),
                default => redirect('/dashboard'),
            };
        }

        return $next($request);
    }
}
