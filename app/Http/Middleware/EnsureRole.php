<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pemakaian di route:  ->middleware('role:panitia')
 * Harus dipasang setelah middleware "auth".
 */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! in_array($user->role, $roles, true)) {
            // Arahkan ke halaman yang memang boleh dibuka oleh peran ini.
            return redirect($user ? $user->homeUrl() : route('login'))
                ->with('error', __('Anda tidak memiliki akses ke halaman tersebut.'));
        }

        return $next($request);
    }
}