<?php

declare(strict_types=1);

use App\Core\Env;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Router;
use App\Core\Session;
use App\Core\View;

define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/app/autoload.php';

Env::load(BASE_PATH . '/.env');
$config = require BASE_PATH . '/config/app.php';

error_reporting(E_ALL);
ini_set('display_errors', $config['debug'] ? '1' : '0');
ini_set('log_errors', '1');
date_default_timezone_set($config['timezone']);

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: same-origin');

try {
    Session::start($config['session_idle']);

    $router = new Router();
    (require BASE_PATH . '/config/routes.php')($router);
    $router->dispatch(new Request());
} catch (HttpException $exception) {
    View::render('errors/error', [
        'title' => 'Error ' . $exception->status,
        'status' => $exception->status,
        'message' => $exception->getMessage(),
        'detail' => null,
    ], 'guest', $exception->status);
} catch (Throwable $exception) {
    error_log((string) $exception);

    View::render('errors/error', [
        'title' => 'Error 500',
        'status' => 500,
        'message' => $exception instanceof PDOException
            ? 'Terjadi masalah pada database. Periksa koneksi dan konfigurasi database.'
            : 'Terjadi kesalahan pada server.',
        'detail' => $config['debug'] ? $exception->getMessage() : null,
    ], 'guest', 500);
}
