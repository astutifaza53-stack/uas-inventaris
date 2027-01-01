<?php
/** @var \App\Core\Paginator $paginator */
$pageUrl = static fn (int $page): string => url($path, $query + ['page' => $page]);
$hasPrevious = $paginator->page > 1;
$hasNext = $paginator->page < $paginator->lastPage;
?>
<nav aria-label="Navigasi halaman" class="mt-4 flex flex-col items-center gap-3 sm:flex-row sm:justify-between">
    <p class="text-sm text-slate-600">
        Menampilkan <?= $paginator->from() ?>-<?= $paginator->to() ?> dari <?= $paginator->total ?> data,
        halaman <?= $paginator->page ?> dari <?= $paginator->lastPage ?>
    </p>
    <div class="flex items-center gap-1">
        <?php if ($hasPrevious): ?>
            <a rel="prev" href="<?= e($pageUrl($paginator->page - 1)) ?>" class="btn btn-secondary">Prev</a>
        <?php else: ?>
            <span aria-disabled="true" class="btn cursor-not-allowed border border-slate-200 text-slate-400">Prev</span>
        <?php endif; ?>

        <?php foreach ($paginator->pages() as $page): ?>
            <?php if ($page === null): ?>
                <span class="hidden px-2 text-slate-500 sm:inline">...</span>
            <?php elseif ($page === $paginator->page): ?>
                <span aria-current="page" class="btn hidden bg-teal-700 text-white sm:inline-flex"><?= $page ?></span>
            <?php else: ?>
                <a href="<?= e($pageUrl($page)) ?>" class="btn btn-secondary hidden sm:inline-flex"><?= $page ?></a>
            <?php endif; ?>
        <?php endforeach; ?>

        <?php if ($hasNext): ?>
            <a rel="next" href="<?= e($pageUrl($paginator->page + 1)) ?>" class="btn btn-secondary">Next</a>
        <?php else: ?>
            <span aria-disabled="true" class="btn cursor-not-allowed border border-slate-200 text-slate-400">Next</span>
        <?php endif; ?>
    </div>
</nav>
