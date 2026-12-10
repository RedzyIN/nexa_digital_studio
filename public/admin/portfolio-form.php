<?php

require dirname(__DIR__, 2) . '/app/bootstrap.php';
require BASE_PATH . '/app/Support/validation.php';

Auth::requireLogin();

$projectId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$project = $projectId > 0 ? PortfolioRepository::find($projectId) : null;

if ($projectId > 0 && $project === null) {
    flash_set('error', 'Proyek tidak ditemukan.');
    redirect('portfolio.php');
}

$isEdit = $project !== null;
$errors = [];
$imageError = null;

$values = [
    'title' => (string) ($project['title'] ?? ''),
    'slug' => (string) ($project['slug'] ?? ''),
    'client_name' => (string) ($project['client_name'] ?? ''),
    'service_id' => (string) ($project['service_id'] ?? ''),
    'summary' => (string) ($project['summary'] ?? ''),
    'description' => (string) ($project['description'] ?? ''),
    'project_url' => (string) ($project['project_url'] ?? ''),
    'completed_at' => (string) ($project['completed_at'] ?? ''),
    'status' => (string) ($project['status'] ?? 'draft'),
    'sort_order' => (string) ($project['sort_order'] ?? '0'),
    'is_featured' => (int) ($project['is_featured'] ?? 0),
];

if (is_post()) {
    require_csrf();

    $values = [
        'title' => post_string('title'),
        'slug' => post_string('slug') === '' ? slugify(post_string('title')) : slugify(post_string('slug')),
        'client_name' => post_string('client_name'),
        'service_id' => post_string('service_id'),
        'summary' => post_string('summary'),
        'description' => post_string('description'),
        'project_url' => post_string('project_url'),
        'completed_at' => post_string('completed_at'),
        'status' => post_string('status'),
        'sort_order' => post_string('sort_order'),
        'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
    ];

    $errors = validate_project_input($values);
    $serviceId = $values['service_id'] === '' ? null : (int) $values['service_id'];

    if ($serviceId !== null && ServiceRepository::find($serviceId) === null) {
        $errors['service_id'] = 'Layanan yang dipilih tidak ditemukan.';
    }

    $newImage = null;

    if ($errors === []) {
        try {
            $newImage = ImageUpload::store($_FILES['thumbnail'] ?? [], 'project');
        } catch (RuntimeException $exception) {
            $imageError = $exception->getMessage();
        }
    }

    if ($errors === [] && $imageError === null) {
        $data = [
            'title' => $values['title'],
            'slug' => PortfolioRepository::uniqueSlug($values['slug'], $isEdit ? (int) $project['id'] : null),
            'service_id' => $serviceId,
            'client_name' => $values['client_name'] === '' ? null : $values['client_name'],
            'summary' => $values['summary'],
            'description' => $values['description'],
            'thumbnail_path' => $newImage ?? ($project['thumbnail_path'] ?? null),
            'project_url' => $values['project_url'] === '' ? null : $values['project_url'],
            'completed_at' => $values['completed_at'] === '' ? null : $values['completed_at'],
            'status' => $values['status'],
            'is_featured' => $values['is_featured'],
            'sort_order' => (int) $values['sort_order'],
        ];

        try {
            if ($isEdit) {
                PortfolioRepository::update((int) $project['id'], $data);

                if ($newImage !== null) {
                    ImageUpload::delete($project['thumbnail_path']);
                }

                flash_set('success', 'Proyek "' . $data['title'] . '" sudah diperbarui.');
            } else {
                PortfolioRepository::create($data);
                flash_set('success', 'Proyek "' . $data['title'] . '" sudah ditambahkan.');
            }

            redirect('portfolio.php');
        } catch (PDOException $exception) {
            ImageUpload::delete($newImage);
            error_log('Penyimpanan proyek gagal: ' . $exception->getMessage());
            $imageError = 'Proyek gagal disimpan. Coba lagi.';
        }
    } elseif ($newImage !== null) {
        ImageUpload::delete($newImage);
    }
}

$serviceOptions = ServiceRepository::allPublished();
$selectedServiceId = (string) ($values['service_id'] ?? '');

if ($selectedServiceId !== '') {
    $isListed = false;

    foreach ($serviceOptions as $option) {
        if ((string) $option['id'] === $selectedServiceId) {
            $isListed = true;
            break;
        }
    }

    // Keep the current relation visible when the service is a draft, so saving
    // the form does not silently clear it.
    if (!$isListed) {
        $assignedService = ServiceRepository::find((int) $selectedServiceId);

        if ($assignedService !== null) {
            $serviceOptions[] = $assignedService;
        }
    }
}

