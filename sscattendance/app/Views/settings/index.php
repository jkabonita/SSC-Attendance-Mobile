<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>System Settings<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="max-w-xl mx-auto px-4 py-10">
    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-soft p-8">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">System Settings</h1>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="mb-4 p-3 rounded-lg bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 text-center text-sm">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>
        <form method="POST" action="<?= base_url('settings/update') ?>" enctype="multipart/form-data" class="space-y-6">
                <?= csrf_field() ?>
            <div>
                <label for="system_name" class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-1">System Name</label>
                <input type="text" name="system_name" id="system_name" value="<?= esc($system_name) ?>" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-white focus:ring-blue-500 focus:border-blue-500 text-sm p-3 transition-all" required>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-1">Current Logo</label>
                <?php if ($logo): ?>
                    <img src="<?= base_url($logo) ?>" alt="Logo" class="w-20 h-20 rounded-full border-2 border-gray-200 dark:border-gray-700 mb-2">
                <?php else: ?>
                    <span class="text-gray-500 dark:text-gray-400">No logo uploaded.</span>
                <?php endif; ?>
            </div>
            <div>
                <label for="logo" class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-1">Upload New Logo</label>
                <input type="file" name="logo" id="logo" accept="image/*" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:bg-gray-900 dark:text-gray-400 dark:border-gray-700 focus:outline-none">
            </div>
            <button type="submit" class="w-full py-2 px-4 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold transition-all">Save Settings</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>