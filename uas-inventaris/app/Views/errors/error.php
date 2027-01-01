<div class="card p-6">
    <p class="text-sm font-medium text-slate-500">Error <?= $status ?></p>
    <h1 class="mt-1 text-xl font-semibold"><?= e($message) ?></h1>
    <?php if ($detail !== null): ?>
        <pre class="mt-4 overflow-x-auto rounded-lg bg-slate-100 p-3 text-xs whitespace-pre-wrap"><?= e($detail) ?></pre>
    <?php endif; ?>
    <a href="<?= e(url('/')) ?>" class="btn btn-primary mt-6">Kembali ke halaman utama</a>
</div>
