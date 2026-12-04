<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Record Attendance<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="max-w-[85rem] px-4 py-10 sm:px-6 lg:px-8 lg:py-14 mx-auto">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Record Attendance</h1>
        <a href="<?= base_url('dashboard') ?>"
           class="inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-gray-200 dark:border-gray-700 text-gray-800 dark:text-gray-200 hover:border-gray-300 dark:hover:border-gray-500 hover:text-gray-900 dark:hover:text-white focus:outline-none focus:ring-2 focus:ring-gray-200 dark:focus:ring-gray-700 px-4 py-2 transition-all">
            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m15 18-6-6 6-6"/>
            </svg>
            Back to Dashboard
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
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                    <thead class="bg-gray-50 dark:bg-gray-900/40">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left">
                                <div class="flex items-center gap-x-2">
                                    <span class="text-xs font-semibold uppercase tracking-wide text-gray-800 dark:text-gray-200">
                                        Photo
                                    </span>
                                </div>
                            </th>
                            <th scope="col" class="px-6 py-3 text-left">
                                <div class="flex items-center gap-x-2">
                                    <span class="text-xs font-semibold uppercase tracking-wide text-gray-800 dark:text-gray-200">
                                        Name
                                    </span>
                                </div>
                            </th>
                            <th scope="col" class="px-6 py-3 text-left">
                                <div class="flex items-center gap-x-2">
                                    <span class="text-xs font-semibold uppercase tracking-wide text-gray-800 dark:text-gray-200">
                                        Position
                                    </span>
                                </div>
                            </th>
                            <th scope="col" class="px-6 py-3 text-left">
                                <div class="flex items-center gap-x-2">
                                    <span class="text-xs font-semibold uppercase tracking-wide text-gray-800 dark:text-gray-200">
                                        Status
                                    </span>
                                </div>
                            </th>
                            <th scope="col" class="px-6 py-3 text-left">
                                <div class="flex items-center gap-x-2">
                                    <span class="text-xs font-semibold uppercase tracking-wide text-gray-800 dark:text-gray-200">
                                        Action
                                    </span>
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        <?php foreach ($officers as $officer): ?>
                            <tr id="row-<?= (int) $officer['id'] ?>" class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                <td class="h-px w-px whitespace-nowrap">
                                    <div class="px-6 py-3">
                                        <?php
                                            $photoPath = FCPATH . 'uploads/' . ($officer['photo'] ?? '');
                                            $fallbackUrl = 'https://i.ibb.co/Cp38FdLC/logo.png';
                                            $photoUrl = (!empty($officer['photo']) && file_exists($photoPath))
                                                ? base_url('uploads/' . $officer['photo'])
                                                : $fallbackUrl;
                                        ?>
                                        <img class="inline-block h-10 w-10 rounded-full" src="<?= esc($photoUrl) ?>" alt="Officer Photo">
                                    </div>
                                </td>
                                <td class="h-px w-px whitespace-nowrap">
                                    <div class="px-6 py-3">
                                        <span class="font-medium text-gray-800 dark:text-white"><?= esc($officer['name']) ?></span>
                                    </div>
                                </td>
                                <td class="h-px w-px whitespace-nowrap">
                                    <div class="px-6 py-3">
                                        <span class="text-sm text-gray-600 dark:text-gray-400"><?= esc($officer['position']) ?></span>
                                    </div>
                                </td>
                                <td class="h-px w-px whitespace-nowrap">
                                    <div class="px-6 py-3">
                                        <span id="status-<?= (int) $officer['id'] ?>"
                                              class="inline-flex items-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium
                                                     <?php
                                                        if (!empty($officer['status'])) {
                                                            $status = strtolower($officer['status']);
                                                            switch ($status) {
                                                                case 'present':
                                                                    echo 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400';
                                                                    break;
                                                                case 'absent':
                                                                    echo 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400';
                                                                    break;
                                                                case 'late':
                                                                    echo 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400';
                                                                    break;
                                                                case 'excused':
                                                                    echo 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400';
                                                                    break;
                                                                default:
                                                                    echo 'bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-400';
                                                            }
                                                        } else {
                                                            echo 'bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-400';
                                                        }
                                                    ?>">
                                            <?= empty($officer['status']) ? 'No status' : esc($officer['status']) ?>
                                        </span>
                                    </div>
                                </td>
                                <td class="h-px w-px whitespace-nowrap">
                                    <div class="px-6 py-3">
                                        <div class="flex flex-col gap-2">
                                            <button onclick="updateAttendance(<?= (int) $officer['id'] ?>, 'Present')"
                                                    class="inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-green-600 text-white hover:bg-green-700 dark:bg-green-700 dark:hover:bg-green-800 disabled:opacity-50 disabled:pointer-events-none px-4 py-2 transition-all">
                                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="20 6 9 17 4 12"/>
                                                </svg>
                                                Present
                                            </button>
                                            <button onclick="updateAttendance(<?= (int) $officer['id'] ?>, 'Absent')"
                                                    class="inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-red-600 text-white hover:bg-red-700 dark:bg-red-700 dark:hover:bg-red-800 disabled:opacity-50 disabled:pointer-events-none px-4 py-2 transition-all">
                                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <line x1="18" y1="6" x2="6" y2="18"/>
                                                    <line x1="6" y1="6" x2="18" y2="18"/>
                                                </svg>
                                                Absent
                                            </button>
                                            <button onclick="updateAttendance(<?= (int) $officer['id'] ?>, 'Late')"
                                                    class="inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-yellow-600 text-white hover:bg-yellow-700 dark:bg-yellow-700 dark:hover:bg-yellow-800 disabled:opacity-50 disabled:pointer-events-none px-4 py-2 transition-all">
                                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <circle cx="12" cy="12" r="10"/>
                                                    <polyline points="12 6 12 12 16 14"/>
                                                </svg>
                                                Late
                                            </button>
                                            <button onclick="updateAttendance(<?= (int) $officer['id'] ?>, 'Excused')"
                                                    class="inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-800 disabled:opacity-50 disabled:pointer-events-none px-4 py-2 transition-all">
                                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                                    <line x1="16" y1="2" x2="16" y2="6"/>
                                                    <line x1="8" y1="2" x2="8" y2="6"/>
                                                    <line x1="3" y1="10" x2="21" y2="10"/>
                                                </svg>
                                                Excused
                                            </button>
                                        </div>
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

