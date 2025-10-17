<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

//Desplegar la vista
$routes->get('websocket', 'WebSocketController::index');
$routes->get('averias', 'AveriasController::listar');
$routes->get('averias/registrar', 'AveriasController::registro');
$routes->post('averias/guardar', 'AveriasController::guardar');
$routes->get('averias/eliminar/(:num)', 'AveriasController::eliminar/$1');