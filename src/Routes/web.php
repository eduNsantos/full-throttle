<?php

namespace App\Routes;

$router = new Router();

$router->get('/teste', function() {
    return "Rota de teste 1";
});

$router->get('/post', function() {
    return "Rota de teste 2";
});

echo $router->dispatch(
    $_SERVER['REQUEST_METHOD'],
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)
);
