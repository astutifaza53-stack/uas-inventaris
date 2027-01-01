<?php
$fields = [
    ['nama', 'Nama', 'text', 'name'],
    ['email', 'Email', 'email', 'email'],
    ['password', 'Password (minimal 8 karakter)', 'password', 'new-password'],
    ['password_confirmation', 'Ulangi password', 'password', 'new-password'],
];
?>
<div class="card p-6">
    <h1 class="text-xl font-semibold">Daftar akun</h1>
    <form method="post" action="<?= e(url('/register')) ?>" class="mt-6 space-y-4">
        <?= csrf_field() ?>
        <?php foreach ($fields as [$field, $label, $type, $autocomplete]): ?>
            <div>
                <label for="<?= $field ?>" class="label"><?= e($label) ?></label>
                <input id="<?= $field ?>" name="<?= $field ?>" type="<?= $type ?>" value="<?= e($old[$field] ?? '') ?>" required autocomplete="<?= $autocomplete ?>"
                    <?= isset($errors[$field]) ? 'aria-invalid="true" aria-describedby="' . $field . '-error"' : '' ?> class="field">
                <?= \App\Core\View::capture('partials/field_error', ['errors' => $errors, 'field' => $field]) ?>
            </div>
        <?php endforeach; ?>
        <button type="submit" class="btn btn-primary w-full">Daftar</button>
    </form>
    <p class="mt-6 text-sm text-slate-600">Sudah punya akun? <a href="<?= e(url('/login')) ?>" class="link">Login</a></p>
</div>
