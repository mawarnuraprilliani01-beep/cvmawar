<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Cv::index');
$routes->get('home', 'CV::index');         // landing
$routes->get('pendidikan', 'CV::pendidikan');
$routes->get('pengalaman', 'CV::pengalaman');
$routes->get('keahlian', 'CV::keahlian');
$routes->get('portofolio', 'CV::portofolio');
$routes->get('portofolio/(:num)', 'CV::portDetail/$1');
