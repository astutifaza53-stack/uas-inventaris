<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Csrf;
use App\Core\HttpException;
use App\Core\Request;

/** Dipasang otomatis oleh Router pada semua route POST. */
final class CsrfMiddleware implements Middleware
{
    public function handle(Request $request): void
    {
        if (!Csrf::isValid($request->input(Csrf::FIELD))) {
            throw new HttpException(403, 'Sesi formulir sudah kedaluwarsa. Muat ulang halaman formulir lalu coba lagi.');
        }
    }
}
