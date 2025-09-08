<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Vérifie que l’utilisateur a bien un rôle
        if (! $request->user() || ! $request->user()->role) {
            return response()->json(['error' => 'Aucun rôle assigné'], 403);
        }

        // Vérifie si le rôle de l’utilisateur correspond aux rôles attendus
        if (! in_array($request->user()->role->name, $roles)) {
            return response()->json([
                'error' => 'Accès non autorisé',
                'user_role' => $request->user()->role->name,
                'expected_roles' => $roles
            ], 403);
        }

        return $next($request);
    }
}
