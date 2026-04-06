<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

/*
 * ---------------------------------------------------------------
 * ROUTE DEFINITIONS
 * ---------------------------------------------------------------
 * Explicit routing only (auto-routing disabled for security).
 */

// Home
$routes->get('/', 'Home::index');

// Search (GET - no sensitive data in query string for banking)
$routes->get('search', 'Home::search');

// 404 fallback
$routes->set404Override();
