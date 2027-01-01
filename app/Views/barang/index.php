<?php

use App\Core\View;
use App\Models\Barang;

?>
<div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-bold">Daftar Barang</h1>
    <?php if ($isAdmin): ?>
        <a href="<?= e(url('/barang/tambah')) ?>" class="btn btn-primary">Tambah barang</a>
    <?php endif; ?>
</div>

<form method="get" action="<?= e(url('/barang')) ?>" class="card mt-6 grid gap-4 p-4 sm:grid-cols-2 lg:grid-cols-6">
    <div class="sm:col-span-2">
        <label for="q" class="label">Kata kunci</label>
        <input id="q" name="q" type="search" value="<?= e($filters['q']) ?>" maxlength="100" placeholder="Nama, kode, atau lokasi" class="field">
    </div>
    <div>
        <label for="kategori" class="label">Kategori</label>
        <select id="kategori" name="kategori" class="field">
            <option value="">Semua</option>
            <?php foreach ($kategori as $id => $nama): ?>
                <option value="<?= $id ?>" <?= (string) $id === $filters['kategori'] ? 'selected' : '' ?>><?= e($nama) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label for="status" class="label">Status</label>
        <select id="status" name="status" class="field">
            <option value="">Semua</option>
            <?php foreach (Barang::STATUS as $value => $label): ?>
                <option value="<?= $value ?>" <?= $value === $filters['status'] ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label for="sort" class="label">Urutkan</label>
        <select id="sort" name="sort" class="field">
            <?php foreach (Barang::SORT as $value => $label): ?>
                <option value="<?= $value ?>" <?= $value === $filters['sort'] ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label for="per_page" class="label">Per halaman</label>
        <select id="per_page" name="per_page" class="field">
            <?php foreach ($perPageOptions as $option): ?>
                <option value="<?= $option ?>" <?= $option === $paginator->perPage ? 'selected' : '' ?>><?= $option ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="flex gap-2 sm:col-span-2 lg:col-span-6">
        <button type="submit" class="btn btn-primary flex-1 sm:flex-none">Terapkan filter</button>
        <a href="<?= e(url('/barang')) ?>" class="btn btn-secondary">Reset</a>
    </div>
</form>

<?php if ($items === []): ?>
    <div class="card mt-6 px-4 py-12 text-center">
        <?php if ($isFiltered): ?>
            <h2 class="font-semibold">Tidak ada barang yang cocok</h2>
            <p class="mt-1 text-sm text-slate-600">Ubah kata kunci atau filter untuk melihat barang lain.</p>
            <a href="<?= e(url('/barang')) ?>" class="btn btn-secondary mt-4">Hapus semua filter</a>
        <?php else: ?>
            <h2 class="font-semibold">Belum ada barang</h2>
            <?php if ($isAdmin): ?>
                <p class="mt-1 text-sm text-slate-600">Tambahkan barang pertama untuk memulai inventaris.</p>
                <a href="<?= e(url('/barang/tambah')) ?>" class="btn btn-primary mt-4">Tambah barang</a>
            <?php else: ?>
                <p class="mt-1 text-sm text-slate-600">Barang akan muncul setelah ditambahkan oleh admin.</p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
<?php else: ?>
    <?php /* Layar kecil: kartu */ ?>
    <ul class="mt-6 space-y-3 md:hidden">
        <?php foreach ($items as $item): ?>
            <li class="card p-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <a href="<?= e(url('/barang/' . $item['id'])) ?>" class="link break-words"><?= e($item['nama']) ?></a>
                        <p class="text-sm text-slate-600"><?= e($item['kode']) ?>, <?= e($item['kategori']) ?></p>
                    </div>
                    <?= View::capture('partials/status_badge', ['status' => $item['status']]) ?>
                </div>
                <p class="mt-2 text-sm">Stok <?= $item['stok'] ?>, <?= rupiah($item['harga']) ?></p>
                <p class="text-sm break-words text-slate-600"><?= e($item['lokasi']) ?></p>
                <?php if ($isAdmin): ?>
                    <div class="mt-3 flex gap-2">
                        <a href="<?= e(url("/barang/{$item['id']}/edit")) ?>" class="btn btn-secondary flex-1">Edit</a>
                        <a href="<?= e(url("/barang/{$item['id']}/hapus")) ?>" data-delete="<?= e($item['nama']) ?>" class="btn btn-secondary flex-1 text-red-700">Hapus</a>
                    </div>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>

    <?php /* Layar sedang ke atas: tabel */ ?>
    <div class="card mt-6 hidden overflow-x-auto md:block">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-200 bg-slate-100 text-slate-700">
                <tr>
                    <th scope="col" class="px-4 py-3 font-semibold">Kode</th>
                    <th scope="col" class="px-4 py-3 font-semibold">Nama</th>
                    <th scope="col" class="px-4 py-3 font-semibold">Kategori</th>
                    <th scope="col" class="px-4 py-3 font-semibold">Status</th>
                    <th scope="col" class="px-4 py-3 text-right font-semibold">Stok</th>
                    <th scope="col" class="px-4 py-3 text-right font-semibold">Harga</th>
                    <?php if ($isAdmin): ?>
                        <th scope="col" class="px-4 py-3 text-right font-semibold">Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                <?php foreach ($items as $item): ?>
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 whitespace-nowrap text-slate-600"><?= e($item['kode']) ?></td>
                        <td class="px-4 py-3">
                            <a href="<?= e(url('/barang/' . $item['id'])) ?>" class="link"><?= e($item['nama']) ?></a>
                            <span class="block text-slate-600"><?= e($item['lokasi']) ?></span>
                        </td>
                        <td class="px-4 py-3"><?= e($item['kategori']) ?></td>
                        <td class="px-4 py-3"><?= View::capture('partials/status_badge', ['status' => $item['status']]) ?></td>
                        <td class="px-4 py-3 text-right tabular-nums"><?= $item['stok'] ?></td>
                        <td class="px-4 py-3 text-right whitespace-nowrap tabular-nums"><?= rupiah($item['harga']) ?></td>
                        <?php if ($isAdmin): ?>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="<?= e(url("/barang/{$item['id']}/edit")) ?>" class="link px-2 py-2">Edit</a>
                                <a href="<?= e(url("/barang/{$item['id']}/hapus")) ?>" data-delete="<?= e($item['nama']) ?>" class="px-2 py-2 font-medium text-red-700 underline-offset-2 hover:underline">Hapus</a>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?= View::capture('partials/pagination', ['paginator' => $paginator, 'path' => '/barang', 'query' => $query]) ?>
<?php endif; ?>
