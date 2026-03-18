<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('usuarios', 'Usuarios::index');
$routes->post('usuarios', 'Usuarios::store');
$routes->get('usuarios/reportes', 'Usuarios::reportes');
$routes->get('usuarios/reportes/json', 'Usuarios::reportesJson');
$routes->get('usuarios/exportar-excel', 'Usuarios::exportarExcel');
$routes->get('usuarios/(:num)', 'Usuarios::show/$1');
$routes->get('usuarios/(:num)/editar', 'Usuarios::edit/$1');
$routes->post('usuarios/(:num)/editar', 'Usuarios::update/$1');
$routes->post('usuarios/(:num)/eliminar', 'Usuarios::delete/$1');

$routes->get('api/codigo-postal/(:segment)', 'Api::codigoPostal/$1');
