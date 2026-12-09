<?php

require dirname(__DIR__) . '/app/bootstrap.php';

$faqs = FaqRepository::published();

$pageTitle = 'FAQ — Nexa Digital Studio';
$pageDescription = 'Pertanyaan umum tentang layanan, proses kerja, dan pengelolaan website Nexa Digital Studio.';
$currentPage = 'faq';

require dirname(__DIR__) . '/app/views/layouts/public-header.php';

$eyebrow = 'FAQ';
$title = 'Pertanyaan yang sering diajukan.';
$lead = 'Berikut jawaban singkat untuk pertanyaan umum tentang layanan, proses kerja, dan pengelolaan website. Jika belum terjawab, hubungi kami langsung.';
$actions = [
    ['label' => 'Kirim pertanyaan', 'href' => 'contact.php', 'style' => 'btn-primary', 'icon' => 'arrow-right'],
];
require dirname(__DIR__) . '/app/views/components/page-hero.php';
?>

<section class="py-16 sm:py-24">
    <div class="container-page grid gap-10 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <h2 class="sr-only">Daftar pertanyaan</h2>

            <?php if ($faqs === []): ?>
                <div class="rounded-2xl border border-dashed border-navy-200 bg-navy-50/60 p-10 text-center">
                    <p class="text-base font-semibold text-navy-900">Belum ada FAQ yang diterbitkan.</p>
                    <p class="mt-1 text-sm text-navy-600">Silakan hubungi kami untuk pertanyaan langsung.</p>
                </div>
            <?php else: ?>
                <div class="space-y-3">
                    <?php foreach ($faqs as $index => $faq): ?>
                        <?php
                        $faqOpen = $index === 0;
                        require dirname(__DIR__) . '/app/views/components/faq-item.php';
                        ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="mt-8 flex flex-col gap-4 rounded-2xl border border-navy-100 bg-navy-50/60 p-6 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm leading-relaxed text-navy-600">Masih ada pertanyaan lain? Kami akan menjawab melalui email.</p>
                <a href="contact.php" class="btn-secondary btn-sm shrink-0">
                    Hubungi kami
                    <?= nexa_icon('arrow-right', 'h-4 w-4') ?>
                </a>
            </div>
        </div>

        <aside class="lg:col-span-4">
            <div class="card p-6">
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-navy-950 text-accent-400">
                    <?= nexa_icon('message', 'h-5 w-5') ?>
                </span>
                <h2 class="mt-4 text-lg font-semibold text-navy-950">Butuh jawaban lebih spesifik?</h2>
                <p class="mt-2 text-sm leading-relaxed text-navy-600">Ceritakan kebutuhan Anda. Kami akan memberikan arahan awal tanpa biaya.</p>

                <ul class="mt-6 space-y-3 text-sm text-navy-700">
                    <li class="flex items-center gap-3">
                        <?= nexa_icon('mail', 'h-4 w-4 shrink-0 text-accent-600') ?>
                        hello@nexadigital.example
                    </li>
                    <li class="flex items-center gap-3">
                        <?= nexa_icon('phone', 'h-4 w-4 shrink-0 text-accent-600') ?>
                        +62 21 5000 8899
                    </li>
                    <li class="flex items-center gap-3">
                        <?= nexa_icon('clock', 'h-4 w-4 shrink-0 text-accent-600') ?>
                        Senin - Jumat, 09.00 - 18.00
                    </li>
                </ul>

                <a href="contact.php" class="btn-primary mt-6 w-full">
                    Kirim pesan
                    <?= nexa_icon('arrow-right', 'h-4 w-4') ?>
                </a>
                <p class="mt-3 text-center text-xs text-navy-400">Data kontak adalah contoh untuk portofolio.</p>
            </div>
        </aside>
    </div>
</section>

<?php
$ctaEyebrow = 'Siap mulai';
$ctaTitle = 'Punya pertanyaan yang belum terjawab?';
$ctaLead = 'Tim kami siap membantu memahami kebutuhan Anda dan memberi rekomendasi langkah awal.';
$ctaPrimaryLabel = 'Hubungi kami';
$ctaSecondaryLabel = 'Lihat layanan';
require dirname(__DIR__) . '/app/views/components/cta-section.php';
?>

<?php require dirname(__DIR__) . '/app/views/layouts/public-footer.php'; ?>
