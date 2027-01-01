<?php

declare(strict_types=1);

namespace App\Core;

use App\Models\User;

final class Auth
{
    private static ?array $user = null;

    public static function attempt(string $email, string $password): bool
    {
        $user = (new User())->findByEmail($email);

        // Hash tiruan menyamakan waktu respons, agar email terdaftar tidak bisa ditebak.
        $hash = $user['password'] ?? password_hash('tidak-ada', PASSWORD_DEFAULT);

        if (!password_verify($password, $hash) || $user === null) {
            return false;
        }

        self::login((int) $user['id']);

        return true;
    }

    public static function login(int $userId): void
    {
        $intended = Session::get('intended');
        Session::reset();
        Session::set('user_id', $userId);
        Session::set('intended', $intended);
        self::$user = null;
    }

    public static function logout(): void
    {
        Session::reset();
        self::$user = null;
    }

    /** Dibaca dari database tiap request, jadi perubahan role atau penghapusan akun langsung berlaku. */
    public static function user(): ?array
    {
        $id = Session::get('user_id');

        if (self::$user === null && is_int($id)) {
            self::$user = (new User())->find($id);
        }

        return self::$user;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function hasRole(string $role): bool
    {
        return (self::user()['role'] ?? null) === $role;
    }
}
