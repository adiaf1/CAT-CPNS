<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SingleSessionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * Pada setiap request user terautentikasi, bandingkan ID sesi saat ini
     * dengan `active_session_id`. Jika berbeda, paksa logout (single-device).
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $request->session()->getId() !== $user->active_session_id) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/login')
                ->with('error', 'Sesi Anda berakhir karena akun login di perangkat lain.');
        }

        return $next($request);
    }
}
