<?php

require dirname(__DIR__) . '/app/bootstrap.php';

$page = query_int('page');
$result = PortfolioRepository::paginatePublished($page);
$projects = $result['items'];
$paginationState = $result['state'];

$pageTitle = 'Portofolio — Nexa Digital Studio';
$pageDescription = 'Kumpulan proyek konsep dan studi kasus demo Nexa Digital Studio untuk website, aplikasi web, dan dashboard data.';
$currentPage = 'portfolio';

require dirname(__DIR__) . '/app/views/layouts/public-header.php';

$eyebrow = 'Portofolio';
$title = 'Proyek konsep dan studi kasus demo.';
$lead = 'Contoh pekerjaan yang menunjukkan pendekatan kami pada struktur halaman, alur data, dan tampilan antarmuka. Seluruh proyek di bawah adalah konsep atau demo internal, bukan pekerjaan klien nyata.';
$actions = [
    ['label' => 'Diskusikan proyek Anda', 'href' => 'contact.php', 'style' => 'btn-primary', 'icon' => 'arrow-right'],
    ['label' => 'Lihat layanan', 'href' => 'services.php', 'style' => 'btn-secondary'],
];
require dirname(__DIR__) . '/app/views/components/page-hero.php';
?>

<section class="py-16 sm:py-24">
    <div class="container-page">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <?php
            $eyebrowText = 'Portofolio pilihan';
            $titleText = 'Studi kasus pilihan.';
            $leadText = 'Setiap kartu menampilkan kategori, ringkasan singkat, dan tautan ke detail proyek.';
            require dirname(__DIR__) . '/app/views/components/section-heading.php';
            ?>
            <span class="badge-neutral shrink-0"><?= (int) $paginationState['total'] ?> proyek terbit</span>
        </div>

        <?php if ($projects === []): ?>
            <div class="mt-10 rounded-2xl border border-dashed border-navy-200 bg-navy-50/60 p-12 text-center">
                <p class="text-base font-semibold text-navy-900">Belum ada proyek yang diterbitkan.</p>
                <p class="mt-1 text-sm text-navy-600">Silakan kembali lagi nanti atau hubungi kami untuk melihat contoh pekerjaan.</p>
            </div>
        <?php else: ?>
            <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                <?php foreach ($projects as $project): ?>
                    <?php require dirname(__DIR__) . '/app/views/components/project-card.php'; ?>
                <?php endforeach; ?>
            </div>

            <?php if ((int) $paginationState['total_pages'] > 1): ?>
                <?php
                $paginationTotal = $paginationState['total_pages'];
                $paginationCurrent = $paginationState['page'];
                $paginationHref = 'portfolio.php?page=';
                require dirname(__DIR__) . '/app/views/components/pagination.php';
                ?>
            <?php endif; ?>
        <?php endif; ?>

        <div class="mt-12 flex flex-col gap-4 rounded-2xl border border-navy-100 bg-navy-50/60 p-6 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-start gap-3">
                <span class="mt-0.5 inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white text-navy-600 shadow-sm">
                    <?= nexa_icon('help-circle', 'h-5 w-5') ?>
                </span>
                <p class="text-sm leading-relaxed text-navy-600">
                    Ingin melihat proses pengerjaan secara langsung? Kami dapat menyiapkan sesi demo singkat untuk proyek yang relevan.
                </p>
            </div>
            <a href="contact.php" class="btn-secondary btn-sm shrink-0">
                Minta demo
                <?= nexa_icon('arrow-right', 'h-4 w-4') ?>
            </a>
        </div>
    </div>
</section>

<?php
$ctaEyebrow = 'Proyek berikutnya';
$ctaTitle = 'Proyek Anda bisa menjadi studi kasus berikutnya.';
$ctaLead = 'Mulai dari percakapan singkat tentang tujuan dan kendala Anda. Kami bantu susun cakupan kerja yang jelas.';
$ctaSecondaryLabel = 'Lihat layanan';
require dirname(__DIR__) . '/app/views/components/cta-section.php';
?>

<?php require dirname(__DIR__) . '/app/views/layouts/public-footer.php'; ?>
