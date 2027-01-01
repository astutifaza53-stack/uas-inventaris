<?php

declare(strict_types=1);

use App\Core\Csrf;
use App\Core\Request;

/** Escape output HTML. Wajib dipakai untuk semua data dinamis di view. */
function e(string|int|float|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Membuat URL aplikasi, termasuk saat dipasang di subfolder htdocs. */
function url(string $path = '/', array $query = []): string
{
    $url = Request::basePath() . '/' . ltrim($path, '/');

    return $query === [] ? $url : $url . '?' . http_build_query($query);
}

function csrf_field(): string
{
    return '<input type="hidden" name="' . Csrf::FIELD . '" value="' . e(Csrf::token()) . '">';
}

function rupiah(int|string $value): string
{
    return 'Rp ' . number_format((float) $value, 0, ',', '.');
}
