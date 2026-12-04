<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Officers<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="max-w-[85rem] mx-auto">
    <!-- Header -->
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">Officers</h2>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Manage SSC officers and their information</p>
    </div>

    <!-- Alert Messages -->
    <?php if (session()->has('success')): ?>
        <div class="mb-4 p-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400" role="alert">
            <?= esc(session('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->has('error')): ?>
        <div class="mb-4 p-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400" role="alert">
            <?= esc(session('error')) ?>
        </div>
    <?php endif; ?>

    <!-- Add Officer Button -->
    <div class="mb-6">
        <a href="<?= base_url('officer/add') ?>" class="inline-flex items-center gap-x-2 px-4 py-2 text-sm font-semibold rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600">
            <svg class="flex-shrink-0 w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
            Add Officer
        </a>
    </div>

    <!-- Card -->
    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm">
        <div class="p-4 sm:p-7">
            <?php if (isset($pager)): ?>
            <div class="mb-6 flex justify-center">
                <div class="inline-flex rounded-md shadow-sm bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700">
                    <?= $pager->links('default', 'tailwind_pager') ?>
                </div>
            </div>
            <?php endif; ?>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead>
                        <tr>
                            <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Photo</th>
                            <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Name</th>
                            <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Position</th>
                            <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Program Year Section</th>
                            <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase">Contact</th>
                            <th scope="col" class="px-6 py-3 text-end text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        <?php foreach ($officers as $officer): ?>
                            <tr class="hover:bg-gray-50 dark:hover:bg-slate-800">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php
                                        $photoPath = FCPATH . 'uploads/' . ($officer['photo'] ?? '');
                                        $fallbackUrl = 'https://i.ibb.co/Cp38FdLC/logo.png';
                                        $photoUrl = (!empty($officer['photo']) && file_exists($photoPath))
                                            ? base_url('uploads/' . $officer['photo'])
                                            : $fallbackUrl;
                                    ?>
                                    <img class="inline-block h-10 w-10 rounded-full" src="<?= esc($photoUrl) ?>" alt="Officer Photo">
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-800 dark:text-gray-200"><?= esc($officer['name']) ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-800 dark:text-gray-200"><?= esc($officer['position']) ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-800 dark:text-gray-200"><?= esc($officer['program_year_section']) ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-800 dark:text-gray-200"><?= esc($officer['contact_number']) ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-end text-sm font-medium">
                                    <div class="flex justify-end gap-2">
                                        <a href="<?= base_url('officer/edit/' . $officer['id']) ?>" class="inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent text-blue-600 hover:text-blue-800 disabled:opacity-50 disabled:pointer-events-none dark:text-blue-500 dark:hover:text-blue-400 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600">
                                            <svg class="flex-shrink-0 w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
                                            Edit
                                        </a>
                                        <form method="POST" action="<?= base_url('officer/delete/' . $officer['id']) ?>" onsubmit="return confirm('Delete this officer and their attendance records?')">
                                            <?= csrf_field() ?><button type="submit" class="text-red-600">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>