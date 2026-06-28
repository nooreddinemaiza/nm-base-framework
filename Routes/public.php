<?php

use App\Controllers\AdminController;
use App\Controllers\HomeController;
use App\Controllers\LinkController;
use App\Workers\MainWorker;
use Core\Helper\Helper;
use Core\Routing\Http\Request;
use Core\Routing\Router;

/**
 * @var Router $router
 */
$router->group(['prefix' => '/'], function () use ($router) {
    $router->get("", function () {
        $homeController = new HomeController();
        return $homeController->home();
    })->name('home');
});
