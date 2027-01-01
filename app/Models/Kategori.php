<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use PDO;

final class Kategori extends Model
{
    /** @return array<int, string> Pasangan id => nama untuk dropdown. */
    public function options(): array
    {
        return $this->run('SELECT id, nama FROM kategori ORDER BY nama')->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}
