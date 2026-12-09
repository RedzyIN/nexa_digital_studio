<?php

require dirname(__DIR__) . '/app/bootstrap.php';

$services = ServiceRepository::allPublished();

$pageTitle = 'Services — Nexa Digital Studio';
$pageDescription = 'Layanan Nexa Digital Studio: website development, custom web application, IT consultation, dan digital system management.';
$currentPage = 'services';

require dirname(__DIR__) . '/app/views/layouts/public-header.php';

$eyebrow = 'Services';
$title = 'Layanan untuk membangun dan merawat sistem digital Anda.';
$lead = 'Mulai dari website company profile hingga aplikasi internal. Pilih layanan yang paling dekat dengan kebutuhan Anda, lalu diskusikan detailnya bersama kami.';
$actions = [
    ['label' => 'Konsultasi gratis', 'href' => 'contact.php', 'style' => 'btn-primary', 'icon' => 'arrow-right'],
    ['label' => 'Lihat portofolio', 'href' => 'portfolio.php', 'style' => 'btn-secondary'],
];
require dirname(__DIR__) . '/app/views/components/page-hero.php';
?>

<section class="py-16 sm:py-24">
    <div class="container-page">
        <?php
        $eyebrowText = 'Layanan kami';
        $titleText = 'Empat layanan inti.';
        $leadText = 'Setiap layanan dapat digabungkan sesuai kebutuhan proyek dan kapasitas tim Anda.';
        require dirname(__DIR__) . '/app/views/components/section-heading.php';
        ?>

        <div class="mt-12 space-y-6">
            <?php foreach ($services as $service): ?>
                <article id="<?= htmlspecialchars($service['slug'], ENT_QUOTES, 'UTF-8') ?>" class="card overflow-hidden">
                    <div class="grid gap-0 lg:grid-cols-12">
                        <div class="p-6 sm:p-8 lg:col-span-8">
                            <div class="flex items-start gap-4">
                                <span class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-navy-950 text-accent-400">
                                    <?= nexa_icon($service['icon'], 'h-6 w-6') ?>
                                </span>
                                <div>
                                    <h2 class="text-xl font-semibold text-navy-950"><?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?></h2>
                                    <p class="mt-1 text-sm text-navy-500"><?= htmlspecialchars($service['short_description'], ENT_QUOTES, 'UTF-8') ?></p>
                                </div>
                            </div>

                            <p class="mt-5 text-sm leading-relaxed text-navy-600"><?= htmlspecialchars($service['description'], ENT_QUOTES, 'UTF-8') ?></p>

                            <a href="contact.php?service=<?= urlencode($service['slug']) ?>" class="btn-secondary btn-sm mt-6">
                                Diskusikan layanan ini
                                <?= nexa_icon('arrow-right', 'h-4 w-4') ?>
                            </a>
                        </div>

                        <div class="border-t border-navy-100 bg-navy-50/60 p-6 sm:p-8 lg:col-span-4 lg:border-l lg:border-t-0">
                            <h3 class="text-xs font-semibold uppercase tracking-widest text-navy-500">Yang Anda dapatkan</h3>
                            <ul class="mt-4 space-y-3">
                                <?php foreach ([
                                    'Struktur halaman dan data yang rapi',
                                    'Keamanan dasar diterapkan sejak awal',
                                    'Konten dapat dikelola melalui panel admin',
                                ] as $benefit): ?>
                                    <li class="flex gap-2.5 text-sm leading-relaxed text-navy-700">
                                        <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-white text-accent-700 shadow-sm">
                                            <?= nexa_icon('check', 'h-3 w-3') ?>
                                        </span>
                                        <?= e($benefit) ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            <p class="mt-4 text-xs text-navy-500">Diperbarui <?= format_date($service['updated_at']) ?></p>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="border-y border-navy-100 bg-navy-50/60 py-16 sm:py-24">
    <div class="container-page">
        <?php
        $eyebrowText = 'Cara kami menambah nilai';
        $titleText = 'Bukan hanya halaman yang terlihat bagus.';
        $leadText = 'Setiap layanan disertai perhatian pada struktur, keamanan, dan kemudahan pengelolaan.';
        $sectionAlign = 'center';
        require dirname(__DIR__) . '/app/views/components/section-heading.php';
        $sectionAlign = 'left';
        ?>

        <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ([
                ['icon' => 'layers', 'title' => 'Struktur data yang jelas', 'description' => 'Tabel, relasi, dan validasi dirancang agar data tetap konsisten saat konten bertambah.'],
                ['icon' => 'shield', 'title' => 'Keamanan dasar', 'description' => 'Akun admin dilindungi password hash, input divalidasi di server, dan output di-escape.'],
                ['icon' => 'settings', 'title' => 'Mudah dikelola', 'description' => 'Konten layanan, portofolio, dan FAQ dapat diperbarui melalui panel admin tanpa menyentuh kode.'],
            ] as $benefit): ?>
                <div class="card p-6">
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-accent-50 text-accent-700">
                        <?= nexa_icon($benefit['icon'], 'h-5 w-5') ?>
                    </span>
                    <h3 class="mt-4 text-base font-semibold text-navy-950"><?= $benefit['title'] ?></h3>
                    <p class="mt-2 text-sm leading-relaxed text-navy-600"><?= $benefit['description'] ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
$ctaEyebrow = 'Konsultasi';
$ctaTitle = 'Belum yakin layanan mana yang Anda butuhkan?';
$ctaLead = 'Ceritakan kondisi bisnis Anda. Kami bantu petakan kebutuhan dan langkah paling masuk akal untuk tahap awal.';
$ctaPrimaryLabel = 'Jadwalkan konsultasi';
$ctaSecondaryLabel = 'Baca FAQ';
$ctaSecondaryHref = 'faq.php';
require dirname(__DIR__) . '/app/views/components/cta-section.php';
?>

<?php require dirname(__DIR__) . '/app/views/layouts/public-footer.php'; ?>
