<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\ConsultationController;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;

// ── Session cookie configuration (must be BEFORE session_start) ──────────────
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');

session_name('COURSEHUB_SESSID');
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'domain'   => '',
    'secure'   => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);

session_start();

// ── Router ────────────────────────────────────────────────────────────────────
$router = new Router();

$router->add('GET',  '/',                          [HomeController::class,         'index']);
$router->add('GET',  '/consultations',             [ConsultationController::class, 'index']);
$router->add('GET',  '/consultations/create',      [ConsultationController::class, 'create']);
$router->add('POST', '/consultations',             [ConsultationController::class, 'store']);
$router->add('POST', '/consultations/status',      [ConsultationController::class, 'updateStatus']);
$router->add('GET',  '/login',                     [AuthController::class,         'login']);
$router->add('POST', '/login',                     [AuthController::class,         'handleLogin']);
$router->add('POST', '/logout',                    [AuthController::class,         'logout']);
$router->add('GET',  '/dashboard',                 [DashboardController::class,    'index']);
$router->add('GET',  '/session-demo',              [DashboardController::class,    'sessionDemo']);
$router->add('GET',  '/mail-log',                  [DashboardController::class,    'mailLog']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
