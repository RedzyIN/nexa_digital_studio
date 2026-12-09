<?php

$statIcon = $statIcon ?? 'dashboard';
$statLabel = $statLabel ?? '';
$statValue = $statValue ?? '0';
$statHint = $statHint ?? '';
$statTone = $statTone ?? 'navy';
$toneClasses = $statTone === 'accent' ? 'bg-accent-50 text-accent-700' : 'bg-navy-100 text-navy-800';
?>
<div class="card p-5">
    <div class="flex items-start justify-between gap-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-navy-500"><?= htmlspecialchars($statLabel, ENT_QUOTES, 'UTF-8') ?></p>
            <p class="mt-2 text-2xl font-semibold text-navy-950"><?= htmlspecialchars((string) $statValue, ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl <?= $toneClasses ?>">
            <?= nexa_icon($statIcon, 'h-5 w-5') ?>
        </span>
    </div>
    <?php if ($statHint !== ''): ?>
        <p class="mt-3 text-xs text-navy-500"><?= htmlspecialchars($statHint, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
</div>
