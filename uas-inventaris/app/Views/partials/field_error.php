<?php if (isset($errors[$field])): ?>
    <p id="<?= e($field) ?>-error" class="mt-1 text-sm text-red-700"><?= e($errors[$field]) ?></p>
<?php endif; ?>
