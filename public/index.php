<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/vendor/autoload.php';

use App\Controller\DashboardController;
use App\Controller\DefaultController;
use App\Controller\ProjectController;
use App\Controller\SecurityController;
use App\Routing;

session_start();

$routing = new Routing();

$routing->get('/', DefaultController::class, 'index');
$routing->get('/login', SecurityController::class, 'login');
$routing->post('/login', SecurityController::class, 'login');
$routing->get('/register', SecurityController::class, 'register');
$routing->post('/register', SecurityController::class, 'register');
$routing->post('/logout', SecurityController::class, 'logout');
$routing->get('/dashboard', DashboardController::class, 'index');
$routing->post('/dashboard', DashboardController::class, 'index');
$routing->post('/dashboard/save', DashboardController::class, 'save');
$routing->get('/bills/history', DashboardController::class, 'history');
$routing->get('/projects', ProjectController::class, 'index');
$routing->post('/projects', ProjectController::class, 'create');
$routing->post('/projects/{id}/update', ProjectController::class, 'update');
$routing->post('/projects/{id}/delete', ProjectController::class, 'delete');

$routeFound = $routing->dispatch(
    $_SERVER['REQUEST_METHOD'],
    $_SERVER['REQUEST_URI'],
);

if (!$routeFound) {
    http_response_code(404);
    (new DefaultController())->notFound();
}
