<?php

$paginationCurrent = $paginationCurrent ?? 1;
$paginationTotal = $paginationTotal ?? 1;
$paginationHref = $paginationHref ?? '?page=';
$paginationLabel = $paginationLabel ?? 'Halaman';
?>
<nav class="flex flex-col items-center justify-between gap-4 border-t border-navy-100 px-5 py-4 sm:flex-row" aria-label="Navigasi halaman">
    <p class="text-xs text-navy-500"><?= htmlspecialchars($paginationLabel, ENT_QUOTES, 'UTF-8') ?> <?= $paginationCurrent ?> dari <?= $paginationTotal ?></p>
    <div class="flex items-center gap-1">
        <a href="<?= e($paginationHref . max(1, $paginationCurrent - 1)) ?>" class="inline-flex h-9 items-center gap-1.5 rounded-lg border border-navy-200 px-3 text-xs font-semibold text-navy-700 transition hover:bg-navy-50 <?= $paginationCurrent <= 1 ? 'pointer-events-none opacity-50' : '' ?>" aria-label="Halaman sebelumnya">
            <?= nexa_icon('arrow-right', 'h-3.5 w-3.5 rotate-180') ?>
            Sebelumnya
        </a>

        <?php for ($page = 1; $page <= $paginationTotal; $page++): ?>
            <a href="<?= e($paginationHref . $page) ?>" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-xs font-semibold transition <?= $page === $paginationCurrent ? 'bg-navy-950 text-white' : 'border border-navy-200 text-navy-700 hover:bg-navy-50' ?>" <?= $page === $paginationCurrent ? 'aria-current="page"' : '' ?>>
                <?= $page ?>
            </a>
        <?php endfor; ?>

        <a href="<?= e($paginationHref . min($paginationTotal, $paginationCurrent + 1)) ?>" class="inline-flex h-9 items-center gap-1.5 rounded-lg border border-navy-200 px-3 text-xs font-semibold text-navy-700 transition hover:bg-navy-50 <?= $paginationCurrent >= $paginationTotal ? 'pointer-events-none opacity-50' : '' ?>" aria-label="Halaman berikutnya">
            Berikutnya
            <?= nexa_icon('arrow-right', 'h-3.5 w-3.5') ?>
        </a>
    </div>
</nav>
