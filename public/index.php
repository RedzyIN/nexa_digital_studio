<?php

require dirname(__DIR__) . '/app/bootstrap.php';

$services = ServiceRepository::featuredPublished(4);
$featuredProjects = PortfolioRepository::featuredPublished(2);
$publishedFaqs = FaqRepository::published(4);
$serviceCount = count(ServiceRepository::allPublished());

$pageTitle = 'Nexa Digital Studio — Website, Aplikasi, dan Solusi Digital';
$pageDescription = 'Nexa Digital Studio membantu bisnis membangun website, aplikasi web, dan sistem digital yang rapi, cepat, dan mudah dikelola.';
$currentPage = 'home';

$whyPoints = [
    ['icon' => 'layers', 'title' => 'Struktur yang rapi', 'description' => 'Halaman, komponen, dan data disusun agar mudah dipahami dan dikembangkan oleh tim Anda.'],
    ['icon' => 'shield', 'title' => 'Fondasi yang aman', 'description' => 'Autentikasi admin, validasi input, dan pengelolaan data dirancang sejak awal proyek.'],
    ['icon' => 'users', 'title' => 'Komunikasi jelas', 'description' => 'Anda mendapat penjelasan tanpa istilah rumit dan progres pekerjaan yang dapat dipantau.'],
    ['icon' => 'zap', 'title' => 'Fokus pada hasil', 'description' => 'Setiap halaman dan fitur dibuat untuk membantu pengunjung memahami layanan Anda.'],
];

$processSteps = [
    ['step' => '01', 'title' => 'Consultation', 'description' => 'Kami mendengar tujuan bisnis, kendala, dan target waktu Anda.'],
    ['step' => '02', 'title' => 'Planning', 'description' => 'Cakupan kerja, struktur halaman, dan alur data disusun bersama.'],
    ['step' => '03', 'title' => 'Development', 'description' => 'Desain dan kode dibangun bertahap dengan pemeriksaan di setiap tahap.'],
    ['step' => '04', 'title' => 'Delivery', 'description' => 'Website diuji, dokumentasi disiapkan, lalu diserahkan ke tim Anda.'],
];

require dirname(__DIR__) . '/app/views/layouts/public-header.php';
?>

<section class="relative overflow-hidden bg-navy-50">
    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(55%_120%_at_80%_0%,rgba(34,211,238,0.22),transparent)]"></div>
    <div class="pointer-events-none absolute inset-0 opacity-50 [background-image:linear-gradient(rgba(16,40,68,0.06)_1px,transparent_1px),linear-gradient(90deg,rgba(16,40,68,0.06)_1px,transparent_1px)] [background-size:56px_56px]"></div>

    <div class="container-page relative py-16 lg:py-24">
        <div class="grid items-center gap-12 lg:grid-cols-2">
            <div>
                <span class="section-eyebrow">Technology and Digital Solutions</span>
                <h1 class="mt-6 text-4xl font-bold leading-[1.08] tracking-tight text-navy-950 sm:text-5xl xl:text-6xl">
                    Solusi digital yang membuat bisnis Anda
                    <span class="bg-gradient-to-r from-accent-600 to-accent-400 bg-clip-text text-transparent">terlihat dan bekerja lebih baik.</span>
                </h1>
                <p class="mt-6 max-w-xl text-base leading-relaxed text-navy-600 sm:text-lg">
                    Nexa Digital Studio membangun website, aplikasi web, dan sistem digital untuk bisnis yang ingin tumbuh dengan fondasi teknologi yang rapi dan mudah dikelola.
                </p>
                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="services.php" class="btn-primary">
                        Lihat layanan
                        <?= nexa_icon('arrow-right', 'h-4 w-4') ?>
                    </a>
                    <a href="contact.php" class="btn-secondary">
                        Hubungi kami
                    </a>
                </div>
                <dl class="mt-10 grid max-w-lg grid-cols-3 gap-4 border-t border-navy-200 pt-6">
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-navy-500">Fokus</dt>
                        <dd class="mt-1 text-sm font-semibold text-navy-950">Website &amp; aplikasi</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-navy-500">Pendekatan</dt>
                        <dd class="mt-1 text-sm font-semibold text-navy-950">Terukur</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-navy-500">Kolaborasi</dt>
                        <dd class="mt-1 text-sm font-semibold text-navy-950">Bersama tim Anda</dd>
                    </div>
                </dl>
            </div>

            <div class="relative">
                <div class="overflow-hidden rounded-3xl border border-white/60 bg-white p-2 shadow-soft">
                    <img
                        src="assets/images/hero-workspace.jpg"
                        alt="Ruang kerja pengembangan perangkat lunak dengan dua monitor yang menampilkan dashboard"
                        class="h-[320px] w-full rounded-2xl object-cover sm:h-[420px]"
                        data-fallback
                    >
                </div>
                <div class="absolute -bottom-6 left-4 hidden w-64 rounded-2xl border border-navy-100 bg-white p-5 shadow-soft sm:block">
                    <p class="text-xs font-semibold uppercase tracking-wider text-navy-500">Alur kerja</p>
                    <ul class="mt-3 space-y-2 text-sm text-navy-700">
                        <?php foreach (['Discovery', 'Planning', 'Development', 'Delivery'] as $step): ?>
                            <li class="flex items-center gap-2">
                                <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-accent-50 text-accent-700">
                                    <?= nexa_icon('check', 'h-3 w-3') ?>
                                </span>
                                <?= $step ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="border-b border-navy-100 bg-white py-8">
    <div class="container-page">
        <ul class="grid gap-4 text-sm text-navy-600 sm:grid-cols-3">
            <li class="flex items-center gap-3">
                <?= nexa_icon('shield', 'h-5 w-5 shrink-0 text-accent-600') ?>
                Fondasi keamanan diterapkan sejak awal.
            </li>
            <li class="flex items-center gap-3">
                <?= nexa_icon('layers', 'h-5 w-5 shrink-0 text-accent-600') ?>
                Komponen desain yang konsisten di setiap halaman.
            </li>
            <li class="flex items-center gap-3">
                <?= nexa_icon('settings', 'h-5 w-5 shrink-0 text-accent-600') ?>
                Konten dapat dikelola melalui panel admin.
            </li>
        </ul>
    </div>
