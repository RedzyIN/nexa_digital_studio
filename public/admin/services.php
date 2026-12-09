<?php

require dirname(__DIR__, 2) . '/app/bootstrap.php';

Auth::requireLogin();

$search = query_string('q');
$status = query_string('status');
$page = query_int('page');

if (is_post()) {
    require_csrf();

    if (post_string('action') === 'delete') {
        $service = ServiceRepository::find((int) ($_POST['id'] ?? 0));

        if ($service === null) {
            flash_set('error', 'Layanan tidak ditemukan.');
        } else {
            ServiceRepository::delete((int) $service['id']);
            ImageUpload::delete($service['image_path']);
            flash_set('success', 'Layanan "' . $service['title'] . '" sudah dihapus.');
        }
    }

    $backQuery = array_filter(['q' => $search, 'status' => $status, 'page' => $page > 1 ? $page : null]);

    redirect('services.php' . ($backQuery === [] ? '' : '?' . http_build_query($backQuery)));
}

$result = ServiceRepository::paginate($search, $status, $page);
$services = $result['items'];
$state = $result['state'];

$adminPage = 'services';
$adminTitle = 'Services';
$adminDescription = 'Kelola daftar layanan yang tampil di halaman publik.';
$unreadMessages = MessageRepository::countNew();

require dirname(__DIR__, 2) . '/app/views/layouts/admin-header.php';
?>

<section class="card overflow-hidden">
    <div class="flex flex-col gap-3 border-b border-navy-100 px-5 py-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <h2 class="text-base font-semibold text-navy-950">Daftar layanan</h2>
            <p class="text-xs text-navy-500"><?= $state['total'] ?> layanan tersimpan.</p>
        </div>
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
            <form method="get" action="services.php" class="flex flex-wrap items-center gap-2">
                <label class="sr-only" for="service-search">Cari layanan</label>
                <input id="service-search" name="q" type="search" value="<?= e($search) ?>" class="form-input py-2 text-xs sm:w-48" placeholder="Cari layanan...">
                <label class="sr-only" for="service-status-filter">Filter status</label>
                <select id="service-status-filter" name="status" class="form-select py-2 text-xs sm:w-44">
                    <option value="">Semua status</option>
                    <option value="published" <?= $status === 'published' ? 'selected' : '' ?>>Published</option>
                    <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Draft</option>
                </select>
                <button type="submit" class="btn-secondary btn-sm">
                    <?= nexa_icon('search', 'h-4 w-4') ?>
                    Cari
                </button>
            </form>
            <a href="service-form.php" class="btn-primary btn-sm">
                <?= nexa_icon('plus', 'h-4 w-4') ?>
                Tambah layanan
            </a>
        </div>
    </div>

    <?php if ($services === []): ?>
        <div class="p-5">
            <?php
            $emptyIcon = 'briefcase';
            $emptyTitle = 'Belum ada layanan';
            $emptyDescription = $search !== '' || $status !== ''
                ? 'Tidak ada layanan yang cocok dengan pencarian Anda.'
                : 'Tambahkan layanan pertama agar tampil di halaman publik.';
            $emptyActionLabel = 'Tambah layanan';
            $emptyActionHref = 'service-form.php';
            require dirname(__DIR__, 2) . '/app/views/components/empty-state.php';
            ?>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="table-admin">
                <thead>
                    <tr>
                        <th scope="col">Layanan</th>
                        <th scope="col">Status</th>
                        <th scope="col">Unggulan</th>
                        <th scope="col">Urutan</th>
                        <th scope="col">Diperbarui</th>
                        <th scope="col" class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($services as $service): ?>
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-navy-950 text-accent-400">
                                        <?= nexa_icon((string) $service['icon'], 'h-5 w-5') ?>
                                    </span>
                                    <div>
                                        <p class="font-semibold text-navy-900"><?= e($service['title']) ?></p>
                                        <p class="text-xs text-navy-500">/<?= e($service['slug']) ?></p>
                                    </div>
                                </div>
                            </td>
                            <td><?= nexa_status_badge((string) $service['status']) ?></td>
                            <td>
                                <?php if ((int) $service['is_featured'] === 1): ?>
                                    <span class="badge-info"><?= nexa_icon('sparkles', 'h-3.5 w-3.5') ?>Featured</span>
                                <?php else: ?>
                                    <span class="text-xs text-navy-400">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-xs text-navy-500"><?= (int) $service['sort_order'] ?></td>
                            <td class="whitespace-nowrap text-xs text-navy-500"><?= format_date($service['updated_at']) ?></td>
                            <td>
                                <div class="flex items-center justify-end gap-1">
                                    <a href="../services.php#<?= e($service['slug']) ?>" target="_blank" rel="noopener" class="icon-btn h-8 w-8" aria-label="Lihat <?= e($service['title']) ?> di situs">
                                        <?= nexa_icon('external-link', 'h-4 w-4') ?>
                                    </a>
                                    <a href="service-form.php?id=<?= (int) $service['id'] ?>" class="icon-btn h-8 w-8" aria-label="Ubah <?= e($service['title']) ?>">
                                        <?= nexa_icon('edit', 'h-4 w-4') ?>
                                    </a>
                                    <button type="button" class="icon-btn h-8 w-8 text-red-500 hover:bg-red-50 hover:text-red-600" data-modal-target="delete-service-modal" data-delete-id="<?= (int) $service['id'] ?>" aria-label="Hapus <?= e($service['title']) ?>">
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
        $paginationHref = pagination_href('services.php', ['q' => $search, 'status' => $status]);
        require dirname(__DIR__, 2) . '/app/views/components/pagination.php';
        ?>
    <?php endif; ?>
</section>

<?php
$modalId = 'delete-service-modal';
$modalTitle = 'Hapus layanan ini?';
$modalDescription = 'Layanan akan dihapus dari database. Proyek portofolio terkait tetap ada, tetapi relasi layanannya menjadi kosong.';
$modalConfirmLabel = 'Hapus layanan';
$modalFormAction = 'services.php';
require dirname(__DIR__, 2) . '/app/views/components/modal.php';
?>

<?php require dirname(__DIR__, 2) . '/app/views/layouts/admin-footer.php'; ?>
