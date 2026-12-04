<?php
$pager = $pager ?? service('pager');
$pager->setPath('officer');
?>

<?php if ($pager->getPageCount() > 1): ?>
    <nav class="flex items-center gap-x-1">
        <?php if ($pager->hasPrevious()): ?>
            <a href="<?= $pager->getPrevious() ?>" class="min-h-[38px] min-w-[38px] py-2 px-2.5 inline-flex justify-center items-center gap-x-1.5 text-sm rounded-lg text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none dark:text-white dark:hover:bg-white/10 dark:focus:bg-white/10">
                <svg class="flex-shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                <span>Previous</span>
            </a>
        <?php endif; ?>

        <?php foreach ($pager->links() as $link): ?>
            <?php if ($link['active']): ?>
                <span class="min-h-[38px] min-w-[38px] flex justify-center items-center bg-blue-600 text-white py-2 px-2.5 text-sm rounded-lg focus:outline-none focus:bg-blue-600 dark:bg-blue-500 dark:text-white dark:focus:bg-blue-500" aria-current="page">
                    <?= $link['title'] ?>
                </span>
            <?php else: ?>
                <a href="<?= $link['uri'] ?>" class="min-h-[38px] min-w-[38px] flex justify-center items-center text-gray-800 hover:bg-gray-100 py-2 px-2.5 text-sm rounded-lg focus:outline-none focus:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none dark:text-white dark:hover:bg-white/10 dark:focus:bg-white/10">
                    <?= $link['title'] ?>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>

        <?php if ($pager->hasNext()): ?>
            <a href="<?= $pager->getNext() ?>" class="min-h-[38px] min-w-[38px] py-2 px-2.5 inline-flex justify-center items-center gap-x-1.5 text-sm rounded-lg text-gray-800 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none dark:text-white dark:hover:bg-white/10 dark:focus:bg-white/10">
                <span>Next</span>
                <svg class="flex-shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
            </a>
        <?php endif; ?>
    </nav>
<?php endif; ?>