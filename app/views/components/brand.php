<?php

$brandHref = $brandHref ?? 'index.php';
$brandVariant = $brandVariant ?? 'dark';
$brandText = $brandVariant === 'light' ? 'text-white' : 'text-navy-950';
$brandMuted = $brandVariant === 'light' ? 'text-navy-300' : 'text-navy-500';
$brandRing = $brandVariant === 'light' ? 'ring-white/15' : 'ring-navy-100';

// One logo file for every placement. Admin pages run one folder deeper than
// public pages, so the relative prefix comes from the running script name.
$brandLogoPrefix = $brandLogoPrefix ?? (str_contains(str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? ''), '/admin/') ? '../' : '');
$brandLogoSrc = $brandLogoPrefix . 'assets/images/favicon.png';
?>
<a href="<?= htmlspecialchars($brandHref, ENT_QUOTES, 'UTF-8') ?>" class="inline-flex items-center gap-2.5 rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-accent-500">
    <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-white shadow-soft ring-1 <?= $brandRing ?>">
        <img src="<?= e($brandLogoSrc) ?>" alt="Logo Nexa Digital Studio" width="36" height="36" class="h-9 w-9 object-contain">
    </span>
    <span class="flex flex-col leading-none">
        <span class="text-lg font-semibold tracking-tight <?= $brandText ?>">Nexa</span>
        <span class="mt-0.5 text-[10px] font-medium uppercase tracking-[0.18em] <?= $brandMuted ?>">Digital Studio</span>
    </span>
</a>
