<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

/** Dilempar dari mana saja untuk menampilkan halaman error dengan status HTTP tertentu. */
final class HttpException extends RuntimeException
{
    public function __construct(public readonly int $status, string $message)
    {
        parent::__construct($message);
    }
}
