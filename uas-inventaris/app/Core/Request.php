<?php

declare(strict_types=1);

namespace App\Core;

final class Request
{
    public readonly string $method;
    public readonly string $path;

    public function __construct()
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $this->method = $method === 'HEAD' ? 'GET' : $method;

        $path = self::rawPath();
        $base = self::basePath();
        $path = $base === '' ? $path : substr($path, strlen($base));
        $this->path = '/' . trim(rawurldecode($path), '/');
    }

    /** Nilai query string sebagai teks. Input berbentuk array dianggap kosong. */
    public function query(string $key, string $default = ''): string
    {
        return self::text($_GET, $key, $default);
    }

    /** Nilai body POST sebagai teks yang sudah di-trim. */
    public function input(string $key, string $default = ''): string
    {
        return self::text($_POST, $key, $default);
    }

    /** Nilai body POST tanpa trim, khusus password. */
    public function raw(string $key): string
    {
        $value = $_POST[$key] ?? '';

        return is_string($value) ? $value : '';
    }

    /**
     * Prefix URL aplikasi. Contoh: "/uas-inventaris" di htdocs, atau "" bila
     * document root langsung mengarah ke public/.
     */
    public static function basePath(): string
    {
        static $base = null;

        if ($base !== null) {
            return $base;
        }

        $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
        $candidates = [$scriptDir];

        // Request lewat .htaccess root: URL tidak memuat "/public".
        if (str_ends_with($scriptDir, '/public')) {
            $candidates[] = substr($scriptDir, 0, -strlen('/public'));
        }

        $path = self::rawPath();

        foreach ($candidates as $candidate) {
            if (stripos($path . '/', $candidate . '/') === 0) {
                return $base = substr($path, 0, strlen($candidate));
            }
        }

        return $base = '';
    }

    private static function rawPath(): string
    {
        // Dipotong manual: parse_url() gagal untuk path seperti "//contoh".
        $path = '/' . ltrim(explode('?', $_SERVER['REQUEST_URI'] ?? '/', 2)[0], '/');

        return str_replace('%20', ' ', $path);
    }

    private static function text(array $source, string $key, string $default): string
    {
        $value = $source[$key] ?? $default;

        return is_string($value) ? trim($value) : $default;
    }
}
