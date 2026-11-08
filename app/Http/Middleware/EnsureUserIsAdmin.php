<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Deja pasar solo a los usuarios con rol admin.
 */
class EnsureUserIsAdmin
{
    /**
     * Maneja una petición entrante.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null || $user->role !== 'admin') {
            return redirect()
                ->route('index')
                ->with('feedback.message', 'No tenés permiso para entrar al panel de administración.')
                ->with('feedback.type', 'danger');
        }

        return $next($request);
    }
}
