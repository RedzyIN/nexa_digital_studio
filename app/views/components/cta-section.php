<?php

$ctaEyebrow = $ctaEyebrow ?? 'Mulai proyek';
$ctaTitle = $ctaTitle ?? 'Siap membangun kehadiran digital yang lebih rapi?';
$ctaLead = $ctaLead ?? 'Ceritakan kebutuhan Anda. Kami akan membantu menyusun langkah awal yang jelas, tanpa istilah teknis yang membingungkan.';
$ctaPrimaryLabel = $ctaPrimaryLabel ?? 'Diskusikan proyek';
$ctaPrimaryHref = $ctaPrimaryHref ?? 'contact.php';
$ctaSecondaryLabel = $ctaSecondaryLabel ?? 'Lihat layanan';
$ctaSecondaryHref = $ctaSecondaryHref ?? 'services.php';
?>
<section class="py-16 sm:py-20">
    <div class="container-page">
        <div class="rounded-3xl border-l-4 border-accent-500 bg-navy-950 px-6 py-12 sm:px-12">
            <div class="flex flex-col items-start justify-between gap-8 lg:flex-row lg:items-center">
                <div class="max-w-2xl">
                    <span class="text-xs font-semibold uppercase tracking-widest text-accent-300">
                        <?= htmlspecialchars($ctaEyebrow, ENT_QUOTES, 'UTF-8') ?>
                    </span>
                    <h2 class="mt-5 text-3xl font-semibold leading-tight text-white sm:text-4xl"><?= htmlspecialchars($ctaTitle, ENT_QUOTES, 'UTF-8') ?></h2>
                    <p class="mt-4 text-base leading-relaxed text-navy-200"><?= htmlspecialchars($ctaLead, ENT_QUOTES, 'UTF-8') ?></p>
                </div>
                <div class="flex flex-col gap-3 sm:flex-row">
                    <a href="<?= $ctaPrimaryHref ?>" class="btn-accent">
                        <?= $ctaPrimaryLabel ?>
                        <?= nexa_icon('arrow-right', 'h-4 w-4') ?>
                    </a>
                    <a href="<?= $ctaSecondaryHref ?>" class="btn inline-flex border border-white/20 text-white hover:bg-white/10">
                        <?= $ctaSecondaryLabel ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