<!-- Toast -->
<div id="toast" class="fixed top-4 right-4 z-50 hidden">
    <div class="max-w-sm bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-lg">
        <div class="p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="w-4 h-4 text-green-500 dark:text-green-400" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 6 9 17l-5-5"/>
                    </svg>
                </div>
                <div class="ms-3">
                    <p id="toast-message" class="text-sm text-gray-800 dark:text-gray-200"></p>
                </div>
                <div class="ms-auto">
                    <button type="button" class="inline-flex flex-shrink-0 justify-center items-center h-5 w-5 rounded-lg text-gray-800 dark:text-gray-200 opacity-50 hover:opacity-100 focus:outline-none focus:opacity-100" onclick="hideToast()">
                        <span class="sr-only">Close</span>
                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"/>
                            <line x1="6" y1="6" x2="18" y2="18"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    window.updateAttendance = function(officerId, status) {
        console.log('Updating attendance for officer:', officerId, 'to status:', status);
        // Disable all buttons for this officer while updating
        const buttons = document.querySelectorAll(`#row-${officerId} button`);
        buttons.forEach(button => button.disabled = true);

        // Create form data
        const formData = new FormData();
        formData.append('officer_id', officerId);
        formData.append('status', status);
        formData.append(<?= json_encode(csrf_token()) ?>, <?= json_encode(csrf_hash()) ?>);

        // Make the request
        fetch("<?= base_url('dashboard/updateAttendance') ?>", {
            method: 'POST',
            body: formData
        })
        .then(response => {
            console.log('Response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Response data:', data);
            if (data.success) {
                const statusElement = document.getElementById(`status-${officerId}`);
                if (statusElement) {
                    statusElement.textContent = status;
                    // Remove all status-related classes
                    statusElement.className = 'inline-flex items-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium';
                    // Add new status classes
                    statusElement.classList.add(
                        `bg-${status.toLowerCase()}-100`,
                        `text-${status.toLowerCase()}-800`
                    );
                    window.showToast("Attendance updated successfully!");
                } else {
                    console.error('Status element not found:', `status-${officerId}`);
                    window.showToast("Error: Status element not found", true);
                }
            } else {
                console.error('Server returned error:', data);
                window.showToast("Error updating attendance.", true);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            window.showToast("Error updating attendance.", true);
        })
        .finally(() => {
            // Re-enable all buttons
            buttons.forEach(button => button.disabled = false);
        });
    }

    window.showToast = function(message, isError = false) {
        console.log('Showing toast:', message, 'isError:', isError);
        const toast = document.getElementById('toast');
        const toastMessage = document.getElementById('toast-message');
        const icon = toast.querySelector('svg');
        if (!toast || !toastMessage || !icon) {
            console.error('Toast elements not found');
            return;
        }
        toastMessage.textContent = message;
        toast.classList.remove('hidden');
        if (isError) {
            icon.classList.remove('text-green-500');
            icon.classList.add('text-red-500');
        } else {
            icon.classList.remove('text-red-500');
            icon.classList.add('text-green-500');
        }
        setTimeout(window.hideToast, 3000);
    }

    window.hideToast = function() {
        const toast = document.getElementById('toast');
        if (toast) {
            toast.classList.add('hidden');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        console.log('Document loaded, attendance functionality initialized');
    });
</script>
<?= $this->endSection() ?>