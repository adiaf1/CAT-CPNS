<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an authentication attempt.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau password salah.']);
        }

        // Regenerate session ID to prevent session fixation.
        $request->session()->regenerate();

        $user = Auth::user();

        // Single-device login: simpan ID sesi saat ini (setelah regenerate).
        $user->forceFill([
            'active_session_id' => $request->session()->getId(),
        ])->save();

        return redirect($this->homeForRole($user->role));
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user) {
            // Kosongkan active_session_id agar sesi lain tidak lagi valid.
            $user->forceFill(['active_session_id' => null])->save();
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    /**
     * Determine the post-login redirect path based on the user's role.
     */
    protected function homeForRole(?string $role): string
    {
        return $role === 'admin' ? '/admin/dashboard' : '/peserta/dashboard';
    }
}
