<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// Enable improved auto-routing (convenient for local/dev). Disable in production for security.
$routes->setAutoRoute(true);

// Make Dashboard the landing page
$routes->get('/', 'Dashboard::index');

// Visitors resource routes
$routes->resource('visitors');

// Dashboard
$routes->get('dashboard', 'Dashboard::index');
