<div class="card mx-auto max-w-md p-6">
    <h1 class="text-lg font-semibold">Hapus barang?</h1>
    <p class="mt-2 text-sm text-slate-600">
        <strong class="break-words text-slate-900"><?= e($item['nama']) ?></strong> (<?= e($item['kode']) ?>) akan dihapus permanen dan tidak bisa dikembalikan.
    </p>
    <form method="post" action="<?= e(url("/barang/{$item['id']}/hapus")) ?>" class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
        <?= csrf_field() ?>
        <a href="<?= e(url("/barang/{$item['id']}")) ?>" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-danger">Hapus barang</button>
    </form>
</div>
