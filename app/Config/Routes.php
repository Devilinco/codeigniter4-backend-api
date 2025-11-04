<?php

use CodeIgniter\Router\RouteCollection;

$routes->group('api', function (RouteCollection $routes) {
    $routes->get('users', 'Api\UserController::index');
    $routes->post('users', 'Api\UserController::create');
});

// /**
//  * @var RouteCollection $routes
//  */
// $routes->get('/', 'Home::index');