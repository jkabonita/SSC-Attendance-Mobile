<?php if ($pager->getPageCount() > 1): ?>
    <nav class="flex space-x-1" aria-label="Pagination">
        <?php foreach ($pager->links() as $link): ?>
            <a href="<?= $link['uri'] ?? '#' ?>"
               class="px-3 py-1 rounded-md border text-sm font-medium transition-colors
                   <?= $link['active'] ? 'bg-blue-600 text-white border-blue-600' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 border-gray-200 dark:border-gray-700 hover:bg-blue-50 dark:hover:bg-gray-700' ?>
                   <?= $link['active'] ? 'pointer-events-none' : 'hover:text-blue-600' ?>"
               <?= $link['active'] ? 'aria-current="page"' : '' ?>>
                <?= esc($link['title']) ?>
            </a>
        <?php endforeach; ?>
    </nav>
<?php endif; ?>