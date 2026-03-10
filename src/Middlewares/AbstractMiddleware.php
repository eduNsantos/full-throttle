<?php

namespace App\Middlewares;

class AbstractMiddleware {
    abstract public function handle($request, $next);
}
