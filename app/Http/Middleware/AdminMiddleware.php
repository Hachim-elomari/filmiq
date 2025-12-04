<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Vérifie que l'utilisateur est connecté et a le rôle ADMIN.
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check() || Auth::user()->user_role !== 'ADMIN') {
            // On peut aussi faire un redirect()->route('home')
            abort(403, 'Accès réservé aux administrateurs.');
        }

        return $next($request);
    }
}
