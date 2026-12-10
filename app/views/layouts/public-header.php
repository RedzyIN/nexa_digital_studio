<?php

require_once __DIR__ . '/../components/icon.php';

$pageTitle = $pageTitle ?? 'Nexa Digital Studio';
$pageDescription = $pageDescription ?? 'Nexa Digital Studio membangun website, aplikasi web, dan sistem digital untuk bisnis yang ingin tumbuh.';
$currentPage = $currentPage ?? 'home';

$navItems = [
    'home' => ['label' => 'Beranda', 'href' => 'index.php'],
    'about' => ['label' => 'Tentang', 'href' => 'about.php'],
    'services' => ['label' => 'Layanan', 'href' => 'services.php'],
    'portfolio' => ['label' => 'Portofolio', 'href' => 'portfolio.php'],
    'faq' => ['label' => 'FAQ', 'href' => 'faq.php'],
    'contact' => ['label' => 'Kontak', 'href' => 'contact.php'],
];
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" href="assets/images/favicon.png" type="image/png">
    <link rel="stylesheet" href="assets/css/app.css">
</head>
<body class="flex min-h-screen flex-col bg-white">
<a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-navy-950 focus:px-4 focus:py-2 focus:text-sm focus:text-white">Lewati ke konten utama</a>

<header class="sticky top-0 z-40 border-b border-navy-100 bg-white/90 backdrop-blur">
    <div class="container-page">
        <div class="flex h-20 items-center justify-between gap-4">
            <?php require __DIR__ . '/../components/brand.php'; ?>

            <nav class="hidden items-center gap-1 lg:flex" aria-label="Navigasi utama">
                <?php foreach ($navItems as $key => $item): ?>
                    <a href="<?= $item['href'] ?>" class="nav-link <?= $currentPage === $key ? 'nav-link-active' : '' ?>" <?= $currentPage === $key ? 'aria-current="page"' : '' ?>><?= $item['label'] ?></a>
                <?php endforeach; ?>
            </nav>

            <div class="flex items-center gap-2">
                <a href="contact.php" class="btn-accent btn-sm hidden sm:inline-flex">
                    Mulai proyek
                    <?= nexa_icon('arrow-right', 'h-4 w-4') ?>
                </a>
                <button type="button" class="icon-btn lg:hidden" data-nav-toggle aria-controls="mobile-nav" aria-expanded="false" aria-label="Buka menu navigasi">
                    <?= nexa_icon('menu', 'h-6 w-6') ?>
                </button>
            </div>
        </div>

        <div id="mobile-nav" class="hidden border-t border-navy-100 py-4 lg:hidden" data-nav-panel>
            <nav class="flex flex-col gap-1" aria-label="Navigasi seluler">
                <?php foreach ($navItems as $key => $item): ?>
                    <a href="<?= $item['href'] ?>" class="rounded-lg px-3 py-2.5 text-sm font-medium <?= $currentPage === $key ? 'bg-navy-50 text-navy-950' : 'text-navy-600 hover:bg-navy-50 hover:text-navy-950' ?>"><?= $item['label'] ?></a>
                <?php endforeach; ?>
                <a href="contact.php" class="btn-accent mt-3 w-full sm:hidden">
                    Mulai proyek
                    <?= nexa_icon('arrow-right', 'h-4 w-4') ?>
                </a>
            </nav>
        </div>
    </div>
</header>

<main id="main-content" class="flex-1">
