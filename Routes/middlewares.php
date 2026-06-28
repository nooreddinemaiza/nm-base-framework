<?php

use Core\Routing\Http\Request;
use Core\Routing\Http\Response;
use Core\System\Session;
use Core\Routing\Router;

/**
 * @var Router $router
 */
$router->middleware('auth', function (Request $request, Closure $next) {
    if (!Session::isAuthenticated()) {
        return Response::redirect('/login', 302);
    }
    return $next($request);
});