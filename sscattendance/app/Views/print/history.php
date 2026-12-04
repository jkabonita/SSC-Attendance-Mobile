<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Print History<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="max-w-[85rem] px-4 py-10 sm:px-6 lg:px-8 lg:py-14 mx-auto bg-gray-50 dark:bg-slate-900">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Print History</h1>
        <p class="mt-2 text-base text-gray-700 dark:text-gray-300">View all attendance report print records</p>
    </div>

    <!-- Back Button -->
    <div class="mb-4">
        <a href="<?= base_url('dashboard') ?>" class="inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent text-indigo-600 hover:text-indigo-800 disabled:opacity-50 disabled:pointer-events-none dark:text-indigo-500 dark:hover:text-indigo-400 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600">
            <svg class="flex-shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
            Back to Dashboard
        </a>
    </div>

    <!-- Table -->
    <div class="flex flex-col">
        <div class="-m-1.5 overflow-x-auto">
            <div class="p-1.5 min-w-full inline-block align-middle">
                <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden dark:bg-slate-800 dark:border-gray-700">
                    <div class="px-6 py-4 grid gap-3 md:flex md:justify-between md:items-center border-b border-gray-200 dark:border-gray-700">
                        <div>
                            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Print Records</h2>
                            <p class="text-sm text-gray-700 dark:text-gray-300">List of all printed attendance reports</p>
                        </div>
                    </div>

                    <div class="overflow-x-auto -webkit-overflow-scrolling-touch">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-slate-700">
                                <tr>
                                    <th scope="col" class="px-4 sm:px-6 py-3 text-start">
                                        <div class="flex items-center gap-x-2">
                                            <span class="text-xs font-semibold uppercase tracking-wide text-gray-800 dark:text-gray-200">
                                                Event Name
                                            </span>
                                        </div>
                                    </th>
                                    <th scope="col" class="px-4 sm:px-6 py-3 text-start">
                                        <div class="flex items-center gap-x-2">
                                            <span class="text-xs font-semibold uppercase tracking-wide text-gray-800 dark:text-gray-200">
                                                Print Date
                                            </span>
                                        </div>
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                <?php if (!empty($history)): ?>
                                    <?php foreach ($history as $entry): ?>
                                        <tr class="hover:bg-gray-50 dark:hover:bg-slate-700/50">
                                            <td class="px-4 sm:px-6 py-3 sm:py-4">
                                                <div class="text-sm font-medium text-gray-900 dark:text-white break-words"><?= esc($entry['event_name']) ?></div>
                                            </td>
                                            <td class="px-4 sm:px-6 py-3 sm:py-4">
                                                <div class="text-sm text-gray-600 dark:text-gray-400 whitespace-nowrap">
                                                    <?= date('F j, Y g:i A', strtotime($entry['print_date'])) ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="2" class="px-4 sm:px-6 py-3 sm:py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                                            No print records found.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>