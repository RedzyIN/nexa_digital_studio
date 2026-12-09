<?php

require dirname(__DIR__, 2) . '/app/bootstrap.php';

Auth::requireLogin();

$search = query_string('q');
$status = query_string('status');
$serviceId = (int) query_string('service');
$page = query_int('page');

if (is_post()) {
    require_csrf();

    if (post_string('action') === 'delete') {
        $project = PortfolioRepository::find((int) ($_POST['id'] ?? 0));

        if ($project === null) {
            flash_set('error', 'Proyek tidak ditemukan.');
        } else {
            PortfolioRepository::delete((int) $project['id']);
            ImageUpload::delete($project['thumbnail_path']);
            flash_set('success', 'Proyek "' . $project['title'] . '" sudah dihapus.');
        }
    }

    $backQuery = array_filter([
        'q' => $search,
        'status' => $status,
        'service' => $serviceId > 0 ? $serviceId : null,
        'page' => $page > 1 ? $page : null,
    ]);

    redirect('portfolio.php' . ($backQuery === [] ? '' : '?' . http_build_query($backQuery)));
}

$result = PortfolioRepository::paginate($search, $status, $serviceId, $page);
$projects = $result['items'];
$state = $result['state'];
$services = ServiceRepository::allPublished();

$adminPage = 'portfolio';
$adminTitle = 'Portfolio';
$adminDescription = 'Kelola proyek portofolio dan hubungannya dengan layanan.';
$unreadMessages = MessageRepository::countNew();

require dirname(__DIR__, 2) . '/app/views/layouts/admin-header.php';
?>

<section class="card overflow-hidden">
    <div class="flex flex-col gap-3 border-b border-navy-100 px-5 py-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <h2 class="text-base font-semibold text-navy-950">Daftar proyek</h2>
            <p class="text-xs text-navy-500"><?= $state['total'] ?> proyek tersimpan.</p>
        </div>
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
            <form method="get" action="portfolio.php" class="flex flex-wrap items-center gap-2">
                <label class="sr-only" for="project-search">Cari proyek</label>
                <input id="project-search" name="q" type="search" value="<?= e($search) ?>" class="form-input py-2 text-xs sm:w-44" placeholder="Cari judul...">
                <label class="sr-only" for="project-status-filter">Filter status</label>
                <select id="project-status-filter" name="status" class="form-select py-2 text-xs sm:w-44">
                    <option value="">Semua status</option>
                    <option value="published" <?= $status === 'published' ? 'selected' : '' ?>>Published</option>
                    <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Draft</option>
                </select>
                <label class="sr-only" for="project-service-filter">Filter layanan</label>
                <select id="project-service-filter" name="service" class="form-select py-2 text-xs sm:w-40">
                    <option value="">Semua layanan</option>
                    <?php foreach ($services as $service): ?>
                        <option value="<?= (int) $service['id'] ?>" <?= $serviceId === (int) $service['id'] ? 'selected' : '' ?>><?= e($service['title']) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn-secondary btn-sm">
                    <?= nexa_icon('search', 'h-4 w-4') ?>
                    Cari
                </button>
            </form>
            <a href="portfolio-form.php" class="btn-primary btn-sm">
                <?= nexa_icon('plus', 'h-4 w-4') ?>
                Tambah proyek
            </a>
        </div>
    </div>

    <?php if ($projects === []): ?>
        <div class="p-5">
            <?php
            $emptyIcon = 'folder';
            $emptyTitle = 'Belum ada proyek';
            $emptyDescription = $search !== '' || $status !== '' || $serviceId > 0
                ? 'Tidak ada proyek yang cocok dengan filter Anda.'
                : 'Tambahkan proyek pertama untuk ditampilkan di halaman portofolio.';
            $emptyActionLabel = 'Tambah proyek';
            $emptyActionHref = 'portfolio-form.php';
            require dirname(__DIR__, 2) . '/app/views/components/empty-state.php';
            ?>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="table-admin">
                <thead>
                    <tr>
                        <th scope="col">Proyek</th>
                        <th scope="col">Layanan</th>
                        <th scope="col">Status</th>
                        <th scope="col">Selesai</th>
                        <th scope="col">Urutan</th>
                        <th scope="col" class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($projects as $project): ?>
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <img src="<?= e(image_url($project['thumbnail_path'], '../')) ?>" alt="" class="h-10 w-14 rounded-lg object-cover" loading="lazy" data-fallback>
                                    <div>
                                        <p class="font-semibold text-navy-900"><?= e($project['title']) ?></p>
                                        <p class="text-xs text-navy-500"><?= e($project['client_name'] ?? 'Tanpa label klien') ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="text-sm text-navy-600"><?= e($project['service_title'] ?? 'Tanpa layanan') ?></td>
                            <td><?= nexa_status_badge((string) $project['status']) ?></td>
                            <td class="whitespace-nowrap text-xs text-navy-500"><?= format_date($project['completed_at']) ?></td>
                            <td class="text-xs text-navy-500"><?= (int) $project['sort_order'] ?></td>
                            <td>
                                <div class="flex items-center justify-end gap-1">
                                    <a href="../portfolio-detail.php?slug=<?= urlencode((string) $project['slug']) ?>" target="_blank" rel="noopener" class="icon-btn h-8 w-8" aria-label="Lihat <?= e($project['title']) ?> di situs">
                                        <?= nexa_icon('external-link', 'h-4 w-4') ?>
                                    </a>
                                    <a href="portfolio-form.php?id=<?= (int) $project['id'] ?>" class="icon-btn h-8 w-8" aria-label="Ubah <?= e($project['title']) ?>">
                                        <?= nexa_icon('edit', 'h-4 w-4') ?>
                                    </a>
                                    <button type="button" class="icon-btn h-8 w-8 text-red-500 hover:bg-red-50 hover:text-red-600" data-modal-target="delete-project-modal" data-delete-id="<?= (int) $project['id'] ?>" aria-label="Hapus <?= e($project['title']) ?>">
                                        <?= nexa_icon('trash', 'h-4 w-4') ?>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php
        $paginationTotal = $state['total_pages'];
        $paginationCurrent = $state['page'];
        $paginationHref = pagination_href('portfolio.php', ['q' => $search, 'status' => $status, 'service' => $serviceId > 0 ? $serviceId : '']);
        require dirname(__DIR__, 2) . '/app/views/components/pagination.php';
        ?>
    <?php endif; ?>
</section>

<?php
$modalId = 'delete-project-modal';
$modalTitle = 'Hapus proyek ini?';
$modalDescription = 'Proyek dan gambar thumbnail-nya akan dihapus. Tindakan ini tidak dapat dibatalkan.';
$modalConfirmLabel = 'Hapus proyek';
$modalFormAction = 'portfolio.php';
require dirname(__DIR__, 2) . '/app/views/components/modal.php';
?>

<?php require dirname(__DIR__, 2) . '/app/views/layouts/admin-footer.php'; ?>
