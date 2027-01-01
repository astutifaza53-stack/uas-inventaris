<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;

/** Hanya untuk pengguna yang sudah login. */
final class AuthMiddleware implements Middleware
{
    public function handle(Request $request): void
    {
        if (Auth::check()) {
            return;
        }

        // Setelah login, pengguna dikembalikan ke halaman yang tadi dituju.
        if ($request->method === 'GET' && $request->path !== '/') {
            Session::set('intended', $request->path);
        }

        Session::flash('error', 'Silakan login terlebih dahulu.');
        Response::redirect('/login');
    }
}
