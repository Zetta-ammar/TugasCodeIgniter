<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->match(['get', 'post'], 'admin', 'Admin::index');
$routes->get('admin/article', 'Admin::articleList');
$routes->match(['get', 'post'], 'admin/article/create', 'Admin::articleCreate');
$routes->match(['get', 'post'], 'admin/article/edit/(:num)', 'Admin::articleEdit/$1');
$routes->get('admin/article/delete/(:num)', 'Admin::articleDelete/$1');
$routes->match(['get', 'post'], 'admin/feedback', 'Admin::feedback');
// $routes->get('blog', 'Admin::blogUtama');
$routes->match(['get', 'post'], 'blog', 'Admin::blogUtama');
