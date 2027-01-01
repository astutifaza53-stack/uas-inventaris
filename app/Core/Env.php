<?php

declare(strict_types=1);

namespace App\Core;

/** Membaca konfigurasi dari environment server atau file .env. */
final class Env
{
    /** @var array<string, string> */
    private static array $values = [];

    public static function load(string $file): void
    {
        if (!is_file($file)) {
            return;
        }

        foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
            $line = trim($line);

            if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) {
                continue;
            }

            [$key, $value] = array_map('trim', explode('=', $line, 2));

            if (preg_match('/^(["\'])(.*)\1$/', $value, $match) === 1) {
                $value = $match[2];
            }

            self::$values[$key] = $value;
        }
    }

    /** Variabel environment server didahulukan daripada file .env. */
    public static function get(string $key, string $default = ''): string
    {
        $value = getenv($key);

        return $value !== false ? $value : (self::$values[$key] ?? $default);
    }
}
