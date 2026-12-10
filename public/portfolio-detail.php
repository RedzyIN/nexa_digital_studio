<?php

require dirname(__DIR__) . '/app/bootstrap.php';

$projectSlug = query_string('slug');
$project = $projectSlug === '' ? null : PortfolioRepository::findBySlug($projectSlug);
$relatedService = null;

if ($project !== null && $project['service_id'] !== null) {
    $relatedService = ServiceRepository::find((int) $project['service_id']);

    if ($relatedService !== null && $relatedService['status'] !== 'published') {
        $relatedService = null;
    }
}

if ($project === null) {
    http_response_code(404);
    $pageTitle = 'Proyek tidak ditemukan — Nexa Digital Studio';
    $pageDescription = 'Proyek portofolio yang Anda cari tidak ditemukan.';
} else {
    $pageTitle = $project['title'] . ' — Nexa Digital Studio';
    $pageDescription = $project['summary'];
}

$currentPage = 'portfolio';

require dirname(__DIR__) . '/app/views/layouts/public-header.php';

if ($project === null):
?>
<section class="py-24">
    <div class="container-page max-w-2xl text-center">
        <span class="inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-navy-50 text-navy-500">
            <?= nexa_icon('folder', 'h-8 w-8') ?>
        </span>
        <h1 class="mt-6 text-3xl font-semibold text-navy-950">Proyek tidak ditemukan</h1>
        <p class="mt-3 text-base leading-relaxed text-navy-600">Tautan mungkin salah atau proyek belum diterbitkan. Lihat daftar portofolio untuk memilih proyek lain.</p>
        <div class="mt-8 flex justify-center gap-3">
            <a href="portfolio.php" class="btn-primary">
                Kembali ke portofolio
                <?= nexa_icon('arrow-right', 'h-4 w-4') ?>
            </a>
            <a href="contact.php" class="btn-secondary">Hubungi kami</a>
        </div>
    </div>
</section>
<?php
require dirname(__DIR__) . '/app/views/layouts/public-footer.php';
return;
endif;
?>

<section class="border-b border-navy-100 bg-navy-50 py-10 sm:py-14">
    <div class="container-page">
        <nav class="flex items-center gap-2 text-xs font-medium text-navy-500" aria-label="Breadcrumb">
            <a href="portfolio.php" class="transition hover:text-navy-900">Portofolio</a>
            <?= nexa_icon('chevron-down', 'h-3 w-3 -rotate-90') ?>
            <span class="text-navy-800"><?= e($project['title']) ?></span>
        </nav>

        <div class="mt-6 flex flex-wrap items-center gap-2">
            <span class="badge-info"><?= e($project['service_title'] ?? 'Proyek') ?></span>
            <?php if (!empty($project['client_name'])): ?>
                <span class="badge-neutral"><?= e($project['client_name']) ?></span>
            <?php endif; ?>
        </div>

        <h1 class="mt-4 max-w-3xl text-3xl font-bold leading-tight text-navy-950 sm:text-4xl lg:text-5xl"><?= e($project['title']) ?></h1>
        <p class="mt-4 max-w-2xl text-base leading-relaxed text-navy-600"><?= e($project['summary']) ?></p>
    </div>
</section>

<section class="py-12 sm:py-16">
    <div class="container-page">
        <div class="overflow-hidden rounded-3xl border border-navy-100 bg-navy-100 shadow-card">
            <img
                src="<?= e(image_url($project['thumbnail_path'] ?? null)) ?>"
                alt="Tampilan proyek <?= e($project['title']) ?>"
                class="h-[300px] w-full object-cover sm:h-[460px]"
                data-fallback
            >
        </div>

        <div class="mt-10 grid gap-10 lg:grid-cols-12">
            <div class="lg:col-span-8">
                <h2 class="text-xl font-semibold text-navy-950">Tentang proyek</h2>
                <p class="mt-4 whitespace-pre-line text-base leading-relaxed text-navy-600"><?= e($project['description']) ?></p>

                <div class="mt-8 rounded-2xl border border-navy-100 bg-navy-50/60 p-6">
                    <h2 class="text-base font-semibold text-navy-950">Catatan</h2>
                    <p class="mt-2 text-sm leading-relaxed text-navy-600">
                        Proyek ini adalah konsep atau demo internal yang dibuat untuk keperluan portofolio. Nama klien pada kartu proyek menunjukkan jenis keterlibatan, bukan perusahaan klien sungguhan.
                    </p>
                </div>

                <a href="portfolio.php" class="btn-ghost mt-8 -ml-3">
                    <?= nexa_icon('arrow-right', 'h-4 w-4 rotate-180') ?>
                    Kembali ke portofolio
                </a>
            </div>

            <aside class="lg:col-span-4">
                <div class="card p-6">
                    <h2 class="text-sm font-semibold uppercase tracking-widest text-navy-500">Detail proyek</h2>
                    <dl class="mt-5 space-y-4 text-sm">
                        <div class="flex items-start justify-between gap-4 border-b border-navy-100 pb-4">
                            <dt class="text-navy-500">Layanan</dt>
                            <dd class="text-right font-semibold text-navy-900"><?= e($project['service_title'] ?? 'Tanpa layanan') ?></dd>
                        </div>
                        <div class="flex items-start justify-between gap-4 border-b border-navy-100 pb-4">
                            <dt class="text-navy-500">Jenis keterlibatan</dt>
                            <dd class="text-right font-semibold text-navy-900"><?= e($project['client_name'] ?? '-') ?></dd>
                        </div>
                        <div class="flex items-start justify-between gap-4 border-b border-navy-100 pb-4">
                            <dt class="text-navy-500">Selesai</dt>
                            <dd class="text-right font-semibold text-navy-900"><?= format_date($project['completed_at'], 'F Y') ?></dd>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-navy-500">Status</dt>
                            <dd class="text-right font-semibold text-navy-900">Terbit</dd>
                        </div>
                    </dl>

                    <?php if ($relatedService !== null): ?>
                        <a href="services.php#<?= e($relatedService['slug']) ?>" class="btn-secondary mt-6 w-full">
                            Lihat layanan terkait
                            <?= nexa_icon('arrow-right', 'h-4 w-4') ?>
                        </a>
                    <?php endif; ?>

                    <?php if (!empty($project['project_url'])): ?>
                        <a href="<?= e($project['project_url']) ?>" class="btn-ghost mt-2 w-full" target="_blank" rel="noopener noreferrer">
                            Buka situs proyek
                            <?= nexa_icon('external-link', 'h-4 w-4') ?>
                        </a>
                    <?php else: ?>
                        <p class="mt-4 rounded-xl bg-navy-50 px-4 py-3 text-xs leading-relaxed text-navy-500">
                            Tautan proyek belum tersedia karena ini adalah studi kasus konsep.
                        </p>
                    <?php endif; ?>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php
$ctaEyebrow = 'Proyek serupa';
$ctaTitle = 'Ingin membangun proyek dengan pendekatan yang sama?';
$ctaLead = 'Kami dapat membantu menyusun struktur, alur data, dan tampilan yang sesuai kebutuhan bisnis Anda.';
$ctaSecondaryLabel = 'Lihat semua portofolio';
$ctaSecondaryHref = 'portfolio.php';
require dirname(__DIR__) . '/app/views/components/cta-section.php';
?>

<?php require dirname(__DIR__) . '/app/views/layouts/public-footer.php'; ?>
