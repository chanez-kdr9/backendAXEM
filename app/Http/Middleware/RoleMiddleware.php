<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  ...$roles
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!$request->user()) {
            return response()->json([
                'success' => false,
                'message' => 'Non authentifié'
            ], 401);
        }

        // Convertir les rôles en tableau si c'est une chaîne avec virgules
        if (count($roles) === 1 && strpos($roles[0], ',') !== false) {
            $roles = explode(',', $roles[0]);
        }

        // Vérifier si l'utilisateur a un des rôles requis
        if (!in_array($request->user()->role, $roles)) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé. Rôle requis: ' . implode(' ou ', $roles)
            ], 403);
        }

        return $next($request);
    }
}

// À enregistrer dans app/Http/Kernel.php:
/*
protected $middlewareAliases = [
    // ...
    'role' => \App\Http\Middleware\RoleMiddleware::class,
];
*/