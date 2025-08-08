<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Dashboard::index');
$routes->get('/kpi', 'Kpi::index');
$routes->get('kpi/create', 'Kpi::create');
$routes->post('kpi/store', 'Kpi::store');
$routes->get('kpi/edit/(:num)', 'Kpi::edit/$1');
$routes->post('kpi/update', 'Kpi::update');
$routes->get('kpi/delete/(:num)', 'Kpi::delete/$1');
$routes->get('/kpi/hitung', 'Kpi::hitung');
$routes->get('/kpi/chart', 'Kpi::chart');

