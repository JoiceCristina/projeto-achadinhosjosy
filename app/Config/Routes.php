<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

// Rotas de login e cadastro
$routes->match(['get', 'post'], 'login', 'Login::index');
$routes->match(['get', 'post'], 'cadastrar', 'Login::cadastrar');

$routes->get('admin', 'Admin\Home::index');
