<div class="card p-6">
    <h1 class="text-xl font-semibold">Login</h1>
    <?php if ($error !== null): ?>
        <p role="alert" class="mt-4 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-900"><?= e($error) ?></p>
    <?php endif; ?>
    <form method="post" action="<?= e(url('/login')) ?>" class="mt-6 space-y-4">
        <?= csrf_field() ?>
        <div>
            <label for="email" class="label">Email</label>
            <input id="email" name="email" type="email" value="<?= e($email) ?>" required autocomplete="email" class="field">
        </div>
        <div>
            <label for="password" class="label">Password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password" class="field">
        </div>
        <button type="submit" class="btn btn-primary w-full">Login</button>
    </form>
    <p class="mt-6 text-sm text-slate-600">Belum punya akun? <a href="<?= e(url('/register')) ?>" class="link">Daftar</a></p>
</div>
