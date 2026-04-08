<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Rute default untuk URL root
$routes->get('/', 'SvcController::index');

// Routes utama
$routes->get('/svc', 'SvcController::index');
$routes->get('/svc/test', 'SvcController::test');
$routes->get('/svc/debug', 'SvcController::debug');
$routes->get('/svc/test-probability', 'SvcController::testProbability');

// Routes untuk CSV Upload
$routes->get('/csv-upload', 'CsvUploadController::index');
$routes->post('/csv-upload/process', 'CsvUploadController::upload');
$routes->get('/csv-upload/download-template', 'CsvUploadController::downloadTemplate');

// Routes untuk SVC API
$routes->get('/svc/get-probability', 'SvcController::getProbability');
$routes->get('/svc/clear-cache', 'SvcController::clearCache');
$routes->get('/test-display', 'SvcController::testDisplay');