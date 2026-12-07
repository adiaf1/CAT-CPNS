<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     * @param  string  $role  Required role, e.g. "admin" or "peserta".
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(403);
        }

        if ($user->role !== $role) {
            // Bukan role yang tepat: kembalikan ke dashboard masing-masing.
            return redirect($this->homeForRole($user->role));
        }

        return $next($request);
    }

    /**
     * Determine the dashboard path based on the user's role.
     */
    protected function homeForRole(?string $role): string
    {
        return $role === 'admin' ? '/admin/dashboard' : '/peserta/dashboard';
    }
}
