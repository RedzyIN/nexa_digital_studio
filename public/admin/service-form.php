<?php

require dirname(__DIR__, 2) . '/app/bootstrap.php';
require BASE_PATH . '/app/Support/validation.php';

Auth::requireLogin();

$serviceId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$service = $serviceId > 0 ? ServiceRepository::find($serviceId) : null;

if ($serviceId > 0 && $service === null) {
    flash_set('error', 'Layanan tidak ditemukan.');
    redirect('services.php');
}

$isEdit = $service !== null;
$errors = [];
$imageError = null;
$values = [
    'title' => (string) ($service['title'] ?? ''),
    'slug' => (string) ($service['slug'] ?? ''),
    'short_description' => (string) ($service['short_description'] ?? ''),
    'description' => (string) ($service['description'] ?? ''),
    'icon' => (string) ($service['icon'] ?? 'globe'),
    'status' => (string) ($service['status'] ?? 'draft'),
    'sort_order' => (string) ($service['sort_order'] ?? '0'),
    'is_featured' => (int) ($service['is_featured'] ?? 0),
];

if (is_post()) {
    require_csrf();

    $values = [
        'title' => post_string('title'),
        'slug' => post_string('slug') === '' ? slugify(post_string('title')) : slugify(post_string('slug')),
        'short_description' => post_string('short_description'),
        'description' => post_string('description'),
        'icon' => post_string('icon'),
        'status' => post_string('status'),
        'sort_order' => post_string('sort_order'),
        'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
    ];

    $errors = validate_service_input($values);

    $newImage = null;

    if ($errors === []) {
        try {
            $newImage = ImageUpload::store($_FILES['image'] ?? [], 'service');
        } catch (RuntimeException $exception) {
            $imageError = $exception->getMessage();
        }
    }

    if ($errors === [] && $imageError === null) {
        $data = [
            'title' => $values['title'],
            'slug' => ServiceRepository::uniqueSlug($values['slug'], $isEdit ? (int) $service['id'] : null),
            'short_description' => $values['short_description'],
            'description' => $values['description'],
            'icon' => $values['icon'],
            'image_path' => $newImage ?? ($service['image_path'] ?? null),
            'status' => $values['status'],
            'is_featured' => $values['is_featured'],
            'sort_order' => (int) $values['sort_order'],
        ];

        try {
            if ($isEdit) {
                ServiceRepository::update((int) $service['id'], $data);

                if ($newImage !== null) {
                    ImageUpload::delete($service['image_path']);
                }

                flash_set('success', 'Layanan "' . $data['title'] . '" sudah diperbarui.');
            } else {
                ServiceRepository::create($data);
                flash_set('success', 'Layanan "' . $data['title'] . '" sudah ditambahkan.');
            }

            redirect('services.php');
        } catch (PDOException $exception) {
            ImageUpload::delete($newImage);
            error_log('Penyimpanan layanan gagal: ' . $exception->getMessage());
            $imageError = 'Layanan gagal disimpan. Coba lagi.';
        }
    } elseif ($newImage !== null) {
        ImageUpload::delete($newImage);
    }
}

$iconOptions = [
    'globe' => 'Globe — Website',
    'code' => 'Code — Aplikasi',
    'compass' => 'Compass — Konsultasi',
    'settings' => 'Settings — Pengelolaan sistem',
    'layers' => 'Layers — Desain antarmuka',
    'briefcase' => 'Briefcase — Layanan umum',
    'shield' => 'Shield — Keamanan',
    'sparkles' => 'Sparkles — Kreatif',
];

$formTitle = $isEdit ? 'Ubah layanan' : 'Tambah layanan';
$currentImage = $isEdit ? $service['image_path'] : null;

$adminPage = 'services';
$adminTitle = $formTitle;
$adminDescription = 'Lengkapi detail layanan. Kolom bertanda wajib harus diisi.';
$unreadMessages = MessageRepository::countNew();

require dirname(__DIR__, 2) . '/app/views/layouts/admin-header.php';
?>

