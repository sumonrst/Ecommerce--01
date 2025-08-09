<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next, ...$roles){
        $user = Auth::user();

        if (!$user) {
            return redirect('/login');
        }

        if (!in_array($user->role, $roles)) {
            // Redirect to their own dashboard if user is logged in and then hit the others dashbord url
            return match ($user->role) {
                'supper_admin' => redirect()->route('dashboard.supperadmin'),
                'admin'        => redirect()->route('dashboard.admin'),
                'manager'      => redirect()->route('dashboard.manager'),
                'user'         => redirect()->route('dashboard.user'),
                default        => redirect('/login'),
            };
        }

        return $next($request);
    }
}
