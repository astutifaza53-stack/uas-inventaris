<?php

declare(strict_types=1);

use App\Core\Env;

return [
    'name' => Env::get('APP_NAME', 'Inventaris Barang'),
    'debug' => Env::get('APP_DEBUG', 'false') === 'true',
    'timezone' => Env::get('APP_TIMEZONE', 'Asia/Jakarta'),
    // Sesi berakhir setelah tidak ada aktivitas selama ini (detik).
    'session_idle' => 7200,
];
