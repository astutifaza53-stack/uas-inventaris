<?php

use App\Core\View;
use App\Models\Barang;

$invalid = static fn (string $field): string => isset($errors[$field])
    ? 'aria-invalid="true" aria-describedby="' . $field . '-error"'
    : '';
$error = static fn (string $field): string => View::capture('partials/field_error', ['errors' => $errors, 'field' => $field]);
?>
<h1 class="text-2xl font-bold"><?= e($title) ?></h1>

<?php if ($errors !== []): ?>
    <p role="alert" class="mt-4 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-900">Data belum disimpan. Periksa kolom yang ditandai.</p>
<?php endif; ?>

<form method="post" action="<?= e(url($action)) ?>" class="card mt-6 grid gap-4 p-4 sm:grid-cols-2 sm:p-6">
    <?= csrf_field() ?>
    <div>
        <label for="kode" class="label">Kode</label>
        <input id="kode" name="kode" value="<?= e($values['kode']) ?>" required maxlength="20" placeholder="ELK-007" <?= $invalid('kode') ?> class="field">
        <?= $error('kode') ?>
    </div>
    <div>
        <label for="nama" class="label">Nama</label>
        <input id="nama" name="nama" value="<?= e($values['nama']) ?>" required maxlength="150" <?= $invalid('nama') ?> class="field">
        <?= $error('nama') ?>
    </div>
    <div>
        <label for="kategori_id" class="label">Kategori</label>
        <select id="kategori_id" name="kategori_id" required <?= $invalid('kategori_id') ?> class="field">
            <option value="">Pilih kategori</option>
            <?php foreach ($kategori as $id => $nama): ?>
                <option value="<?= $id ?>" <?= (string) $id === (string) $values['kategori_id'] ? 'selected' : '' ?>><?= e($nama) ?></option>
            <?php endforeach; ?>
        </select>
        <?= $error('kategori_id') ?>
    </div>
    <div>
        <label for="status" class="label">Status</label>
        <select id="status" name="status" required <?= $invalid('status') ?> class="field">
            <?php foreach (Barang::STATUS as $value => $label): ?>
                <option value="<?= $value ?>" <?= $value === $values['status'] ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
        <?= $error('status') ?>
    </div>
    <div>
        <label for="stok" class="label">Stok</label>
        <input id="stok" name="stok" type="number" min="0" step="1" value="<?= e($values['stok']) ?>" required <?= $invalid('stok') ?> class="field">
        <?= $error('stok') ?>
    </div>
    <div>
        <label for="harga" class="label">Harga (Rp)</label>
        <input id="harga" name="harga" type="number" min="0" step="1" value="<?= e($values['harga']) ?>" required <?= $invalid('harga') ?> class="field">
        <?= $error('harga') ?>
    </div>
    <div class="sm:col-span-2">
        <label for="lokasi" class="label">Lokasi</label>
        <input id="lokasi" name="lokasi" value="<?= e($values['lokasi']) ?>" required maxlength="100" <?= $invalid('lokasi') ?> class="field">
        <?= $error('lokasi') ?>
    </div>
    <div class="sm:col-span-2">
        <label for="deskripsi" class="label">Deskripsi (opsional)</label>
        <textarea id="deskripsi" name="deskripsi" rows="4" maxlength="2000" <?= $invalid('deskripsi') ?> class="field"><?= e($values['deskripsi']) ?></textarea>
        <?= $error('deskripsi') ?>
    </div>
    <div class="flex flex-col-reverse gap-2 sm:col-span-2 sm:flex-row sm:justify-end">
        <a href="<?= e(url($cancelUrl)) ?>" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </div>
</form>
