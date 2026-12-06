<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStubAdmin
{
    /**
     * Temporary project-team convention:
     * session('current_user') must be an array containing ['role' => 'admin'].
     * Replace this check when the real authentication/role system is integrated.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $currentUser = $request->session()->get('current_user');

        if (!is_array($currentUser) || ($currentUser['role'] ?? null) !== 'admin') {
            abort(403, 'Only an admin can access menu management.');
        }

        return $next($request);
    }
}
