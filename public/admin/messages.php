<?php

require dirname(__DIR__, 2) . '/app/bootstrap.php';

Auth::requireLogin();

$search = query_string('q');
$status = in_array(query_string('status'), ['new', 'read', 'replied'], true) ? query_string('status') : '';
$page = query_int('page');

if (is_post()) {
    require_csrf();

    if (post_string('action') === 'delete') {
        $message = MessageRepository::find((int) ($_POST['id'] ?? 0));

        if ($message === null) {
            flash_set('error', 'Pesan tidak ditemukan.');
        } else {
            MessageRepository::delete((int) $message['id']);
            flash_set('success', 'Pesan dari "' . $message['name'] . '" sudah dihapus.');
        }
    }

    $backQuery = array_filter(['q' => $search, 'status' => $status, 'page' => $page > 1 ? $page : null]);

    redirect('messages.php' . ($backQuery === [] ? '' : '?' . http_build_query($backQuery)));
}

$result = MessageRepository::paginate($search, $status, $page);
$messages = $result['items'];
$state = $result['state'];
$unreadMessages = MessageRepository::countNew();

$statusFilters = [
    '' => 'Semua',
    'new' => 'New',
    'read' => 'Read',
    'replied' => 'Replied',
];

$adminPage = 'messages';
$adminTitle = 'Messages';
$adminDescription = 'Pesan dari formulir kontak. Buka detail untuk membaca isi lengkap dan mengubah status.';

require dirname(__DIR__, 2) . '/app/views/layouts/admin-header.php';
?>

<section class="card overflow-hidden">
    <div class="flex flex-col gap-4 border-b border-navy-100 px-5 py-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <h2 class="text-base font-semibold text-navy-950">Inbox</h2>
            <p class="text-xs text-navy-500"><?= (int) $state['total'] ?> pesan, <?= $unreadMessages ?> belum dibaca.</p>
        </div>

        <form method="get" action="messages.php" class="flex flex-wrap items-center gap-2">
            <label class="sr-only" for="message-search">Cari pesan</label>
            <input id="message-search" name="q" type="search" value="<?= e($search) ?>" class="form-input py-2 text-xs sm:w-56" placeholder="Cari nama, email, atau subjek...">
            <?php if ($status !== ''): ?>
                <input type="hidden" name="status" value="<?= e($status) ?>">
            <?php endif; ?>
            <button type="submit" class="btn-secondary btn-sm">
                <?= nexa_icon('search', 'h-4 w-4') ?>
                Cari
            </button>
        </form>
    </div>

    <div class="flex flex-wrap items-center gap-2 border-b border-navy-100 px-5 py-3">
        <?php foreach ($statusFilters as $key => $label): ?>
            <?php
            $filterQuery = array_filter(['q' => $search, 'status' => $key]);
            $filterHref = 'messages.php' . ($filterQuery === [] ? '' : '?' . http_build_query($filterQuery));
            ?>
            <a href="<?= e($filterHref) ?>" class="rounded-full px-3 py-1.5 text-xs font-semibold transition <?= $status === $key ? 'bg-navy-950 text-white' : 'border border-navy-200 text-navy-600 hover:bg-navy-50' ?>" <?= $status === $key ? 'aria-current="true"' : '' ?>>
                <?= $label ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if ($messages === []): ?>
        <div class="p-5">
            <?php
            $emptyIcon = 'inbox';
            $emptyTitle = 'Inbox masih kosong';
            $emptyDescription = $search !== '' || $status !== ''
                ? 'Tidak ada pesan yang cocok dengan pencarian atau filter Anda.'
                : 'Pesan dari formulir kontak akan muncul di sini.';
            require dirname(__DIR__, 2) . '/app/views/components/empty-state.php';
            ?>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="table-admin">
                <thead>
                    <tr>
                        <th scope="col">Pengirim</th>
                        <th scope="col">Subjek</th>
                        <th scope="col">Tanggal</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $message): ?>
                        <tr class="<?= $message['status'] === 'new' ? 'bg-accent-50/30' : '' ?>">
                            <td>
                                <div class="max-w-[220px]" title="<?= e($message['name']) ?> &lt;<?= e($message['email']) ?>&gt;">
                                    <p class="truncate font-semibold text-navy-900"><?= e($message['name']) ?></p>
                                    <p class="truncate text-xs text-navy-500"><?= e($message['email']) ?></p>
                                </div>
                            </td>
                            <td class="max-w-[260px]">
                                <a href="message-detail.php?id=<?= (int) $message['id'] ?>" title="<?= e($message['subject']) ?>" class="block truncate font-medium text-navy-800 transition hover:text-accent-700">
                                    <?= e($message['subject']) ?>
                                </a>
                            </td>
                            <td class="whitespace-nowrap text-xs text-navy-500"><?= format_date($message['created_at'], 'd M Y, H:i') ?></td>
                            <td><?= nexa_status_badge((string) $message['status']) ?></td>
                            <td>
                                <div class="flex items-center justify-end gap-1">
                                    <a href="message-detail.php?id=<?= (int) $message['id'] ?>" class="icon-btn h-8 w-8" aria-label="Baca pesan dari <?= e($message['name']) ?>">
                                        <?= nexa_icon('eye', 'h-4 w-4') ?>
                                    </a>
                                    <button type="button" class="icon-btn h-8 w-8 text-red-500 hover:bg-red-50 hover:text-red-600" data-modal-target="delete-message-modal" data-delete-id="<?= (int) $message['id'] ?>" aria-label="Hapus pesan dari <?= e($message['name']) ?>">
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
        $paginationHref = pagination_href('messages.php', ['q' => $search, 'status' => $status]);
        require dirname(__DIR__, 2) . '/app/views/components/pagination.php';
        ?>
    <?php endif; ?>
</section>

<?php
$modalId = 'delete-message-modal';
$modalTitle = 'Hapus pesan ini?';
$modalDescription = 'Pesan akan dihapus dari inbox dan tidak dapat dikembalikan.';
$modalConfirmLabel = 'Hapus pesan';
$modalFormAction = 'messages.php';
require dirname(__DIR__, 2) . '/app/views/components/modal.php';
?>

<?php require dirname(__DIR__, 2) . '/app/views/layouts/admin-footer.php'; ?>
