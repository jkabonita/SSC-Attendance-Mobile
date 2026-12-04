<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Edit Officer<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="max-w-[85rem] mx-auto">
    <!-- Header -->
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">Edit Officer</h2>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Update officer information</p>
    </div>

    <!-- Form Card -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm dark:bg-slate-900 dark:border-gray-700">
        <div class="p-4 sm:p-7">
            <?php if (session()->has('error')): ?>
                <div class="mb-4 p-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400" role="alert">
                    <?= esc(session('error')) ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('officer/edit/' . $officer['id']) ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <!-- Photo -->
                <div class="mb-4">
                    <label for="photo" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Photo</label>
                    <div class="mt-2 flex items-center gap-x-3">
                        <?php
                            $photoPath = FCPATH . 'uploads/' . ($officer['photo'] ?? '');
                            $fallbackUrl = 'https://i.ibb.co/Cp38FdLC/logo.png';
                            $photoUrl = (!empty($officer['photo']) && file_exists($photoPath))
                                ? base_url('uploads/' . $officer['photo'])
                                : $fallbackUrl;
                        ?>
                        <img class="inline-block h-16 w-16 rounded-full" src="<?= esc($photoUrl) ?>" alt="Current Photo">
                        <input type="file" name="photo" id="photo" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-slate-700 dark:file:text-slate-300">
                    </div>
                </div>

                <!-- Name -->
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Name</label>
                    <input type="text" name="name" id="name" value="<?= old('name', $officer['name']) ?>" class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400 dark:focus:ring-gray-600" required>
                </div>

                <!-- Position -->
                <div class="mb-4">
                    <label for="position" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Position</label>
                    <input type="text" name="position" id="position" value="<?= old('position', $officer['position']) ?>" class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400 dark:focus:ring-gray-600" required>
                </div>

                <!-- Program Year Section -->
                <div class="mb-4">
                    <label for="program_year_section" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Program Year Section</label>
                    <input type="text" name="program_year_section" id="program_year_section" value="<?= old('program_year_section', $officer['program_year_section']) ?>" class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400 dark:focus:ring-gray-600" required>
                </div>

                <!-- Email -->
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
                    <input type="email" name="email" id="email" value="<?= old('email', $officer['email']) ?>" class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400 dark:focus:ring-gray-600" required>
                </div>

                <!-- Address -->
                <div class="mb-4">
                    <label for="address" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Address</label>
                    <textarea name="address" id="address" rows="3" class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400 dark:focus:ring-gray-600" required><?= old('address', $officer['address']) ?></textarea>
                </div>

                <!-- Contact Number -->
                <div class="mb-4">
                    <label for="contact_number" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Contact Number</label>
                    <input type="text" name="contact_number" id="contact_number" value="<?= old('contact_number', $officer['contact_number']) ?>" class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400 dark:focus:ring-gray-600" required>
                </div>

                <!-- Birthdate -->
                <div class="mb-4">
                    <label for="birthdate" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Birthdate</label>
                    <input type="date" name="birthdate" id="birthdate" value="<?= old('birthdate', $officer['birthdate']) ?>" class="py-3 px-4 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400 dark:focus:ring-gray-600" required>
                </div>

                <!-- Buttons -->
                <div class="mt-6 flex items-center gap-x-2">
                    <a href="<?= base_url('officer') ?>" class="py-3 px-4 inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-gray-200 text-gray-800 hover:bg-gray-100 hover:text-blue-600 disabled:opacity-50 disabled:pointer-events-none dark:border-gray-700 dark:text-white dark:hover:bg-gray-700 dark:hover:text-white dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600">
                        Cancel
                    </a>
                    <button type="submit" class="py-3 px-4 inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>