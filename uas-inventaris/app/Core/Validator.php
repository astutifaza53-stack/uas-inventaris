<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Validasi sederhana. Hanya error pertama per field yang disimpan.
 *
 * Contoh: $v->required('nama', $nama, 'Nama')->maxLength('nama', $nama, 100, 'Nama');
 */
final class Validator
{
    /** @var array<string, string> */
    private array $errors = [];

    public function required(string $field, string $value, string $label): self
    {
        return $this->check($field, $value !== '', "$label wajib diisi.");
    }

    public function minLength(string $field, string $value, int $min, string $label): self
    {
        return $this->check($field, mb_strlen($value) >= $min, "$label minimal $min karakter.");
    }

    public function maxLength(string $field, string $value, int $max, string $label): self
    {
        return $this->check($field, mb_strlen($value) <= $max, "$label maksimal $max karakter.");
    }

    public function integer(string $field, string $value, int $min, int $max, string $label): self
    {
        $valid = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => $min, 'max_range' => $max]]);
        $range = number_format($min, 0, ',', '.') . ' sampai ' . number_format($max, 0, ',', '.');

        return $this->check($field, $valid !== false, "$label harus berupa angka bulat $range.");
    }

    /** Aturan bebas: error dicatat bila $valid bernilai false. */
    public function check(string $field, bool $valid, string $message): self
    {
        if (!$valid && !isset($this->errors[$field])) {
            $this->errors[$field] = $message;
        }

        return $this;
    }

    public function has(string $field): bool
    {
        return isset($this->errors[$field]);
    }

    /** @return array<string, string> */
    public function errors(): array
    {
        return $this->errors;
    }
}
