<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/vendor/autoload.php';

use App\Controller\DashboardController;
use App\Controller\DefaultController;
use App\Controller\ExpenseGroupController;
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
$routing->get('/groups', ExpenseGroupController::class, 'index');
$routing->post('/groups', ExpenseGroupController::class, 'create');
$routing->get('/groups/{id}', ExpenseGroupController::class, 'show');
$routing->post('/groups/{id}/members', ExpenseGroupController::class, 'addMember');
$routing->post('/groups/{id}/expenses', ExpenseGroupController::class, 'addExpense');

$routeFound = $routing->dispatch(
    $_SERVER['REQUEST_METHOD'],
    $_SERVER['REQUEST_URI'],
);

if (!$routeFound) {
    http_response_code(404);
    (new DefaultController())->notFound();
}
