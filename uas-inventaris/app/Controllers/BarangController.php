<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\HttpException;
use App\Core\Paginator;
use App\Core\Validator;
use App\Models\Barang;
use App\Models\Kategori;

final class BarangController extends Controller
{
    private const PER_PAGE = [5, 10, 25];
    private const DEFAULT_PER_PAGE = 10;

    private const EMPTY_FORM = [
        'kode' => '', 'nama' => '', 'kategori_id' => '', 'status' => 'tersedia',
        'stok' => '0', 'harga' => '0', 'lokasi' => '', 'deskripsi' => '',
    ];

    public function home(): void
    {
        $this->redirect('/barang');
    }

    public function index(): void
    {
        $kategori = (new Kategori())->options();
        $filters = $this->filters($kategori);
        $perPage = (int) $this->request->query('per_page');
        $perPage = in_array($perPage, self::PER_PAGE, true) ? $perPage : self::DEFAULT_PER_PAGE;

        $barang = new Barang();
        $paginator = new Paginator($barang->count($filters), $perPage, (int) $this->request->query('page', '1'));

        // Hanya filter aktif yang dibawa ke link pagination, supaya URL tetap ringkas.
        $query = array_filter($filters, static fn (string $value): bool => $value !== '');

        if ($filters['sort'] === 'terbaru') {
            unset($query['sort']);
        }

        if ($perPage !== self::DEFAULT_PER_PAGE) {
            $query['per_page'] = $perPage;
        }

        $this->view('barang/index', [
            'title' => 'Daftar Barang',
            'items' => $barang->search($filters, $paginator->perPage, $paginator->offset()),
            'paginator' => $paginator,
            'filters' => $filters,
            'query' => $query,
            'isFiltered' => $filters['q'] !== '' || $filters['kategori'] !== '' || $filters['status'] !== '',
            'kategori' => $kategori,
            'perPageOptions' => self::PER_PAGE,
            'isAdmin' => Auth::hasRole('admin'),
        ]);
    }

    public function show(int $id): void
    {
        $item = $this->findOrFail($id);

        $this->view('barang/show', [
            'title' => $item['nama'],
            'item' => $item,
            'isAdmin' => Auth::hasRole('admin'),
        ]);
    }

    public function create(): void
    {
        $this->form(null, self::EMPTY_FORM);
    }

    public function store(): void
    {
        [$input, $errors] = $this->validated();

        if ($errors !== []) {
            $this->form(null, $input, $errors, 422);

            return;
        }

        $id = (new Barang())->create($this->toRow($input), (int) Auth::user()['id']);
        $this->redirect("/barang/$id", 'Barang berhasil ditambahkan.');
    }

    public function edit(int $id): void
    {
        $this->form($id, $this->findOrFail($id));
    }

    public function update(int $id): void
    {
        $this->findOrFail($id);
        [$input, $errors] = $this->validated($id);

        if ($errors !== []) {
            $this->form($id, $input, $errors, 422);

            return;
        }

        (new Barang())->update($id, $this->toRow($input));
        $this->redirect("/barang/$id", 'Perubahan berhasil disimpan.');
    }

    /** Halaman konfirmasi hapus, dipakai bila JavaScript (modal) tidak aktif. */
    public function confirmDelete(int $id): void
    {
        $this->view('barang/delete', ['title' => 'Hapus Barang', 'item' => $this->findOrFail($id)]);
    }

    public function destroy(int $id): void
    {
        $item = $this->findOrFail($id);
        (new Barang())->delete($id);
        $this->redirect('/barang', "Barang \"{$item['nama']}\" berhasil dihapus.");
    }

    private function findOrFail(int $id): array
    {
        return (new Barang())->find($id) ?? throw new HttpException(404, 'Barang tidak ditemukan atau sudah dihapus.');
    }

    /**
     * Nilai filter yang tidak dikenal diabaikan.
     *
     * @return array{q: string, kategori: string, status: string, sort: string}
     */
    private function filters(array $kategori): array
    {
        $kategoriId = $this->request->query('kategori');
        $status = $this->request->query('status');
        $sort = $this->request->query('sort');

        return [
            'q' => mb_substr($this->request->query('q'), 0, 100),
            'kategori' => isset($kategori[$kategoriId]) ? $kategoriId : '',
            'status' => isset(Barang::STATUS[$status]) ? $status : '',
            'sort' => isset(Barang::SORT[$sort]) ? $sort : 'terbaru',
        ];
    }

    /** @return array{array<string, string>, array<string, string>} Input dan daftar error. */
    private function validated(int $exceptId = 0): array
    {
        $input = [];

        foreach (array_keys(self::EMPTY_FORM) as $field) {
            $input[$field] = $this->request->input($field);
        }

        $input['kode'] = strtoupper($input['kode']);

        $validator = (new Validator())
            ->required('kode', $input['kode'], 'Kode')
            ->check('kode', preg_match('/^[A-Z0-9-]{3,20}$/D', $input['kode']) === 1, 'Kode berisi 3-20 huruf, angka, atau tanda hubung.')
            ->required('nama', $input['nama'], 'Nama')
            ->maxLength('nama', $input['nama'], 150, 'Nama')
            ->check('kategori_id', isset((new Kategori())->options()[$input['kategori_id']]), 'Pilih kategori yang tersedia.')
            ->check('status', isset(Barang::STATUS[$input['status']]), 'Pilih status yang tersedia.')
            ->integer('stok', $input['stok'], 0, 1_000_000, 'Stok')
            ->integer('harga', $input['harga'], 0, 100_000_000_000, 'Harga')
            ->required('lokasi', $input['lokasi'], 'Lokasi')
            ->maxLength('lokasi', $input['lokasi'], 100, 'Lokasi')
            ->maxLength('deskripsi', $input['deskripsi'], 2000, 'Deskripsi');

        if (!$validator->has('kode')) {
            $validator->check('kode', !(new Barang())->kodeExists($input['kode'], $exceptId), 'Kode sudah dipakai barang lain.');
        }

        return [$input, $validator->errors()];
    }

    /** Mengubah input form yang sudah valid menjadi nilai kolom database. */
    private function toRow(array $input): array
    {
        return [
            'kategori_id' => (int) $input['kategori_id'],
            'kode' => $input['kode'],
            'nama' => $input['nama'],
            'status' => $input['status'],
            'stok' => (int) $input['stok'],
            'harga' => (int) $input['harga'],
            'lokasi' => $input['lokasi'],
            'deskripsi' => $input['deskripsi'] === '' ? null : $input['deskripsi'],
        ];
    }

    private function form(?int $id, array $values, array $errors = [], int $status = 200): void
    {
        $this->view('barang/form', [
            'title' => $id === null ? 'Tambah Barang' : 'Edit Barang',
            'action' => $id === null ? '/barang' : "/barang/$id/edit",
            'cancelUrl' => $id === null ? '/barang' : "/barang/$id",
            'values' => $values,
            'errors' => $errors,
            'kategori' => (new Kategori())->options(),
        ], 'app', $status);
    }
}
