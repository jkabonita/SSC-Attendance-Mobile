<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Verify Password<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="max-w-md mx-auto px-4 py-10">
    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-soft p-8">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">Verify Password</h1>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="mb-4 p-3 rounded-lg bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 text-center text-sm">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>
        <form method="POST" action="<?= base_url('settings/verify') ?>" class="space-y-6">
                <?= csrf_field() ?>
            <div>
                <label for="password" class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-1">Password</label>
                <input type="password" name="password" id="password" class="block w-full rounded-lg border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-white focus:ring-blue-500 focus:border-blue-500 text-sm p-3 transition-all" required>
            </div>
            <button type="submit" class="w-full py-2 px-4 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold transition-all">Verify</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>