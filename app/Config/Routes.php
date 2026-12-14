<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', 'Login::index');
$routes->post('/', 'Login::index');

//Login e cadastro
$routes->get('/login', 'Login::index');
$routes->post('/login', 'Login::index');

$routes->get('/cadastrar', 'Login::cadastrar');
$routes->post('/cadastrar', 'Login::cadastrar');

$routes->get('/inicio', 'PaginaInicial::index');

$routes->get('/admin/produtos', 'Admin\Produtos::index');

//Cadastrar, excluir e editar produto
$routes->get('/admin/produtos/cadastrar', 'Admin\Produtos::cadastrar');
$routes->post('/admin/produtos/cadastrar', 'Admin\Produtos::cadastrar');

$routes->get('/admin/produtos/editar/(:num)', 'Admin\Produtos::editar/$1');
$routes->post('/admin/produtos/editar/(:num)', 'Admin\Produtos::editar/$1');

$routes->get('admin/produtos/excluir/(:num)', 'Admin\Produtos::excluir/$1');

//Botão de Sair, exibir o produto, favoritos, contatos e sobre a loja.
$routes->get('/logout', 'Login::logout');

$routes->get('/produto/(:num)', 'ExibeProduto::detalhes/$1');

$routes->get('/favoritos', 'Favoritos::index');

$routes->get('/favoritos/alternar/(:num)', 'Favoritos::alternar/$1');

$routes->get('/contatos', 'Contatos::index');

$routes->get('/sobre', 'Sobre::index');
