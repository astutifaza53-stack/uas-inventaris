<?php /* Dipakai login, register, dan halaman error. Tidak boleh mengakses database. */ ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?= \App\Core\View::capture('partials/head', ['title' => $title, 'appName' => $appName]) ?>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <main class="mx-auto flex min-h-screen max-w-md flex-col justify-center px-4 py-8">
        <p class="mb-6 text-lg font-bold text-teal-800"><?= e($appName) ?></p>
        <?= \App\Core\View::capture('partials/flash') ?>
        <?= $content ?>
    </main>
</body>
</html>
