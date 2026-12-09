<?php

$modalId = $modalId ?? 'confirm-modal';
$modalTitle = $modalTitle ?? 'Hapus data ini?';
$modalDescription = $modalDescription ?? 'Tindakan ini tidak dapat dibatalkan. Data akan dihapus dari daftar.';
$modalConfirmLabel = $modalConfirmLabel ?? 'Hapus';
$modalItemName = $modalItemName ?? null;
$modalFormAction = $modalFormAction ?? null;
?>
<div id="<?= $modalId ?>" class="fixed inset-0 z-50 hidden items-center justify-center p-4" data-modal role="dialog" aria-modal="true" aria-labelledby="<?= $modalId ?>-title" aria-hidden="true">
    <div class="absolute inset-0 bg-navy-950/60 backdrop-blur-sm" data-modal-close></div>

    <div class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-soft">
        <div class="flex items-start gap-4">
            <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-red-50 text-red-600">
                <?= nexa_icon('alert-triangle', 'h-5 w-5') ?>
            </span>
            <div>
                <h2 id="<?= $modalId ?>-title" class="text-lg font-semibold text-navy-950"><?= htmlspecialchars($modalTitle, ENT_QUOTES, 'UTF-8') ?></h2>
                <p class="mt-2 text-sm leading-relaxed text-navy-600"><?= htmlspecialchars($modalDescription, ENT_QUOTES, 'UTF-8') ?></p>
                <?php if ($modalItemName !== null): ?>
                    <p class="mt-3 rounded-lg bg-navy-50 px-3 py-2 text-sm font-semibold text-navy-900"><?= htmlspecialchars($modalItemName, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($modalFormAction !== null): ?>
            <form method="post" action="<?= e($modalFormAction) ?>" class="mt-6 flex justify-end gap-2">
                <?= Csrf::field() ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="" data-modal-id-input>
                <button type="button" class="btn-secondary btn-sm" data-modal-close>Batal</button>
                <button type="submit" class="btn-danger btn-sm"><?= htmlspecialchars($modalConfirmLabel, ENT_QUOTES, 'UTF-8') ?></button>
            </form>
        <?php else: ?>
            <div class="mt-6 flex justify-end gap-2">
                <button type="button" class="btn-secondary btn-sm" data-modal-close>Batal</button>
                <button type="button" class="btn-danger btn-sm" data-modal-close><?= htmlspecialchars($modalConfirmLabel, ENT_QUOTES, 'UTF-8') ?></button>
            </div>
        <?php endif; ?>
    </div>
</div>
