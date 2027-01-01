<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Request;

/** Untuk menolak request: lempar HttpException atau panggil Response::redirect(). */
interface Middleware
{
    public function handle(Request $request): void;
}
