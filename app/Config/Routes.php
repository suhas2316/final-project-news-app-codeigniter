<?php

use CodeIgniter\Router\RouteCollection;
use App\Controllers\News;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');
$routes->get('login', 'Login::index');
$routes->post('login', 'Login::authenticate');
$routes->get('logout', 'Login::logout');
$routes->get('register', 'Register::index');
$routes->post('register/create', 'Register::create');
$routes->get('news', [News::class, 'index']);
$routes->get('news/new', [News::class, 'new']);
$routes->post('news', [News::class, 'create']);

$routes->get('news/edit/(:num)', [News::class, 'edit/$1']);
$routes->post('news/update/(:num)', [News::class, 'update/$1']);
$routes->post('news/delete/(:num)', [News::class, 'delete/$1']);

$routes->get('news/(:segment)', [News::class, 'show/$1']);

// Keep these if you already have the Pages controller.
$routes->get('pages', 'Pages::index');
$routes->get('pages/(:segment)', 'Pages::view/$1');
