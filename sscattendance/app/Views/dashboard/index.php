<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Dashboard<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="max-w-[85rem] px-4 py-10 sm:px-6 lg:px-8 lg:py-14 mx-auto">
    <!-- Date & Real-time Clock -->
    <div class="text-center mb-8">
        <h3 class="text-lg font-semibold text-gray-600 dark:text-gray-400" id="date"></h3>
        <h1 class="text-5xl font-bold text-gray-800 dark:text-white mt-2" id="clock"></h1>
    </div>

    <!-- Welcome Message -->
    <div class="text-center mb-8">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Welcome, <?= esc($user_name ?? 'User') ?> 👋</h2>
        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Email: <?= esc($user_email ?? '') ?></p>
    </div>

    <!-- Navigation Buttons -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
        <a href="<?= base_url('dashboard/recordAttendance') ?>"
           class="group relative flex items-center justify-center gap-x-2 text-sm font-semibold rounded-xl border border-transparent bg-gradient-to-r from-blue-600 to-blue-700 text-white hover:from-blue-700 hover:to-blue-800 disabled:opacity-50 disabled:pointer-events-none px-4 py-4 transition-all duration-300 shadow-soft hover:shadow-lg">
            <svg class="w-5 h-5 transition-transform group-hover:scale-110" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            Record Attendance
        </a>
        <a href="<?= base_url('dashboard/viewAttendance') ?>"
           class="group relative flex items-center justify-center gap-x-2 text-sm font-semibold rounded-xl border border-transparent bg-gradient-to-r from-indigo-600 to-indigo-700 text-white hover:from-indigo-700 hover:to-indigo-800 disabled:opacity-50 disabled:pointer-events-none px-4 py-4 transition-all duration-300 shadow-soft hover:shadow-lg">
            <svg class="w-5 h-5 transition-transform group-hover:scale-110" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                <circle cx="12" cy="12" r="3"/>
            </svg>
            View/Revert Status
        </a>
        <a href="<?= base_url('print') ?>"
           class="group relative flex items-center justify-center gap-x-2 text-sm font-semibold rounded-xl border border-transparent bg-gradient-to-r from-green-600 to-green-700 text-white hover:from-green-700 hover:to-green-800 disabled:opacity-50 disabled:pointer-events-none px-4 py-4 transition-all duration-300 shadow-soft hover:shadow-lg">
            <svg class="w-5 h-5 transition-transform group-hover:scale-110" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="6 9 6 2 18 2 18 9"/>
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                <rect x="6" y="14" width="12" height="8"/>
            </svg>
            Print Attendance
        </a>
        <a href="<?= base_url('officer') ?>"
           class="group relative flex items-center justify-center gap-x-2 text-sm font-semibold rounded-xl border border-transparent bg-gradient-to-r from-yellow-600 to-yellow-700 text-white hover:from-yellow-700 hover:to-yellow-800 disabled:opacity-50 disabled:pointer-events-none px-4 py-4 transition-all duration-300 shadow-soft hover:shadow-lg">
            <svg class="w-5 h-5 transition-transform group-hover:scale-110" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/>
            </svg>
            Add/Edit Officer
        </a>
    </div>

    <!-- Stats -->
    <div class="grid sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
        <!-- Total Officers -->
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-soft hover:shadow-lg transition-all duration-300">
            <div class="p-4">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <span class="inline-flex items-center justify-center h-12 w-12 rounded-lg bg-indigo-100 dark:bg-indigo-900/30 text-indigo-800 dark:text-indigo-400">
                            <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                <circle cx="9" cy="7" r="4"/>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                            </svg>
                        </span>
                    </div>
                    <div class="grow ms-4">
                        <p class="text-xs uppercase tracking-wide font-semibold text-gray-800 dark:text-gray-200">
                            Total Officers
                        </p>
                        <div class="mt-2 flex items-center gap-x-2">
                            <h3 class="text-xl font-semibold text-gray-800 dark:text-white"><?= esc($officer_count ?? 0) ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Present -->
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-soft hover:shadow-lg transition-all duration-300">
            <div class="p-4">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <span class="inline-flex items-center justify-center h-12 w-12 rounded-lg bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-400">
                            <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 6 9 17l-5-5"/>
                            </svg>
                        </span>
                    </div>
                    <div class="grow ms-4">
                        <p class="text-xs uppercase tracking-wide font-semibold text-gray-800 dark:text-gray-200">
                            Present
                        </p>
                        <div class="mt-2 flex items-center gap-x-2">
                            <h3 class="text-xl font-semibold text-gray-800 dark:text-white"><?= esc($present_today ?? 0) ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Absent -->
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-soft hover:shadow-lg transition-all duration-300">
            <div class="p-4">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <span class="inline-flex items-center justify-center h-12 w-12 rounded-lg bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-400">
                            <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="18" y1="6" x2="6" y2="18"/>
                                <line x1="6" y1="6" x2="18" y2="18"/>
                            </svg>
                        </span>
                    </div>
                    <div class="grow ms-4">
                        <p class="text-xs uppercase tracking-wide font-semibold text-gray-800 dark:text-gray-200">
                            Absent
                        </p>
                        <div class="mt-2 flex items-center gap-x-2">
                            <h3 class="text-xl font-semibold text-gray-800 dark:text-white"><?= esc($absent_today ?? 0) ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Late -->
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-soft hover:shadow-lg transition-all duration-300">
            <div class="p-4">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <span class="inline-flex items-center justify-center h-12 w-12 rounded-lg bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-400">
                            <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <polyline points="12 6 12 12 16 14"/>
                            </svg>
                        </span>
                    </div>
                    <div class="grow ms-4">
                        <p class="text-xs uppercase tracking-wide font-semibold text-gray-800 dark:text-gray-200">
                            Late
                        </p>
                        <div class="mt-2 flex items-center gap-x-2">
                            <h3 class="text-xl font-semibold text-gray-800 dark:text-white"><?= esc($late_today ?? 0) ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Excused -->
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-soft hover:shadow-lg transition-all duration-300">
            <div class="p-4">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <span class="inline-flex items-center justify-center h-12 w-12 rounded-lg bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-400">
                            <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                <line x1="16" y1="2" x2="16" y2="6"/>
                                <line x1="8" y1="2" x2="8" y2="6"/>
                                <line x1="3" y1="10" x2="21" y2="10"/>
                            </svg>
                        </span>
                    </div>
                    <div class="grow ms-4">
                        <p class="text-xs uppercase tracking-wide font-semibold text-gray-800 dark:text-gray-200">
                            Excused
                        </p>
                        <div class="mt-2 flex items-center gap-x-2">
                            <h3 class="text-xl font-semibold text-gray-800 dark:text-white"><?= esc($excused_today ?? 0) ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                    <thead class="bg-gray-50 dark:bg-gray-900/40">
                        <tr>
                            <th scope="col" class="px-3 py-2 w-10 text-center font-semibold text-xs uppercase tracking-wider text-gray-600 dark:text-gray-300">#</th>
                            <th scope="col" class="px-3 py-2 text-left font-semibold text-xs uppercase tracking-wider text-gray-600 dark:text-gray-300">Photo</th>
                            <th scope="col" class="px-3 py-2 text-left font-semibold text-xs uppercase tracking-wider text-gray-600 dark:text-gray-300">Name</th>
                            <th scope="col" class="px-3 py-2 text-left font-semibold text-xs uppercase tracking-wider text-gray-600 dark:text-gray-300">Position</th>
                            <th scope="col" class="px-3 py-2 text-left font-semibold text-xs uppercase tracking-wider text-gray-600 dark:text-gray-300">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        <?php
                        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                        $perPage = 10;
                        $start = ($page - 1) * $perPage + 1;
                        ?>
                        <?php foreach ($officers as $i => $officer): ?>
                            <tr class="hover:bg-blue-50 dark:hover:bg-gray-700/40 transition-colors">
                                <td class="px-3 py-2 text-center font-medium text-gray-700 dark:text-gray-200">
                                    <?= $start + $i ?>
                                </td>
                                <td class="px-3 py-2">
                                    <?php
                                    $photoPath = FCPATH . 'uploads/' . ($officer['photo'] ?? '');
                                    $fallbackUrl = 'https://i.ibb.co/Cp38FdLC/logo.png';
                                    $photoUrl = (!empty($officer['photo']) && file_exists($photoPath))
                                        ? base_url('uploads/' . $officer['photo'])
                                        : $fallbackUrl;
                                    ?>
                                    <img class="h-9 w-9 rounded-full object-cover border border-gray-200 dark:border-gray-700" src="<?= esc($photoUrl) ?>" alt="Officer Photo">
                                </td>
                                <td class="px-3 py-2 font-medium text-gray-800 dark:text-white">
                                    <?= esc($officer['name']) ?>
                                </td>
                                <td class="px-3 py-2 text-gray-600 dark:text-gray-300">
                                    <?= esc($officer['position']) ?>
                                </td>
                                <td class="px-3 py-2">
                                    <?php
                                    $statusClass = '';
                                    $statusText = '';
                                    switch (strtolower($officer['status'])) {
                                        case 'present':
                                            $statusClass = 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400';
                                            $statusText = 'Present';
                                            break;
                                        case 'absent':
                                            $statusClass = 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400';
                                            $statusText = 'Absent';
                                            break;
                                        case 'late':
                                            $statusClass = 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400';
                                            $statusText = 'Late';
                                            break;
                                        case 'excused':
                                            $statusClass = 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400';
                                            $statusText = 'Excused';
                                            break;
                                        default:
                                            $statusClass = 'bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-400';
                                            $statusText = 'Not Set';
                                    }
                                    ?>
                                    <span class="inline-flex items-center gap-1.5 py-1 px-3 rounded-full text-xs font-semibold <?= $statusClass ?>">
                                        <?= esc($statusText) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    // Update date and time
    function updateDateTime() {
        const now = new Date();
        const dateOptions = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        const timeOptions = { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true };

        document.getElementById('date').textContent = now.toLocaleDateString('en-US', dateOptions);
        document.getElementById('clock').textContent = now.toLocaleTimeString('en-US', timeOptions);
    }

    // Update immediately and then every second
    updateDateTime();
    setInterval(updateDateTime, 1000);
</script>
<?= $this->endSection() ?>