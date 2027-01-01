<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class Barang extends Model
{
    public const STATUS = [
        'tersedia' => 'Tersedia',
        'dipinjam' => 'Dipinjam',
        'perbaikan' => 'Perbaikan',
    ];

    public const SORT = [
        'terbaru' => 'Terbaru',
        'nama_asc' => 'Nama A-Z',
        'nama_desc' => 'Nama Z-A',
        'stok_asc' => 'Stok paling sedikit',
        'stok_desc' => 'Stok paling banyak',
        'harga_asc' => 'Harga terendah',
        'harga_desc' => 'Harga tertinggi',
    ];

    /** ORDER BY tidak bisa memakai placeholder, jadi hanya nilai dari daftar ini yang masuk ke SQL. */
    private const ORDER_BY = [
        'terbaru' => 'b.created_at DESC, b.id DESC',
        'nama_asc' => 'b.nama ASC, b.id ASC',
        'nama_desc' => 'b.nama DESC, b.id DESC',
        'stok_asc' => 'b.stok ASC, b.id ASC',
        'stok_desc' => 'b.stok DESC, b.id DESC',
        'harga_asc' => 'b.harga ASC, b.id ASC',
        'harga_desc' => 'b.harga DESC, b.id DESC',
    ];

    /** @param array{q: string, kategori: string, status: string, sort: string} $filters */
    public function count(array $filters): int
    {
        [$where, $params] = $this->conditions($filters);

        return (int) $this->run("SELECT COUNT(*) FROM barang b $where", $params)->fetchColumn();
    }

    /**
     * @param array{q: string, kategori: string, status: string, sort: string} $filters
     * @return list<array<string, mixed>>
     */
    public function search(array $filters, int $limit, int $offset): array
    {
        [$where, $params] = $this->conditions($filters);
        $orderBy = self::ORDER_BY[$filters['sort']] ?? self::ORDER_BY['terbaru'];

        return $this->run(
            "SELECT b.id, b.kode, b.nama, b.status, b.stok, b.harga, b.lokasi, k.nama AS kategori
             FROM barang b
             JOIN kategori k ON k.id = b.kategori_id
             $where
             ORDER BY $orderBy
             LIMIT :limit OFFSET :offset",
            $params + ['limit' => $limit, 'offset' => $offset]
        )->fetchAll();
    }

    public function find(int $id): ?array
    {
        $row = $this->run(
            'SELECT b.*, k.nama AS kategori, u.nama AS pembuat
             FROM barang b
             JOIN kategori k ON k.id = b.kategori_id
             LEFT JOIN users u ON u.id = b.created_by
             WHERE b.id = :id',
            ['id' => $id]
        )->fetch();

        return $row ?: null;
    }

    public function kodeExists(string $kode, int $exceptId = 0): bool
    {
        return (bool) $this->run(
            'SELECT 1 FROM barang WHERE kode = :kode AND id <> :id',
            ['kode' => $kode, 'id' => $exceptId]
        )->fetchColumn();
    }

    /** @param array<string, string|int|null> $data */
    public function create(array $data, int $userId): int
    {
        $this->run(
            'INSERT INTO barang (kategori_id, created_by, kode, nama, status, stok, harga, lokasi, deskripsi)
             VALUES (:kategori_id, :created_by, :kode, :nama, :status, :stok, :harga, :lokasi, :deskripsi)',
            $data + ['created_by' => $userId]
        );

        return (int) $this->db->lastInsertId();
    }

    /** @param array<string, string|int|null> $data */
    public function update(int $id, array $data): void
    {
        $this->run(
            'UPDATE barang
             SET kategori_id = :kategori_id, kode = :kode, nama = :nama, status = :status,
                 stok = :stok, harga = :harga, lokasi = :lokasi, deskripsi = :deskripsi
             WHERE id = :id',
            $data + ['id' => $id]
        );
    }

    public function delete(int $id): void
    {
        $this->run('DELETE FROM barang WHERE id = :id', ['id' => $id]);
    }

    /** @return array{string, array<string, string|int>} Potongan WHERE dan parameternya. */
    private function conditions(array $filters): array
    {
        $where = [];
        $params = [];

        if ($filters['q'] !== '') {
            // Karakter % dan _ dari pengguna dicari apa adanya, bukan sebagai wildcard.
            $keyword = '%' . addcslashes($filters['q'], '\\%_') . '%';
            $where[] = '(b.nama LIKE :q_nama OR b.kode LIKE :q_kode OR b.lokasi LIKE :q_lokasi)';
            $params += ['q_nama' => $keyword, 'q_kode' => $keyword, 'q_lokasi' => $keyword];
        }

        if ($filters['kategori'] !== '') {
            $where[] = 'b.kategori_id = :kategori';
            $params['kategori'] = (int) $filters['kategori'];
        }

        if ($filters['status'] !== '') {
            $where[] = 'b.status = :status';
            $params['status'] = $filters['status'];
        }

        return [$where === [] ? '' : 'WHERE ' . implode(' AND ', $where), $params];
    }
}
