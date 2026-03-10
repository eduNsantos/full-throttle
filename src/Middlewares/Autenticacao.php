<?php

namespace App\Middlewares;

class Autenticacao extends AbstractMiddleware {
    public function handle($request, $next)
    {
        // Lógica de autenticação
        if (!isset($request['user'])) {
            return "Usuário não autenticado";
        }

        return $next($request);
    }
}
