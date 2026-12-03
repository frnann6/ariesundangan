<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

service('auth')->routes($routes);

$routes->get('customer/dashboard', 'CustomerDashboard::index', ['filter' => 'group:customer']);
$routes->get('admin/dashboard', 'AdminDashboard::index', ['filter' => 'permission:admin.access']);

$routes->get('api/invitations/(:segment)/messages', 'InvitationMessages::index/$1');
$routes->post('api/invitations/(:segment)/messages', 'InvitationMessages::create/$1');
$routes->post('api/invitations/(:segment)/messages/(:num)/replies', 'InvitationMessages::createReply/$1/$2');

$routes->get('catalogs/(:segment)', 'Catalogs::show/$1');
$routes->get('(:segment)', 'Invitation::show/$1');
