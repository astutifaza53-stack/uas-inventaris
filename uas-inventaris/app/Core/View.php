<?php

declare(strict_types=1);

namespace App\Core;

final class View
{
    /** Merender app/Views/{name}.php lalu membungkusnya dengan layout. */
    public static function render(string $name, array $data = [], string $layout = 'app', int $status = 200): void
    {
        $data += ['title' => 'Halaman', 'appName' => (require BASE_PATH . '/config/app.php')['name']];
        $content = self::capture($name, $data);
        $html = self::capture('layouts/' . $layout, $data + ['content' => $content]);

        http_response_code($status);
        header('Content-Type: text/html; charset=utf-8');
        echo $html;
    }

    /** Menghasilkan potongan view sebagai string, juga dipakai untuk partial. */
    public static function capture(string $__name, array $__data = []): string
    {
        extract($__data, EXTR_SKIP);
        ob_start();

        try {
            require BASE_PATH . '/app/Views/' . $__name . '.php';
        } catch (\Throwable $exception) {
            ob_end_clean();
            throw $exception;
        }

        return (string) ob_get_clean();
    }
}
