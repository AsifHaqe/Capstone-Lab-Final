<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UseStubCurrentUser
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            return $next($request);
        }

        abort_unless(app()->environment(['local', 'testing']), 404);

        $userId = $request->header('X-Current-User');
        $user = $userId
            ? User::findOrFail($userId)
            : User::where('email', 'member3.demo@example.test')->firstOrFail();

        Auth::setUser($user);

        return $next($request);
    }
}
