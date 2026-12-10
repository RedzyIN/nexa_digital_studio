<?php

require dirname(__DIR__, 2) . '/app/bootstrap.php';

Auth::requireLogin();

$messageId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if (is_post()) {
    require_csrf();

    $message = MessageRepository::find($messageId);

    if ($message === null) {
        flash_set('error', 'Pesan tidak ditemukan.');
        redirect('messages.php');
    }

    $action = post_string('action');

    if ($action === 'delete') {
        MessageRepository::delete((int) $message['id']);
        flash_set('success', 'Pesan dari "' . $message['name'] . '" sudah dihapus.');
        redirect('messages.php');
    }

    $status = post_string('status');

    if (!in_array($status, ['new', 'read', 'replied'], true)) {
        flash_set('error', 'Status pesan tidak valid.');
        redirect('message-detail.php?id=' . (int) $message['id']);
    }

    MessageRepository::updateStatus((int) $message['id'], $status);
    flash_set('success', 'Status pesan sudah diperbarui menjadi ' . $status . '.');
    redirect('message-detail.php?id=' . (int) $message['id']);
}

$message = MessageRepository::find($messageId);
$unreadMessages = MessageRepository::countNew();

$adminPage = 'messages';
$adminTitle = 'Detail pesan';
$adminDescription = 'Baca isi pesan dan perbarui status tindak lanjut.';

require dirname(__DIR__, 2) . '/app/views/layouts/admin-header.php';

if ($message === null):
?>
    <div class="card p-5">
        <?php
        $emptyIcon = 'inbox';
        $emptyTitle = 'Pesan tidak ditemukan';
        $emptyDescription = 'Pesan mungkin sudah dihapus atau tautan tidak valid.';
        $emptyActionLabel = 'Kembali ke inbox';
        $emptyActionHref = 'messages.php';
        require dirname(__DIR__, 2) . '/app/views/components/empty-state.php';
        ?>
    </div>
<?php
    require dirname(__DIR__, 2) . '/app/views/layouts/admin-footer.php';
    return;
endif;
?>

<div class="grid gap-6 xl:grid-cols-3">
    <section class="card xl:col-span-2">
        <div class="flex flex-col gap-3 border-b border-navy-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <a href="messages.php" class="inline-flex items-center gap-1.5 text-xs font-semibold text-navy-500 transition hover:text-navy-900">
                    <?= nexa_icon('arrow-right', 'h-3.5 w-3.5 rotate-180') ?>
                    Kembali ke inbox
                </a>
                <h2 class="mt-2 text-xl font-semibold text-navy-950"><?= e($message['subject']) ?></h2>
            </div>
            <span class="self-start sm:self-auto"><?= nexa_status_badge((string) $message['status']) ?></span>
        </div>

        <div class="p-5">
            <div class="flex flex-wrap items-center gap-x-6 gap-y-2 rounded-xl bg-navy-50 px-4 py-3 text-sm">
                <p><span class="text-navy-500">Dari:</span> <span class="font-semibold text-navy-900"><?= e($message['name']) ?></span></p>
                <p><span class="text-navy-500">Email:</span> <span class="font-medium text-navy-800"><?= e($message['email']) ?></span></p>
                <?php if (!empty($message['phone'])): ?>
                    <p><span class="text-navy-500">Telepon:</span> <span class="font-medium text-navy-800"><?= e($message['phone']) ?></span></p>
                <?php endif; ?>
                <p><span class="text-navy-500">Dikirim:</span> <span class="font-medium text-navy-800"><?= format_date($message['created_at'], 'd M Y, H:i') ?></span></p>
            </div>

            <div class="mt-6 whitespace-pre-line text-sm leading-relaxed text-navy-700"><?= e($message['message']) ?></div>

            <div class="mt-8 rounded-xl border border-navy-100 bg-navy-50/60 p-4 text-xs leading-relaxed text-navy-500">
                Balasan dikirim melalui aplikasi email Anda. Buka aplikasi email, lalu ubah status pesan menjadi Replied setelah membalas.
            </div>
        </div>
    </section>

    <div class="space-y-6">
        <form class="card p-5" method="post" action="message-detail.php?id=<?= (int) $message['id'] ?>" novalidate data-validate-form>
            <?= Csrf::field() ?>
            <input type="hidden" name="action" value="update-status">
            <input type="hidden" name="id" value="<?= (int) $message['id'] ?>">
            <h2 class="text-base font-semibold text-navy-950">Status pesan</h2>

            <div class="mt-4" data-field>
                <label class="form-label" for="message-status">Tindak lanjut</label>
                <select class="form-select" id="message-status" name="status" data-field-input>
                    <option value="new" <?= $message['status'] === 'new' ? 'selected' : '' ?>>New — belum dibaca</option>
                    <option value="read" <?= $message['status'] === 'read' ? 'selected' : '' ?>>Read — sudah dibaca</option>
                    <option value="replied" <?= $message['status'] === 'replied' ? 'selected' : '' ?>>Replied — sudah dibalas</option>
                </select>
            </div>

            <button type="submit" class="btn-primary mt-5 w-full">
                <?= nexa_icon('check', 'h-4 w-4') ?>
                Simpan status
            </button>
        </form>

        <div class="card p-5">
            <h2 class="text-base font-semibold text-navy-950">Tindakan</h2>
            <button type="button" class="btn-danger mt-4 w-full" data-modal-target="delete-message-detail-modal" data-delete-id="<?= (int) $message['id'] ?>">
                <?= nexa_icon('trash', 'h-4 w-4') ?>
                Hapus pesan
            </button>
            <a href="mailto:<?= e($message['email']) ?>" class="btn-secondary mt-2 w-full">
                <?= nexa_icon('mail', 'h-4 w-4') ?>
                Buka aplikasi email
            </a>
        </div>
    </div>
</div>

<?php
$modalId = 'delete-message-detail-modal';
$modalTitle = 'Hapus pesan ini?';
$modalDescription = 'Pesan akan dihapus dari inbox dan tidak dapat dikembalikan.';
$modalConfirmLabel = 'Hapus pesan';
$modalFormAction = 'message-detail.php?id=' . (int) $message['id'];
require dirname(__DIR__, 2) . '/app/views/components/modal.php';
?>

<?php require dirname(__DIR__, 2) . '/app/views/layouts/admin-footer.php'; ?>
