<?php

declare(strict_types=1);

namespace App\Core;

final class Csrf
{
    public const FIELD = '_token';

    public static function token(): string
    {
        $token = Session::get('csrf_token');

        if (!is_string($token)) {
            $token = bin2hex(random_bytes(32));
            Session::set('csrf_token', $token);
        }

        return $token;
    }

    public static function isValid(string $token): bool
    {
        return hash_equals(self::token(), $token);
    }
}