</section>

<section class="py-16 sm:py-24">
    <div class="container-page grid items-center gap-12 lg:grid-cols-2">
        <div class="relative order-2 lg:order-1">
            <div class="overflow-hidden rounded-3xl border border-navy-100 bg-navy-100">
                <img src="assets/images/about-team.jpg" alt="Tim Nexa Digital Studio berdiskusi di ruang kerja" class="h-[320px] w-full object-cover sm:h-[400px]" loading="lazy" data-fallback>
            </div>
            <div class="absolute -right-3 -top-5 hidden rounded-2xl bg-navy-950 px-5 py-4 text-white shadow-soft sm:block">
                <p class="text-2xl font-semibold"><?= $serviceCount ?></p>
                <p class="text-xs text-navy-300">layanan aktif</p>
            </div>
        </div>
        <div class="order-1 lg:order-2">
            <span class="section-eyebrow">Tentang kami</span>
            <h2 class="section-title mt-5">Studio kecil dengan fokus pada kualitas dan kejelasan.</h2>
            <p class="mt-5 text-base leading-relaxed text-navy-600">
                Nexa Digital Studio adalah studio teknologi yang menangani website, aplikasi web, dan sistem digital untuk bisnis skala kecil hingga menengah. Kami percaya bahwa produk digital yang baik lahir dari pemahaman kebutuhan, struktur yang rapi, dan komunikasi yang terbuka.
            </p>
            <ul class="mt-7 space-y-4">
                <?php foreach ([
                    'Kami mulai dari pertanyaan sederhana: masalah apa yang ingin diselesaikan?',
                    'Setiap halaman dirancang untuk pengunjung, bukan hanya untuk terlihat modern.',
                    'Kode dan struktur data disusun agar mudah dirawat oleh developer berikutnya.',
                ] as $point): ?>
                    <li class="flex gap-3 text-sm leading-relaxed text-navy-700">
                        <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-accent-50 text-accent-700">
                            <?= nexa_icon('check', 'h-3.5 w-3.5') ?>
                        </span>
                        <?= $point ?>
                    </li>
                <?php endforeach; ?>
            </ul>
            <a href="about.php" class="btn-secondary mt-8">
                Kenali Nexa lebih jauh
                <?= nexa_icon('arrow-right', 'h-4 w-4') ?>
            </a>
        </div>
    </div>
</section>

