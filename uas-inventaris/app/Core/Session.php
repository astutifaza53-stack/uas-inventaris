<?php

declare(strict_types=1);

namespace App\Core;

final class Session
{
    public static function start(int $idleSeconds): void
    {
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        ini_set('session.gc_maxlifetime', (string) $idleSeconds);

        session_name('uas_session');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => ($_SERVER['HTTPS'] ?? 'off') !== 'off',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();

        if (time() - ($_SESSION['last_activity'] ?? time()) > $idleSeconds) {
            self::reset();
        }

        $_SESSION['last_activity'] = time();
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public static function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    /** Mengambil nilai lalu menghapusnya dari sesi. */
    public static function pull(string $key, mixed $default = null): mixed
    {
        $value = $_SESSION[$key] ?? $default;
        unset($_SESSION[$key]);

        return $value;
    }

    /** Pesan sekali tampil. Tipe: success atau error. */
    public static function flash(string $type, string $message): void
    {
        $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
    }

    /** Mengosongkan sesi dan mengganti ID-nya (mencegah session fixation). */
    public static function reset(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
    }
}
