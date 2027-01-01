<?php

use App\Core\Auth;
use App\Core\View;

$user = Auth::user();
$isAdmin = Auth::hasRole('admin');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?= View::capture('partials/head', ['title' => $title, 'appName' => $appName]) ?>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between px-4 md:flex-nowrap md:gap-6">
            <a href="<?= e(url('/barang')) ?>" class="py-4 font-bold text-teal-800"><?= e($appName) ?></a>
            <button type="button" id="nav-toggle" aria-expanded="false" aria-controls="nav-menu" class="btn btn-secondary md:hidden">Menu</button>
            <div id="nav-menu" class="hidden w-full flex-col gap-3 border-t border-slate-200 py-4 md:flex md:flex-1 md:flex-row md:items-center md:justify-between md:border-0 md:py-0">
                <nav aria-label="Menu utama" class="flex flex-col gap-1 md:flex-row">
                    <a href="<?= e(url('/barang')) ?>" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Daftar Barang</a>
                    <?php if ($isAdmin): ?>
                        <a href="<?= e(url('/barang/tambah')) ?>" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Tambah Barang</a>
                    <?php endif; ?>
                </nav>
                <div class="flex items-center justify-between gap-4 px-3 md:px-0">
                    <p class="min-w-0 text-sm break-words">
                        <?= e($user['nama']) ?>
                        <span class="text-slate-500">(<?= e($user['role']) ?>)</span>
                    </p>
                    <form method="post" action="<?= e(url('/logout')) ?>">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-secondary">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-6 md:py-8">
        <?= View::capture('partials/flash') ?>
        <?= $content ?>
    </main>

    <?php if ($isAdmin): ?>
        <?= View::capture('partials/delete_dialog') ?>
    <?php endif; ?>
    <script src="<?= e(url('/assets/app.js')) ?>"></script>
</body>
</html>
