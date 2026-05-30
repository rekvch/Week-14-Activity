<?php

use CodeIgniter\Router\RouteCollection;

/**
 * The Test Drive — route map.
 *
 * @var RouteCollection $routes
 */

// Dashboard (home)
$routes->get('/', 'Dashboard::index', ['as' => 'dashboard']);

// Testing lab
$routes->group('lab', static function ($routes) {
    $routes->get('/',         'Lab::index',    ['as' => 'lab.index']);
    $routes->get('unit',      'Lab::unit',     ['as' => 'lab.unit']);
    $routes->get('feature',   'Lab::feature',  ['as' => 'lab.feature']);
    $routes->get('http',      'Lab::http',     ['as' => 'lab.http']);
    $routes->get('database',  'Lab::database', ['as' => 'lab.database']);
});

// Debugging walkthrough
$routes->get('debug', 'Debug::index', ['as' => 'debug.index']);

// Live test runner — UI page + endpoint that actually shells out to PHPUnit
$routes->get('runner',       'Runner::index', ['as' => 'runner.index']);
$routes->post('runner/run',  'Runner::run',   ['as' => 'runner.run']);

// "Demo" endpoints used as targets by the feature tests
$routes->group('demo', static function ($routes) {
    $routes->get('json',       'Demo::json',       ['as' => 'demo.json']);
    $routes->get('echo/(:any)','Demo::echoBack/$1',['as' => 'demo.echo']);
    $routes->get('form',       'Demo::form',       ['as' => 'demo.form']);
    $routes->post('form',      'Demo::submit',     ['as' => 'demo.submit']);
});
