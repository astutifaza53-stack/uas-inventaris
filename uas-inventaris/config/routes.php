<?php

declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\BarangController;
use App\Core\Router;
use App\Middleware\AuthMiddleware;
use App\Middleware\GuestMiddleware;
use App\Middleware\RoleMiddleware;

/*
 * Daftar seluruh route: method, pola URL, [Controller, method], [middleware].
 * Token CSRF diperiksa otomatis oleh Router untuk setiap request POST.
 */
return static function (Router $router): void {
    $guest = new GuestMiddleware();
    $auth = new AuthMiddleware();
    $admin = new RoleMiddleware('admin');

    // Autentikasi
    $router->get('/login', [AuthController::class, 'showLogin'], [$guest]);
    $router->post('/login', [AuthController::class, 'login'], [$guest]);
    $router->get('/register', [AuthController::class, 'showRegister'], [$guest]);
    $router->post('/register', [AuthController::class, 'register'], [$guest]);
    $router->post('/logout', [AuthController::class, 'logout'], [$auth]);

    // Barang: admin dan user
    $router->get('/', [BarangController::class, 'home'], [$auth]);
    $router->get('/barang', [BarangController::class, 'index'], [$auth]);
    $router->get('/barang/{id}', [BarangController::class, 'show'], [$auth]);

    // Barang: khusus admin
    $router->get('/barang/tambah', [BarangController::class, 'create'], [$auth, $admin]);
    $router->post('/barang', [BarangController::class, 'store'], [$auth, $admin]);
    $router->get('/barang/{id}/edit', [BarangController::class, 'edit'], [$auth, $admin]);
    $router->post('/barang/{id}/edit', [BarangController::class, 'update'], [$auth, $admin]);
    $router->get('/barang/{id}/hapus', [BarangController::class, 'confirmDelete'], [$auth, $admin]);
    $router->post('/barang/{id}/hapus', [BarangController::class, 'destroy'], [$auth, $admin]);
};