$formTitle = $isEdit ? 'Ubah proyek' : 'Tambah proyek';
$currentImage = $isEdit ? $project['thumbnail_path'] : null;

$adminPage = 'portfolio';
$adminTitle = $formTitle;
$adminDescription = 'Lengkapi detail proyek portofolio. Relasi layanan bersifat opsional.';
$unreadMessages = MessageRepository::countNew();

require dirname(__DIR__, 2) . '/app/views/layouts/admin-header.php';
?>

<form class="grid gap-6 xl:grid-cols-3" method="post" action="portfolio-form.php<?= $isEdit ? '?id=' . (int) $project['id'] : '' ?>" enctype="multipart/form-data" novalidate data-validate-form>
    <?= Csrf::field() ?>
    <div class="space-y-6 xl:col-span-2">
        <section class="card p-5 sm:p-6">
            <h2 class="text-base font-semibold text-navy-950">Detail proyek</h2>

            <div class="mt-5 space-y-5">
                <div class="grid gap-5 sm:grid-cols-2">
                    <div data-field class="<?= has_error($errors, 'title') ? 'field-invalid' : '' ?>">
                        <label class="form-label" for="project-title">Judul proyek</label>
                        <input class="form-input" id="project-title" name="title" type="text" required minlength="3" maxlength="150" value="<?= e($values['title']) ?>" placeholder="Contoh: Dashboard Inventaris Demo" data-field-input>
                        <p class="form-error"><?= has_error($errors, 'title') ? e(field_error($errors, 'title')) : 'Masukkan judul minimal 3 karakter.' ?></p>
                    </div>

                    <div data-field class="<?= has_error($errors, 'slug') ? 'field-invalid' : '' ?>">
                        <label class="form-label" for="project-slug">Slug</label>
                        <input class="form-input" id="project-slug" name="slug" type="text" maxlength="180" value="<?= e($values['slug']) ?>" placeholder="dashboard-inventaris-demo" data-field-input>
                        <p class="form-help">Kosongkan untuk membuat slug otomatis.</p>
                        <p class="form-error"><?= has_error($errors, 'slug') ? e(field_error($errors, 'slug')) : 'Slug tidak valid.' ?></p>
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div data-field class="<?= has_error($errors, 'client_name') ? 'field-invalid' : '' ?>">
                        <label class="form-label" for="project-client">Nama klien atau label</label>
                        <input class="form-input" id="project-client" name="client_name" type="text" maxlength="150" value="<?= e($values['client_name']) ?>" placeholder="Concept Project" data-field-input>
                        <p class="form-help">Boleh kosong. Gunakan label konsep untuk proyek demo.</p>
                        <p class="form-error"><?= has_error($errors, 'client_name') ? e(field_error($errors, 'client_name')) : 'Nama klien maksimal 150 karakter.' ?></p>
                    </div>

                    <div data-field class="<?= has_error($errors, 'service_id') ? 'field-invalid' : '' ?>">
                        <label class="form-label" for="project-service">Layanan terkait</label>
                        <select class="form-select" id="project-service" name="service_id" data-field-input>
                            <option value="">Tidak ada layanan terkait</option>
                            <?php foreach ($serviceOptions as $service): ?>
                                <option value="<?= (int) $service['id'] ?>" <?= (string) $service['id'] === $values['service_id'] ? 'selected' : '' ?>><?= e($service['title']) ?><?= $service['status'] !== 'published' ? ' (draft)' : '' ?></option>
                            <?php endforeach; ?>
                        </select>
                        <p class="form-error"><?= has_error($errors, 'service_id') ? e(field_error($errors, 'service_id')) : 'Pilih layanan yang valid.' ?></p>
                    </div>
                </div>

                <div data-field class="<?= has_error($errors, 'summary') ? 'field-invalid' : '' ?>">
                    <label class="form-label" for="project-summary">Ringkasan</label>
                    <input class="form-input" id="project-summary" name="summary" type="text" required minlength="10" maxlength="255" value="<?= e($values['summary']) ?>" placeholder="Satu kalimat ringkasan proyek" data-field-input>
                    <p class="form-error"><?= has_error($errors, 'summary') ? e(field_error($errors, 'summary')) : 'Masukkan ringkasan minimal 10 karakter.' ?></p>
                </div>

                <div data-field class="<?= has_error($errors, 'description') ? 'field-invalid' : '' ?>">
                    <label class="form-label" for="project-description">Deskripsi lengkap</label>
                    <textarea class="form-textarea" id="project-description" name="description" required minlength="30" placeholder="Jelaskan latar belakang, cakupan pekerjaan, dan hasil proyek." data-field-input><?= e($values['description']) ?></textarea>
                    <p class="form-error"><?= has_error($errors, 'description') ? e(field_error($errors, 'description')) : 'Masukkan deskripsi minimal 30 karakter.' ?></p>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div data-field class="<?= has_error($errors, 'project_url') ? 'field-invalid' : '' ?>">
                        <label class="form-label" for="project-url">URL proyek</label>
                        <input class="form-input" id="project-url" name="project_url" type="url" maxlength="255" value="<?= e($values['project_url']) ?>" placeholder="https://example.com" data-field-input>
                        <p class="form-help">Opsional. Hanya URL http atau https.</p>
                        <p class="form-error"><?= has_error($errors, 'project_url') ? e(field_error($errors, 'project_url')) : 'URL proyek tidak valid.' ?></p>
                    </div>

                    <div data-field class="<?= has_error($errors, 'completed_at') ? 'field-invalid' : '' ?>">
                        <label class="form-label" for="project-completed">Tanggal selesai</label>
                        <input class="form-input" id="project-completed" name="completed_at" type="date" value="<?= e($values['completed_at']) ?>" data-field-input>
                        <p class="form-error"><?= has_error($errors, 'completed_at') ? e(field_error($errors, 'completed_at')) : 'Tanggal selesai tidak valid.' ?></p>
                    </div>
                </div>
            </div>
        </section>

        <section class="card p-5 sm:p-6">
            <h2 class="text-base font-semibold text-navy-950">Thumbnail</h2>
            <p class="mt-1 text-sm text-navy-600">Format JPG, PNG, atau WebP. Maksimal 2 MB.</p>

            <div class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-center">
                <div class="flex h-24 w-40 items-center justify-center overflow-hidden rounded-xl border border-navy-100 bg-navy-50">
                    <img id="project-image-preview" src="<?= e(image_url($currentImage, '../')) ?>" alt="Pratinjau thumbnail proyek" class="h-full w-full object-cover" data-fallback>
                </div>
                <div class="flex-1" data-field>
                    <label class="form-label" for="project-image">Pilih thumbnail</label>
                    <input class="form-input px-3 py-2 text-xs file:mr-3 file:rounded-lg file:border-0 file:bg-navy-950 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white" id="project-image" name="thumbnail" type="file" accept="image/jpeg,image/png,image/webp" data-image-input="#project-image-preview">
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
                    <label class="form-label" for="project-status">Status</label>
                    <select class="form-select" id="project-status" name="status" data-field-input>
                        <option value="draft" <?= $values['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                        <option value="published" <?= $values['status'] === 'published' ? 'selected' : '' ?>>Published</option>
                    </select>
                    <p class="form-error"><?= has_error($errors, 'status') ? e(field_error($errors, 'status')) : 'Pilih status yang valid.' ?></p>
                </div>

                <div data-field class="<?= has_error($errors, 'sort_order') ? 'field-invalid' : '' ?>">
                    <label class="form-label" for="project-sort-order">Urutan tampil</label>
                    <input class="form-input" id="project-sort-order" name="sort_order" type="number" min="0" max="999" value="<?= e($values['sort_order']) ?>" data-field-input>
                    <p class="form-help">Angka lebih kecil tampil lebih dahulu.</p>
                    <p class="form-error"><?= has_error($errors, 'sort_order') ? e(field_error($errors, 'sort_order')) : 'Urutan harus antara 0 dan 999.' ?></p>
                </div>

                <label class="flex items-start gap-2.5 rounded-xl border border-navy-100 p-3 text-sm text-navy-700">
                    <input type="checkbox" name="is_featured" value="1" class="mt-0.5 h-4 w-4 rounded border-navy-300 text-accent-600 focus:ring-accent-500" <?= $values['is_featured'] === 1 ? 'checked' : '' ?>>
                    <span>
                        <span class="block font-semibold text-navy-900">Tampilkan sebagai unggulan</span>
                        <span class="block text-xs text-navy-500">Proyek unggulan tampil di beranda.</span>
                    </span>
                </label>
            </div>

            <div class="mt-6 flex flex-col gap-2">
                <button type="submit" class="btn-primary w-full">
                    <?= nexa_icon('check', 'h-4 w-4') ?>
                    Simpan proyek
                </button>
                <a href="portfolio.php" class="btn-ghost w-full">Batal</a>
            </div>
        </section>
    </div>
</form>

<?php require dirname(__DIR__, 2) . '/app/views/layouts/admin-footer.php'; ?>
