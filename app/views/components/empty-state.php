<?php

$emptyIcon = $emptyIcon ?? 'inbox';
$emptyTitle = $emptyTitle ?? 'Belum ada data';
$emptyDescription = $emptyDescription ?? 'Data akan muncul di sini setelah ditambahkan.';
$emptyActionLabel = $emptyActionLabel ?? null;
$emptyActionHref = $emptyActionHref ?? '#';
?>
<div class="rounded-2xl border border-dashed border-navy-200 bg-navy-50/50 px-6 py-14 text-center">
    <span class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-navy-400 shadow-sm">
        <?= nexa_icon($emptyIcon, 'h-6 w-6') ?>
    </span>
    <p class="mt-4 text-base font-semibold text-navy-900"><?= htmlspecialchars($emptyTitle, ENT_QUOTES, 'UTF-8') ?></p>
    <p class="mx-auto mt-1 max-w-sm text-sm leading-relaxed text-navy-600"><?= htmlspecialchars($emptyDescription, ENT_QUOTES, 'UTF-8') ?></p>
    <?php if ($emptyActionLabel !== null): ?>
        <a href="<?= $emptyActionHref ?>" class="btn-secondary btn-sm mt-5">
            <?= htmlspecialchars($emptyActionLabel, ENT_QUOTES, 'UTF-8') ?>
        </a>
    <?php endif; ?>
</div>
