<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    protected function redirectTo($request): ?string
    {
        if (! $request->expectsJson()) {

            // Detecta se a rota pertence ao grupo "agent"
            if ($request->is('dashboard*') || $request->routeIs('agent.*')) {
                return route('agent.page'); // Página de login dos agentes
            }

            // Caso contrário, redireciona pro login normal de cidadão
            return route('login.page');
        }

        return null;
    }
}
