<?php

$brandHref = $brandHref ?? 'index.php';
$brandVariant = $brandVariant ?? 'dark';
$brandText = $brandVariant === 'light' ? 'text-white' : 'text-navy-950';
$brandMuted = $brandVariant === 'light' ? 'text-navy-300' : 'text-navy-500';
?>
<a href="<?= htmlspecialchars($brandHref, ENT_QUOTES, 'UTF-8') ?>" class="inline-flex items-center gap-2.5 rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-accent-500">
    <span class="relative inline-flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-navy-900 to-navy-700 shadow-soft">
        <svg class="h-5 w-5 text-accent-400" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M6 18V6l12 12V6" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </span>
    <span class="flex flex-col leading-none">
        <span class="text-lg font-semibold tracking-tight <?= $brandText ?>">Nexa</span>
        <span class="mt-0.5 text-[10px] font-medium uppercase tracking-[0.18em] <?= $brandMuted ?>">Digital Studio</span>
    </span>
</a>
