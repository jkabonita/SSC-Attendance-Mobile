<?php
use App\Models\SettingsModel;
$settingsModel = new SettingsModel();
$systemName = $settingsModel->getSetting('system_name') ?? (config('Organization')->systemName ?? 'SSC Attendance System');
$logo = $settingsModel->getSetting('logo') ?? (config('Organization')->logo ?? 'images/ssc-mark.svg');
?>
<!DOCTYPE html>
<html lang="en" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title') ?> - SSC Attendance Tracker</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?= base_url('images/ssc-mark.svg') ?>">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- DaisyUI -->
    <link href="https://cdn.jsdelivr.net/npm/daisyui@3.9.4/dist/full.css" rel="stylesheet" type="text/css" />

    <!-- Preline UI -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/preline@2.0.3/dist/preline.min.css">

    <!-- Custom Styles -->
    <style>
        [x-cloak] { display: none !important; }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #555;
        }

        /* Smooth Transitions */
        .transition-all {
            transition: all 0.3s ease-in-out;
        }

        /* Glass Effect */
        .glass-effect {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .dark .glass-effect {
            background: rgba(17, 24, 39, 0.7);
        }
    </style>

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                        },
                        secondary: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            200: '#e2e8f0',
                            300: '#cbd5e1',
                            400: '#94a3b8',
                            500: '#64748b',
                            600: '#475569',
                            700: '#334155',
                            800: '#1e293b',
                            900: '#0f172a',
                        }
                    },
                    boxShadow: {
                        'soft': '0 2px 15px -3px rgba(0, 0, 0, 0.07), 0 10px 20px -2px rgba(0, 0, 0, 0.04)',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 min-h-screen">
    <!-- Header -->
    <header class="sticky top-0 inset-x-0 flex flex-wrap sm:justify-start sm:flex-nowrap z-[48] w-full glass-effect border-b border-gray-200 dark:border-gray-700">
        <nav class="flex basis-full items-center w-full mx-auto px-4 sm:px-6 md:px-8" aria-label="Global">
            <!-- Logo -->
            <div class="flex items-center gap-x-2">
                <a class="flex-none rounded-xl text-xl inline-block font-semibold focus:outline-none focus:opacity-80" href="<?= base_url() ?>" aria-label="SSC Attendance">
                    <img class="w-10 h-auto" src="<?= base_url($logo) ?>" alt="Logo">
                </a>
                <span class="text-xl font-semibold text-gray-800 dark:text-white"><?= esc($systemName) ?></span>
            </div>

            <div class="w-full flex items-center justify-end ms-auto gap-x-2 sm:gap-x-3">
                <!-- Theme Toggle -->
                <button id="theme-toggle" type="button" class="flex items-center gap-x-2 font-medium text-gray-500 hover:text-blue-600 dark:text-gray-400 dark:hover:text-gray-300 transition-all p-2 rounded-lg" aria-label="Toggle dark mode">
                    <svg id="theme-toggle-dark-icon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
                    <svg id="theme-toggle-light-icon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
                </button>

                <?php if (session()->get('admin_logged_in')): ?>
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-medium text-gray-800 dark:text-white"><?= session()->get('user_name') ?? 'User' ?></span>
                        <form method="POST" action="<?= base_url('logout') ?>" class="inline">
                <?= csrf_field() ?>
                            <button type="submit" class="inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent text-red-600 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300 transition-all">
                                <svg class="flex-shrink-0 w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                                Logout
                            </button>
                        </form>
                    </div>
                <?php endif; ?>

                <?php if (session()->get('admin_logged_in')): ?>
                    <a href="<?= base_url('settings') ?>" class="inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-gray-300 dark:border-gray-700 text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 px-3 py-2 transition-all ml-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 8 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 5 15.4a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 5 8.6a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 8 4.6a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09A1.65 1.65 0 0 0 16 4.6a1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 8c.14.31.22.65.22 1v.09A1.65 1.65 0 0 0 21 12a1.65 1.65 0 0 0-1.6 1.4z"/></svg>
                        Settings
                    </a>
                <?php endif; ?>
            </div>
        </nav>
    </header>

    <!-- Navigation Menu -->
    <?php if (session()->get('admin_logged_in')): ?>
    <div class="sticky top-[73px] z-40 w-full glass-effect border-b border-gray-200 dark:border-gray-700">
        <div class="px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center space-x-2 sm:space-x-4 overflow-x-auto whitespace-nowrap scrollbar-hide">
                    <a href="<?= base_url() ?>" class="flex items-center gap-x-2 text-sm font-medium text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-gray-300 transition-all px-2 py-1 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                        <svg class="flex-shrink-0 w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                        <span class="hidden sm:inline">Dashboard</span>
                    </a>
                    <a href="<?= base_url('dashboard/recordAttendance') ?>" class="flex items-center gap-x-2 text-sm font-medium text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-gray-300 transition-all px-2 py-1 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                        <svg class="flex-shrink-0 w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                        <span class="hidden sm:inline">Record</span>
                    </a>
                    <a href="<?= base_url('dashboard/viewAttendance') ?>" class="flex items-center gap-x-2 text-sm font-medium text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-gray-300 transition-all px-2 py-1 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                        <svg class="flex-shrink-0 w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        <span class="hidden sm:inline">View</span>
                    </a>
                    <a href="<?= base_url('print') ?>" class="flex items-center gap-x-2 text-sm font-medium text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-gray-300 transition-all px-2 py-1 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                        <svg class="flex-shrink-0 w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                        <span class="hidden sm:inline">Print</span>
                    </a>
                    <a href="<?= base_url('officer') ?>" class="flex items-center gap-x-2 text-sm font-medium text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-gray-300 transition-all px-2 py-1 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                        <svg class="flex-shrink-0 w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
                        <span class="hidden sm:inline">Officers</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Main Content -->
    <div class="w-full pt-6 px-4 sm:px-6 md:px-8">
    <?= $this->renderSection('content') ?>
    </div>

    <!-- Footer -->
    <footer class="mt-auto w-full max-w-[85rem] py-10 px-4 sm:px-6 lg:px-8 mx-auto">
        <div class="text-center">
            <div>
                <a class="flex-none text-xl font-semibold text-black dark:text-white" href="<?= base_url() ?>" aria-label="SSC Attendance"><?= esc($systemName) ?></a>
            </div>
            <div class="mt-3">
                <p class="text-gray-500">© 2024 SSC Attendance. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Theme toggle logic
        document.addEventListener('DOMContentLoaded', function() {
            const themeToggle = document.getElementById('theme-toggle');
            const darkIcon = document.getElementById('theme-toggle-dark-icon');
            const lightIcon = document.getElementById('theme-toggle-light-icon');
            const root = document.documentElement;
            // Set initial icon
            function updateThemeIcon() {
                if (root.classList.contains('dark')) {
                    darkIcon.classList.add('hidden');
                    lightIcon.classList.remove('hidden');
                } else {
                    lightIcon.classList.add('hidden');
                    darkIcon.classList.remove('hidden');
                }
            }
            // Initial state
            updateThemeIcon();
            // Toggle theme
            themeToggle.addEventListener('click', function() {
                root.classList.toggle('dark');
                localStorage.setItem('hs_theme', root.classList.contains('dark') ? 'dark' : 'light');
                updateThemeIcon();
            });
            // Respect saved preference
            const savedTheme = localStorage.getItem('hs_theme');
            if (savedTheme) {
                root.classList.toggle('dark', savedTheme === 'dark');
                updateThemeIcon();
            }
        });
        // Initialize Preline
        document.addEventListener('DOMContentLoaded', function() {
            HSStaticMethods.autoInit();
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/preline@2.0.3/dist/preline.min.js"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>