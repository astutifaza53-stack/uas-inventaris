<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class User extends Model
{
    public function find(int $id): ?array
    {
        $row = $this->run('SELECT id, nama, email, role FROM users WHERE id = :id', ['id' => $id])->fetch();

        return $row ?: null;
    }

    /** Satu-satunya query yang mengembalikan hash password, dipakai saat login. */
    public function findByEmail(string $email): ?array
    {
        $row = $this->run(
            'SELECT id, nama, email, password, role FROM users WHERE email = :email',
            ['email' => $email]
        )->fetch();

        return $row ?: null;
    }

    /** Akun baru selalu ber-role user. Role admin hanya diubah lewat database. */
    public function create(string $nama, string $email, string $password): int
    {
        $this->run(
            "INSERT INTO users (nama, email, password, role) VALUES (:nama, :email, :password, 'user')",
            ['nama' => $nama, 'email' => $email, 'password' => password_hash($password, PASSWORD_DEFAULT)]
        );

        return (int) $this->db->lastInsertId();
    }
}
