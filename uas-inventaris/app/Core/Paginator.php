<?php

declare(strict_types=1);

namespace App\Core;

final class Paginator
{
    public readonly int $lastPage;
    public readonly int $page;

    public function __construct(public readonly int $total, public readonly int $perPage, int $page)
    {
        $this->lastPage = max(1, (int) ceil($total / $perPage));
        // Halaman di luar jangkauan diarahkan ke halaman valid terdekat.
        $this->page = min(max(1, $page), $this->lastPage);
    }

    public function offset(): int
    {
        return ($this->page - 1) * $this->perPage;
    }

    public function from(): int
    {
        return $this->total === 0 ? 0 : $this->offset() + 1;
    }

    public function to(): int
    {
        return min($this->offset() + $this->perPage, $this->total);
    }

    /**
     * Nomor halaman yang ditampilkan. Nilai null berarti elipsis.
     *
     * @return list<int|null>
     */
    public function pages(): array
    {
        $pages = [];
        $previous = 0;

        for ($i = 1; $i <= $this->lastPage; $i++) {
            if ($i !== 1 && $i !== $this->lastPage && abs($i - $this->page) > 1) {
                continue;
            }

            if ($i - $previous > 1) {
                $pages[] = null;
            }

            $pages[] = $previous = $i;
        }

        return $pages;
    }
}
