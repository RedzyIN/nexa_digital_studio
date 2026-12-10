<?php

require_once __DIR__ . '/../components/icon.php';
require_once __DIR__ . '/../components/status-badge.php';

$adminPage = $adminPage ?? 'dashboard';
$adminTitle = $adminTitle ?? 'Dashboard';
$adminDescription = $adminDescription ?? '';
$adminUser = Auth::user();
$adminUserName = $adminUser['full_name'] ?? 'Admin';
$adminUserEmail = $adminUser['email'] ?? '';
$adminNameParts = preg_split('/\s+/', trim($adminUserName)) ?: [];
$adminInitials = mb_strtoupper(mb_substr($adminNameParts[0] ?? 'N', 0, 1) . mb_substr($adminNameParts[count($adminNameParts) - 1] ?? '', 0, 1));
$unreadMessages = $unreadMessages ?? MessageRepository::countNew();

$adminNav = [
    'dashboard' => ['label' => 'Dashboard', 'href' => 'index.php', 'icon' => 'dashboard'],
    'services' => ['label' => 'Services', 'href' => 'services.php', 'icon' => 'briefcase'],
    'portfolio' => ['label' => 'Portfolio', 'href' => 'portfolio.php', 'icon' => 'folder'],
    'faq' => ['label' => 'FAQ', 'href' => 'faq.php', 'icon' => 'help-circle'],
    'messages' => ['label' => 'Messages', 'href' => 'messages.php', 'icon' => 'inbox'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($adminTitle, ENT_QUOTES, 'UTF-8') ?> — Nexa Admin</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" href="../assets/images/favicon.png" type="image/png">
    <link rel="stylesheet" href="../assets/css/app.css">
</head>
<body class="min-h-screen bg-navy-50/70">

<div class="min-h-screen lg:pl-64">
    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col bg-navy-950 transition-transform duration-300 lg:translate-x-0">
        <div class="flex h-20 items-center border-b border-white/10 px-5">
            <?php $brandHref = 'index.php'; $brandVariant = 'light'; require __DIR__ . '/../components/brand.php'; ?>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-5" aria-label="Navigasi admin">
            <p class="px-3 pb-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-navy-400">Utama</p>
            <?php foreach ($adminNav as $key => $item): ?>
                <a href="<?= $item['href'] ?>" class="sidebar-link <?= $adminPage === $key ? 'sidebar-link-active' : '' ?>" <?= $adminPage === $key ? 'aria-current="page"' : '' ?>>
                    <?= nexa_icon($item['icon'], 'h-5 w-5') ?>
                    <span class="flex-1"><?= $item['label'] ?></span>
                    <?php if ($key === 'messages' && $unreadMessages > 0): ?>
                        <span class="rounded-full bg-accent-500 px-2 py-0.5 text-[10px] font-bold text-navy-950"><?= $unreadMessages ?></span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>

            <p class="px-3 pb-2 pt-6 text-[10px] font-semibold uppercase tracking-[0.18em] text-navy-400">Situs</p>
            <a href="../index.php" class="sidebar-link" target="_blank" rel="noopener">
                <?= nexa_icon('external-link', 'h-5 w-5') ?>
                <span class="flex-1">Lihat situs</span>
            </a>
        </nav>

        <div class="border-t border-white/10 p-3">
            <div class="flex items-center gap-3 rounded-xl px-3 py-2">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-accent-500 text-xs font-bold text-navy-950"><?= e($adminInitials) ?></span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold text-white"><?= htmlspecialchars($adminUserName, ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="truncate text-xs text-navy-400">Administrator</p>
                </div>
                <form method="post" action="logout.php">
                    <?= Csrf::field() ?>
                    <button type="submit" class="text-navy-400 transition hover:text-white" aria-label="Logout">
                        <?= nexa_icon('logout', 'h-4 w-4') ?>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="fixed inset-0 z-40 hidden bg-navy-950/50 lg:hidden" data-sidebar-backdrop></div>

    <div class="flex min-h-screen flex-col">
        <header class="sticky top-0 z-30 border-b border-navy-100 bg-white/95 backdrop-blur">
            <div class="flex h-16 items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <button type="button" class="icon-btn lg:hidden" data-sidebar-toggle aria-controls="admin-sidebar" aria-expanded="false" aria-label="Buka menu admin">
                        <?= nexa_icon('menu', 'h-5 w-5') ?>
                    </button>
                    <div>
                        <h1 class="text-base font-semibold text-navy-950"><?= htmlspecialchars($adminTitle, ENT_QUOTES, 'UTF-8') ?></h1>
                        <p class="hidden text-xs text-navy-500 sm:block">Nexa Digital Studio</p>
                    </div>
                </div>

                <div class="flex items-center gap-1.5">
                    <a href="../index.php" target="_blank" rel="noopener" class="hidden items-center gap-2 rounded-lg border border-navy-200 px-3 py-2 text-xs font-semibold text-navy-700 transition hover:bg-navy-50 sm:inline-flex">
                        <?= nexa_icon('external-link', 'h-3.5 w-3.5') ?>
                        Lihat situs
                    </a>

                    <a href="messages.php" class="icon-btn relative" aria-label="Pesan belum dibaca">
                        <?= nexa_icon('bell', 'h-5 w-5') ?>
                        <?php if ($unreadMessages > 0): ?>
                            <span class="absolute right-2 top-2 h-2 w-2 rounded-full bg-accent-500 ring-2 ring-white"></span>
                        <?php endif; ?>
                    </a>

                    <div class="relative" data-dropdown>
                        <button type="button" class="flex items-center gap-2 rounded-lg px-2 py-1.5 transition hover:bg-navy-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent-500" data-dropdown-toggle aria-expanded="false" aria-haspopup="true">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-navy-950 text-xs font-bold text-accent-400"><?= e($adminInitials) ?></span>
                            <span class="hidden text-left sm:block">
                                <span class="block text-xs font-semibold text-navy-900"><?= htmlspecialchars($adminUserName, ENT_QUOTES, 'UTF-8') ?></span>
                                <span class="block text-[11px] text-navy-500">Administrator</span>
                            </span>
                            <?= nexa_icon('chevron-down', 'hidden h-4 w-4 text-navy-400 sm:block') ?>
                        </button>

                        <div class="absolute right-0 mt-2 hidden w-56 overflow-hidden rounded-xl border border-navy-100 bg-white py-1 shadow-soft" data-dropdown-panel>
                            <div class="border-b border-navy-100 px-4 py-3">
                                <p class="text-sm font-semibold text-navy-900"><?= htmlspecialchars($adminUserName, ENT_QUOTES, 'UTF-8') ?></p>
                                <p class="truncate text-xs text-navy-500"><?= htmlspecialchars($adminUserEmail, ENT_QUOTES, 'UTF-8') ?></p>
                            </div>
                            <a href="messages.php" class="flex items-center gap-2 px-4 py-2.5 text-sm text-navy-700 transition hover:bg-navy-50">
                                <?= nexa_icon('inbox', 'h-4 w-4') ?>
                                Pesan masuk
                            </a>
                            <form method="post" action="logout.php">
                                <?= Csrf::field() ?>
                                <button type="submit" class="flex w-full items-center gap-2 px-4 py-2.5 text-sm text-red-600 transition hover:bg-red-50">
                                    <?= nexa_icon('logout', 'h-4 w-4') ?>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
            <?php if ($adminDescription !== ''): ?>
                <p class="mb-6 text-sm leading-relaxed text-navy-600"><?= htmlspecialchars($adminDescription, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <?php $flashSuccess = flash_get('success'); ?>
            <?php $flashError = flash_get('error'); ?>
            <?php if ($flashSuccess !== null): ?>
                <div class="mb-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm leading-relaxed text-emerald-800" role="status">
                    <?= nexa_icon('check-circle', 'mt-0.5 h-4 w-4 shrink-0') ?>
                    <p><?= e($flashSuccess) ?></p>
                </div>
            <?php endif; ?>
            <?php if ($flashError !== null): ?>
                <div class="mb-6 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm leading-relaxed text-red-700" role="alert">
                    <?= nexa_icon('alert-triangle', 'mt-0.5 h-4 w-4 shrink-0') ?>
                    <p><?= e($flashError) ?></p>
                </div>
            <?php endif; ?>