<form class="grid gap-6 xl:grid-cols-3" method="post" action="service-form.php<?= $isEdit ? '?id=' . (int) $service['id'] : '' ?>" enctype="multipart/form-data" novalidate data-validate-form>
    <?= Csrf::field() ?>
    <div class="space-y-6 xl:col-span-2">
        <section class="card p-5 sm:p-6">
            <h2 class="text-base font-semibold text-navy-950">Detail layanan</h2>
            <div class="mt-5 space-y-5">
                <div data-field class="<?= has_error($errors, 'title') ? 'field-invalid' : '' ?>">
                    <label class="form-label" for="service-title">Nama layanan</label>
                    <input class="form-input" id="service-title" name="title" type="text" required minlength="3" maxlength="150" value="<?= e($values['title']) ?>" placeholder="Contoh: Website Development" data-field-input>
                    <p class="form-error"><?= has_error($errors, 'title') ? e(field_error($errors, 'title')) : 'Masukkan nama layanan minimal 3 karakter.' ?></p>
                </div>

                <div data-field class="<?= has_error($errors, 'slug') ? 'field-invalid' : '' ?>">
                    <label class="form-label" for="service-slug">Slug</label>
                    <input class="form-input" id="service-slug" name="slug" type="text" maxlength="180" value="<?= e($values['slug']) ?>" placeholder="website-development" data-field-input>
                    <p class="form-help">Kosongkan untuk membuat slug otomatis dari nama layanan. Slug duplikat ditambah akhiran angka.</p>
                    <p class="form-error"><?= has_error($errors, 'slug') ? e(field_error($errors, 'slug')) : 'Slug tidak valid.' ?></p>
                </div>

                <div data-field class="<?= has_error($errors, 'short_description') ? 'field-invalid' : '' ?>">
                    <label class="form-label" for="service-short-description">Ringkasan singkat</label>
                    <input class="form-input" id="service-short-description" name="short_description" type="text" required minlength="10" maxlength="255" value="<?= e($values['short_description']) ?>" placeholder="Satu kalimat tentang layanan ini" data-field-input>
                    <p class="form-error"><?= has_error($errors, 'short_description') ? e(field_error($errors, 'short_description')) : 'Masukkan ringkasan minimal 10 karakter.' ?></p>
                </div>

                <div data-field class="<?= has_error($errors, 'description') ? 'field-invalid' : '' ?>">
                    <label class="form-label" for="service-description">Deskripsi lengkap</label>
                    <textarea class="form-textarea" id="service-description" name="description" required minlength="30" placeholder="Jelaskan cakupan pekerjaan dan hasil yang didapat klien." data-field-input><?= e($values['description']) ?></textarea>
                    <p class="form-error"><?= has_error($errors, 'description') ? e(field_error($errors, 'description')) : 'Masukkan deskripsi minimal 30 karakter.' ?></p>
                </div>

                <div data-field class="<?= has_error($errors, 'icon') ? 'field-invalid' : '' ?>">
                    <label class="form-label" for="service-icon">Ikon</label>
                    <select class="form-select" id="service-icon" name="icon" data-field-input>
                        <?php foreach ($iconOptions as $value => $label): ?>
                            <option value="<?= e($value) ?>" <?= $values['icon'] === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <p class="form-error"><?= has_error($errors, 'icon') ? e(field_error($errors, 'icon')) : 'Pilih ikon yang tersedia.' ?></p>
                </div>
            </div>
        </section>

        <section class="card p-5 sm:p-6">
            <h2 class="text-base font-semibold text-navy-950">Gambar layanan</h2>
            <p class="mt-1 text-sm text-navy-600">Format JPG, PNG, atau WebP. Maksimal 2 MB.</p>

            <div class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-center">
                <div class="flex h-24 w-40 items-center justify-center overflow-hidden rounded-xl border border-navy-100 bg-navy-50">
                    <img id="service-image-preview" src="<?= e(image_url($currentImage, '../')) ?>" alt="Pratinjau gambar layanan" class="h-full w-full object-cover" data-fallback>
                </div>
                <div class="flex-1" data-field>
                    <label class="form-label" for="service-image">Pilih gambar</label>
                    <input class="form-input px-3 py-2 text-xs file:mr-3 file:rounded-lg file:border-0 file:bg-navy-950 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white" id="service-image" name="image" type="file" accept="image/jpeg,image/png,image/webp" data-image-input="#service-image-preview">
                    <p class="form-help">Kosongkan bila tidak ingin mengganti gambar.</p>
                    <?php if ($imageError !== null): ?>
                        <p class="mt-1.5 text-xs font-medium text-red-600"><?= e($imageError) ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </div>

    <div class="space-y-6">
        <section class="card p-5 sm:p-6">
            <h2 class="text-base font-semibold text-navy-950">Publikasi</h2>

            <div class="mt-5 space-y-5">
                <div data-field class="<?= has_error($errors, 'status') ? 'field-invalid' : '' ?>">
                    <label class="form-label" for="service-status">Status</label>
                    <select class="form-select" id="service-status" name="status" data-field-input>
                        <option value="draft" <?= $values['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                        <option value="published" <?= $values['status'] === 'published' ? 'selected' : '' ?>>Published</option>
                    </select>
                    <p class="form-error"><?= has_error($errors, 'status') ? e(field_error($errors, 'status')) : 'Pilih status yang valid.' ?></p>
                </div>

                <div data-field class="<?= has_error($errors, 'sort_order') ? 'field-invalid' : '' ?>">
                    <label class="form-label" for="service-sort-order">Urutan tampil</label>
                    <input class="form-input" id="service-sort-order" name="sort_order" type="number" min="0" max="999" value="<?= e($values['sort_order']) ?>" data-field-input>
                    <p class="form-help">Angka lebih kecil tampil lebih dahulu.</p>
                    <p class="form-error"><?= has_error($errors, 'sort_order') ? e(field_error($errors, 'sort_order')) : 'Urutan harus antara 0 dan 999.' ?></p>
                </div>

                <label class="flex items-start gap-2.5 rounded-xl border border-navy-100 p-3 text-sm text-navy-700">
                    <input type="checkbox" name="is_featured" value="1" class="mt-0.5 h-4 w-4 rounded border-navy-300 text-accent-600 focus:ring-accent-500" <?= $values['is_featured'] === 1 ? 'checked' : '' ?>>
                    <span>
                        <span class="block font-semibold text-navy-900">Tampilkan sebagai unggulan</span>
                        <span class="block text-xs text-navy-500">Layanan unggulan tampil di beranda.</span>
                    </span>
                </label>
            </div>

            <div class="mt-6 flex flex-col gap-2">
                <button type="submit" class="btn-primary w-full">
                    <?= nexa_icon('check', 'h-4 w-4') ?>
                    Simpan layanan
                </button>
                <a href="services.php" class="btn-ghost w-full">Batal</a>
            </div>
        </section>

        <section class="card p-5 text-sm text-navy-600">
            <h2 class="text-sm font-semibold text-navy-950">Catatan</h2>
            <p class="mt-2 leading-relaxed">Hanya layanan berstatus published yang tampil di situs publik. Menghapus layanan tidak menghapus proyek portofolio terkait.</p>
        </section>
    </div>
</form>

<?php require dirname(__DIR__, 2) . '/app/views/layouts/admin-footer.php'; ?>