<section class="border-y border-navy-100 bg-navy-50/60 py-16 sm:py-24">
    <div class="container-page">
        <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
            <?php
            $eyebrowText = 'Layanan';
            $titleText = 'Layanan utama yang kami kerjakan.';
            $leadText = 'Empat layanan inti untuk membangun, mengembangkan, dan menjaga sistem digital bisnis Anda.';
            require dirname(__DIR__) . '/app/views/components/section-heading.php';
            ?>
            <a href="services.php" class="btn-secondary shrink-0">
                Semua layanan
                <?= nexa_icon('arrow-right', 'h-4 w-4') ?>
            </a>
        </div>

        <?php if ($services === []): ?>
            <p class="mt-10 text-sm text-navy-600">Belum ada layanan unggulan yang diterbitkan.</p>
        <?php else: ?>
            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <?php foreach ($services as $service): ?>
                    <?php require dirname(__DIR__) . '/app/views/components/service-card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="py-16 sm:py-24">
    <div class="container-page">
        <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
            <?php
            $eyebrowText = 'Portofolio';
            $titleText = 'Contoh proyek dan studi kasus konsep.';
            $leadText = 'Kumpulan proyek konsep dan demo internal yang menunjukkan pendekatan kami dalam membangun produk digital.';
            require dirname(__DIR__) . '/app/views/components/section-heading.php';
            ?>
            <a href="portfolio.php" class="btn-secondary shrink-0">
                Semua portofolio
                <?= nexa_icon('arrow-right', 'h-4 w-4') ?>
            </a>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-2">
            <?php if ($featuredProjects === []): ?>
                <p class="text-sm text-navy-600">Belum ada proyek unggulan yang diterbitkan.</p>
            <?php else: ?>
                <?php foreach ($featuredProjects as $project): ?>
                    <?php require dirname(__DIR__) . '/app/views/components/project-card.php'; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="bg-navy-950 py-16 text-white sm:py-24">
    <div class="container-page">
        <div class="grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3 py-1 text-xs font-semibold uppercase tracking-widest text-accent-300">Why choose us</span>
                <h2 class="mt-5 text-3xl font-semibold leading-tight text-white sm:text-4xl">Alasan bisnis memilih bekerja dengan Nexa.</h2>
                <p class="mt-4 text-base leading-relaxed text-navy-300">
                    Kami tidak menjanjikan hasil yang tidak realistis. Kami menawarkan proses kerja yang jelas, komunikasi yang terbuka, dan fondasi teknis yang dapat diandalkan.
                </p>
                <a href="contact.php" class="btn-accent mt-8">
                    Mulai diskusi
                    <?= nexa_icon('arrow-right', 'h-4 w-4') ?>
                </a>
            </div>

            <div class="grid gap-5 sm:grid-cols-2 lg:col-span-7">
                <?php foreach ($whyPoints as $point): ?>
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
                        <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-accent-500/15 text-accent-300">
                            <?= nexa_icon($point['icon'], 'h-5 w-5') ?>
                        </span>
                        <h3 class="mt-4 text-base font-semibold text-white"><?= $point['title'] ?></h3>
                        <p class="mt-2 text-sm leading-relaxed text-navy-300"><?= $point['description'] ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="py-16 sm:py-24">
    <div class="container-page">
        <?php
        $eyebrowText = 'Proses kerja';
        $titleText = 'Empat langkah yang jelas dari ide ke peluncuran.';
        $leadText = 'Setiap tahap memiliki hasil yang dapat diperiksa, sehingga Anda tahu posisi proyek kapan saja.';
        $sectionAlign = 'center';
        require dirname(__DIR__) . '/app/views/components/section-heading.php';
        $sectionAlign = 'left';
        ?>

        <ol class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
            <?php foreach ($processSteps as $index => $step): ?>
                <li class="relative rounded-2xl border border-navy-100 bg-white p-6 shadow-card">
                    <span class="text-xs font-semibold tracking-widest text-accent-600"><?= $step['step'] ?></span>
                    <h3 class="mt-3 text-lg font-semibold text-navy-950"><?= $step['title'] ?></h3>
                    <p class="mt-2 text-sm leading-relaxed text-navy-600"><?= $step['description'] ?></p>
                    <?php if ($index < count($processSteps) - 1): ?>
                        <span class="absolute -right-3 top-1/2 hidden h-6 w-6 -translate-y-1/2 items-center justify-center rounded-full border border-navy-100 bg-white text-navy-400 lg:inline-flex">
                            <?= nexa_icon('arrow-right', 'h-3 w-3') ?>
                        </span>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<section class="border-t border-navy-100 bg-navy-50/60 py-16 sm:py-24">
    <div class="container-page grid gap-10 lg:grid-cols-12">
        <div class="lg:col-span-5">
            <span class="section-eyebrow">FAQ</span>
            <h2 class="section-title mt-5">Pertanyaan yang sering diajukan.</h2>
            <p class="section-lead">Belum menemukan jawaban yang Anda cari? Kirim pertanyaan melalui halaman kontak.</p>
            <a href="faq.php" class="btn-secondary mt-7">
                Lihat semua FAQ
                <?= nexa_icon('arrow-right', 'h-4 w-4') ?>
            </a>
        </div>
        <div class="space-y-3 lg:col-span-7">
            <?php if ($publishedFaqs === []): ?>
                <p class="text-sm text-navy-600">Belum ada FAQ yang diterbitkan.</p>
            <?php else: ?>
                <?php foreach ($publishedFaqs as $index => $faq): ?>
                    <?php
                    $faqOpen = $index === 0;
                    require dirname(__DIR__) . '/app/views/components/faq-item.php';
                    ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require dirname(__DIR__) . '/app/views/components/cta-section.php'; ?>

<?php require dirname(__DIR__) . '/app/views/layouts/public-footer.php'; ?>
