<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth;
use App\Core\HttpException;
use App\Core\Request;

/** Memblokir pengguna tanpa role yang diminta dengan HTTP 403. Pasang setelah AuthMiddleware. */
final class RoleMiddleware implements Middleware
{
    public function __construct(private readonly string $role)
    {
    }

    public function handle(Request $request): void
    {
        if (!Auth::hasRole($this->role)) {
            throw new HttpException(403, 'Akun Anda tidak memiliki izin untuk melakukan aksi ini.');
        }
    }
}
