<?php
$rows = [
    'Kode' => $item['kode'],
    'Kategori' => $item['kategori'],
    'Stok' => $item['stok'],
    'Harga' => rupiah($item['harga']),
    'Lokasi' => $item['lokasi'],
    'Ditambahkan oleh' => $item['pembuat'] ?? 'Akun sudah dihapus',
    'Ditambahkan pada' => date('d/m/Y H:i', strtotime($item['created_at'])),
    'Terakhir diubah' => date('d/m/Y H:i', strtotime($item['updated_at'])),
];
?>
<a href="<?= e(url('/barang')) ?>" class="link text-sm">Kembali ke daftar</a>

<div class="mt-3 flex flex-wrap items-start justify-between gap-4">
    <div class="min-w-0">
        <h1 class="mb-2 text-2xl font-bold break-words"><?= e($item['nama']) ?></h1>
        <?= \App\Core\View::capture('partials/status_badge', ['status' => $item['status']]) ?>
    </div>
    <?php if ($isAdmin): ?>
        <div class="flex gap-2">
            <a href="<?= e(url("/barang/{$item['id']}/edit")) ?>" class="btn btn-primary">Edit</a>
            <a href="<?= e(url("/barang/{$item['id']}/hapus")) ?>" data-delete="<?= e($item['nama']) ?>" class="btn btn-secondary text-red-700">Hapus</a>
        </div>
    <?php endif; ?>
</div>

<div class="card mt-6 p-4 sm:p-6">
    <dl class="grid gap-4 sm:grid-cols-2">
        <?php foreach ($rows as $label => $value): ?>
            <div>
                <dt class="text-sm text-slate-600"><?= e($label) ?></dt>
                <dd class="font-medium break-words"><?= e($value) ?></dd>
            </div>
        <?php endforeach; ?>
        <div class="sm:col-span-2">
            <dt class="text-sm text-slate-600">Deskripsi</dt>
            <dd class="break-words"><?= $item['deskripsi'] === null ? 'Tidak ada deskripsi.' : nl2br(e($item['deskripsi'])) ?></dd>
        </div>
    </dl>
</div>
