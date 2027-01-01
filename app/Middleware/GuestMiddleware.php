<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;

/** Hanya untuk pengunjung yang belum login (halaman login dan register). */
final class GuestMiddleware implements Middleware
{
    public function handle(Request $request): void
    {
        if (Auth::check()) {
            Response::redirect('/barang');
        }
    }
}
