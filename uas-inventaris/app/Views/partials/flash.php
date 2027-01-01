<?php foreach (\App\Core\Session::pull('flash', []) as $flash): ?>
    <div role="status" class="mb-4 rounded-lg border px-4 py-3 text-sm <?= $flash['type'] === 'success'
        ? 'border-teal-300 bg-teal-50 text-teal-900'
        : 'border-red-300 bg-red-50 text-red-900' ?>">
        <?= e($flash['message']) ?>
    </div>
<?php endforeach; ?>
