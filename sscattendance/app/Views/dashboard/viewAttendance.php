<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>View Attendance<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="max-w-[85rem] px-4 py-10 sm:px-6 lg:px-8 lg:py-14 mx-auto bg-gray-50 dark:bg-slate-900">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">View Attendance</h1>
        <p class="mt-2 text-base text-gray-700 dark:text-gray-300">View and manage officer attendance records</p>
    </div>

    <!-- Back Button -->
    <div class="mb-4">
        <a href="<?= base_url('dashboard') ?>" class="inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent text-indigo-600 hover:text-indigo-800 disabled:opacity-50 disabled:pointer-events-none dark:text-indigo-500 dark:hover:text-indigo-400 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600">
            <svg class="flex-shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
            Back to Dashboard
        </a>
    </div>

    <!-- Success Message -->
    <?php if (session()->getFlashdata('success')): ?>
    <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-4 dark:bg-green-900/50" role="alert">
        <p class="font-medium text-green-800 dark:text-green-200"><?= esc(session()->getFlashdata('success')) ?></p>
    </div>
    <?php endif; ?>

    <!-- Error Message -->
    <?php if (session()->getFlashdata('error')): ?>
    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-4 dark:bg-red-900/50" role="alert">
        <p class="font-medium text-red-800 dark:text-red-200"><?= esc(session()->getFlashdata('error')) ?></p>
    </div>
    <?php endif; ?>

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
                <div class="p-1.5 min-w-full inline-block align-middle">
                    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden dark:bg-slate-800 dark:border-gray-700">
                        <form id="clearAttendanceForm" method="post" action="<?= base_url('dashboard/clearAttendance') ?>">
                <?= csrf_field() ?>
                            <div class="flex justify-between items-center mb-4 p-4">
                            <div>
                                <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Officers</h2>
                                <p class="text-sm text-gray-700 dark:text-gray-300">Select officers to clear their attendance status</p>
                            </div>
                            <div>
                                <div class="inline-flex gap-x-2">
                                        <button type="submit" name="clear_status" value="1" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-indigo-600 text-white hover:bg-indigo-700 disabled:opacity-50 disabled:pointer-events-none dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600">
                                        <svg class="flex-shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                                        Clear Selected Status
                                    </button>
                                </div>
                            </div>
                        </div>

                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-slate-700">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-start">
                                        <div class="flex items-center gap-x-2">
                                            <span class="text-xs font-semibold uppercase tracking-wide text-gray-800 dark:text-gray-200">
                                                Photo
                                            </span>
                                        </div>
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-start">
                                        <div class="flex items-center gap-x-2">
                                            <span class="text-xs font-semibold uppercase tracking-wide text-gray-800 dark:text-gray-200">
                                                Name
                                            </span>
                                        </div>
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-start">
                                        <div class="flex items-center gap-x-2">
                                            <span class="text-xs font-semibold uppercase tracking-wide text-gray-800 dark:text-gray-200">
                                                Position
                                            </span>
                                        </div>
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-start">
                                        <div class="flex items-center gap-x-2">
                                            <span class="text-xs font-semibold uppercase tracking-wide text-gray-800 dark:text-gray-200">
                                                Status
                                            </span>
                                        </div>
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-start">
                                        <div class="flex items-center gap-x-2">
                                            <input type="checkbox" id="select-all" class="size-4 border-gray-300 rounded text-indigo-600 focus:ring-indigo-500 dark:bg-slate-900 dark:border-gray-700 dark:checked:bg-indigo-500 dark:checked:border-indigo-500 dark:focus:ring-offset-gray-800">
                                            <span class="text-xs font-semibold uppercase tracking-wide text-gray-800 dark:text-gray-200">
                                                Select
                                            </span>
                                        </div>
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                <?php if (empty($officers)): ?>
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                                        No officers found.
                                    </td>
                                </tr>
                                <?php else: ?>
                                    <?php foreach ($officers as $officer): ?>
                                    <tr class="hover:bg-gray-50 dark:hover:bg-slate-700/50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <?php
                                            $photoPath = FCPATH . 'uploads/' . ($officer['photo'] ?? '');
                                            $fallbackUrl = 'https://i.ibb.co/Cp38FdLC/logo.png';
                                            $photoUrl = (!empty($officer['photo']) && file_exists($photoPath))
                                                ? base_url('uploads/' . $officer['photo'])
                                                : $fallbackUrl;
                                            ?>
                                            <img class="size-10 rounded-full ring-2 ring-gray-200 dark:ring-gray-700" src="<?= esc($photoUrl) ?>" alt="Officer Photo">
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900 dark:text-white"><?= esc($officer['name']) ?></div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-600 dark:text-gray-400"><?= esc($officer['position']) ?></div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <?php if (!empty($officer['status'])): ?>
                                                <?php
                                                $statusColors = [
                                                    'Present' => 'bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-200',
                                                    'Absent' => 'bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-200',
                                                    'Late' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/50 dark:text-yellow-200',
                                                    'Excused' => 'bg-purple-100 text-purple-800 dark:bg-purple-900/50 dark:text-purple-200'
                                                ];
                                                $colorClass = $statusColors[$officer['status']] ?? 'bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-200';
                                                ?>
                                                <span class="inline-flex items-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium <?= $colorClass ?>">
                                                    <?= esc($officer['status']) ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="inline-flex items-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-700/50 dark:text-gray-200">
                                                    No Status
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <input type="checkbox" name="attendance_ids[]" value="<?= (int) $officer['id'] ?>" class="size-4 border-gray-300 rounded text-indigo-600 focus:ring-indigo-500 dark:bg-slate-900 dark:border-gray-700 dark:checked:bg-indigo-500 dark:checked:border-indigo-500 dark:focus:ring-offset-gray-800 checkbox-item">
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    document.getElementById("select-all").addEventListener("change", function () {
        let checkboxes = document.querySelectorAll(".checkbox-item");
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
    });
</script>
<?= $this->endSection() ?>