<?php

require dirname(__DIR__, 2) . '/app/bootstrap.php';

Auth::requireLogin();

$search = query_string('q');
$status = query_string('status');
$page = query_int('page');

if (is_post()) {
    require_csrf();

    if (post_string('action') === 'delete') {
        $faq = FaqRepository::find((int) ($_POST['id'] ?? 0));

        if ($faq === null) {
            flash_set('error', 'FAQ tidak ditemukan.');
        } else {
            FaqRepository::delete((int) $faq['id']);
            flash_set('success', 'FAQ sudah dihapus.');
        }
    }

    $backQuery = array_filter(['q' => $search, 'status' => $status, 'page' => $page > 1 ? $page : null]);

    redirect('faq.php' . ($backQuery === [] ? '' : '?' . http_build_query($backQuery)));
}

$result = FaqRepository::paginate($search, $status, $page);
$faqs = $result['items'];
$state = $result['state'];

$adminPage = 'faq';
$adminTitle = 'FAQ';
$adminDescription = 'Kelola pertanyaan dan jawaban yang tampil di halaman FAQ dan beranda.';
$unreadMessages = MessageRepository::countNew();

require dirname(__DIR__, 2) . '/app/views/layouts/admin-header.php';
?>

<section class="card overflow-hidden">
    <div class="flex flex-col gap-3 border-b border-navy-100 px-5 py-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <h2 class="text-base font-semibold text-navy-950">Daftar FAQ</h2>
            <p class="text-xs text-navy-500"><?= $state['total'] ?> pertanyaan tersimpan.</p>
        </div>
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
            <form method="get" action="faq.php" class="flex flex-wrap items-center gap-2">
                <label class="sr-only" for="faq-search">Cari FAQ</label>
                <input id="faq-search" name="q" type="search" value="<?= e($search) ?>" class="form-input py-2 text-xs sm:w-48" placeholder="Cari pertanyaan...">
                <label class="sr-only" for="faq-status-filter">Filter status</label>
                <select id="faq-status-filter" name="status" class="form-select py-2 text-xs sm:w-44">
                    <option value="">Semua status</option>
                    <option value="published" <?= $status === 'published' ? 'selected' : '' ?>>Published</option>
                    <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Draft</option>
                </select>
                <button type="submit" class="btn-secondary btn-sm">
                    <?= nexa_icon('search', 'h-4 w-4') ?>
                    Cari
                </button>
            </form>
            <a href="faq-form.php" class="btn-primary btn-sm">
                <?= nexa_icon('plus', 'h-4 w-4') ?>
                Tambah FAQ
            </a>
        </div>
    </div>

    <?php if ($faqs === []): ?>
        <div class="p-5">
            <?php
            $emptyIcon = 'help-circle';
            $emptyTitle = 'Belum ada FAQ';
            $emptyDescription = $search !== '' || $status !== ''
                ? 'Tidak ada FAQ yang cocok dengan filter Anda.'
                : 'Tambahkan pertanyaan pertama yang sering diajukan calon klien.';
            $emptyActionLabel = 'Tambah FAQ';
            $emptyActionHref = 'faq-form.php';
            require dirname(__DIR__, 2) . '/app/views/components/empty-state.php';
            ?>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="table-admin">
                <thead>
                    <tr>
                        <th scope="col">Pertanyaan</th>
                        <th scope="col">Status</th>
                        <th scope="col">Urutan</th>
                        <th scope="col">Diperbarui</th>
                        <th scope="col" class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($faqs as $faq): ?>
                        <tr>
                            <td class="max-w-md">
                                <p class="font-semibold text-navy-900"><?= e($faq['question']) ?></p>
                                <p class="mt-1 line-clamp-1 text-xs text-navy-500"><?= e($faq['answer']) ?></p>
                            </td>
                            <td><?= nexa_status_badge((string) $faq['status']) ?></td>
                            <td class="text-xs text-navy-500"><?= (int) $faq['sort_order'] ?></td>
                            <td class="whitespace-nowrap text-xs text-navy-500"><?= format_date($faq['updated_at']) ?></td>
                            <td>
                                <div class="flex items-center justify-end gap-1">
                                    <a href="../faq.php" target="_blank" rel="noopener" class="icon-btn h-8 w-8" aria-label="Lihat FAQ di situs">
                                        <?= nexa_icon('external-link', 'h-4 w-4') ?>
                                    </a>
                                    <a href="faq-form.php?id=<?= (int) $faq['id'] ?>" class="icon-btn h-8 w-8" aria-label="Ubah FAQ">
                                        <?= nexa_icon('edit', 'h-4 w-4') ?>
                                    </a>
                                    <button type="button" class="icon-btn h-8 w-8 text-red-500 hover:bg-red-50 hover:text-red-600" data-modal-target="delete-faq-modal" data-delete-id="<?= (int) $faq['id'] ?>" aria-label="Hapus FAQ">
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
        $paginationHref = pagination_href('faq.php', ['q' => $search, 'status' => $status]);
        require dirname(__DIR__, 2) . '/app/views/components/pagination.php';
        ?>
    <?php endif; ?>
</section>

<?php
$modalId = 'delete-faq-modal';
$modalTitle = 'Hapus FAQ ini?';
$modalDescription = 'Pertanyaan dan jawaban akan dihapus dari database dan tidak lagi tampil di situs.';
$modalConfirmLabel = 'Hapus FAQ';
$modalFormAction = 'faq.php';
require dirname(__DIR__, 2) . '/app/views/components/modal.php';
?>

<?php require dirname(__DIR__, 2) . '/app/views/layouts/admin-footer.php'; ?>
