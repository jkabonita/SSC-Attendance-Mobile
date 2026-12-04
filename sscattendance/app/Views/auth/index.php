<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Attendance Status<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="max-w-5xl mx-auto px-4 py-10">
    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-soft p-8">
        <h1 class="text-2xl font-bold text-center text-gray-800 dark:text-white mb-6">SSC Attendance Status List</h1>
        <!-- Search Input -->
        <div class="mb-6">
            <input type="text" id="searchInput" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-white focus:ring-blue-500 focus:border-blue-500 text-sm p-3 transition-all" placeholder="Search by name or position..." onkeyup="filterOfficers()">
        </div>
        <!-- Officers Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6" id="officerGrid">
            <!-- Officers will be loaded here dynamically -->
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function filterOfficers() {
    let input = document.getElementById("searchInput").value.toLowerCase();
    let officers = document.querySelectorAll(".officer-card");
    officers.forEach(officer => {
        let name = officer.getAttribute("data-name");
        let position = officer.getAttribute("data-position");
        if (name.includes(input) || position.includes(input)) {
            officer.style.display = "block";
        } else {
            officer.style.display = "none";
        }
    });
}

function fetchOfficerStatuses() {
    $.ajax({
        url: '<?= base_url('auth/getAttendanceStatus') ?>',
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.officers && Array.isArray(response.officers)) {
                let html = '';
                response.officers.forEach(function(officer) {
                    html += `
                        <div class="officer-card bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-lg shadow-md hover:shadow-lg p-4 flex flex-col items-center transition-transform duration-200 hover:scale-105" data-name="${officer.name.toLowerCase()}" data-position="${officer.position ? officer.position.toLowerCase() : ''}">
                            <img src="<?= base_url('uploads/') ?>${officer.photo}" alt="Officer Photo" class="w-20 h-20 object-cover rounded-full border-2 border-gray-200 dark:border-gray-700 mb-3">
                            <h1 class="font-semibold text-lg text-center text-gray-800 dark:text-white">${officer.name}</h1>
                            <p class="text-center text-sm text-gray-500 dark:text-gray-400">${officer.position || "No position"}</p>
                            <p class="mt-2 text-center text-base font-semibold ${getStatusClass(officer.status)}">
                                ${officer.status || 'No status'}
                            </p>
                        </div>
                    `;
                });
                $('#officerGrid').html(html);
            } else {
                $('#officerGrid').html('<p class="text-center text-red-500 dark:text-red-400 col-span-full">No officers data found.</p>');
            }
        },
        error: function() {
            $('#officerGrid').html('<p class="text-center text-red-500 dark:text-red-400 col-span-full">Failed to load attendance status.</p>');
        }
    });
}

function getStatusClass(status) {
    if (!status || status === 'No Status') return 'text-gray-500 dark:text-gray-400';
    switch(status.toLowerCase()) {
        case 'present':
            return 'text-green-600 dark:text-green-400';
        case 'absent':
            return 'text-red-600 dark:text-red-400';
        case 'late':
            return 'text-amber-600 dark:text-amber-400';
        case 'excused':
            return 'text-blue-600 dark:text-blue-400';
        default:
            return 'text-gray-500 dark:text-gray-400';
    }
}

$(document).ready(fetchOfficerStatuses);
setInterval(fetchOfficerStatuses, 5000);
</script>
<?= $this->endSection() ?>