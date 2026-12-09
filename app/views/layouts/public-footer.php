<?php

$currentYear = date('Y');
$footerNav = [
    'Home' => 'index.php',
    'About' => 'about.php',
    'Services' => 'services.php',
    'Portfolio' => 'portfolio.php',
    'FAQ' => 'faq.php',
    'Contact' => 'contact.php',
];
$footerServices = [
    'Website Development' => 'services.php#website-development',
    'Custom Web Application' => 'services.php#custom-web-application',
    'IT Consultation' => 'services.php#it-consultation',
    'Digital System Management' => 'services.php#digital-system-management',
];
?>
</main>

<footer class="bg-navy-950 text-navy-300">
    <div class="container-page py-14 lg:py-16">
        <div class="grid gap-10 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <?php $brandHref = 'index.php'; $brandVariant = 'light'; require __DIR__ . '/../components/brand.php'; ?>
                <p class="mt-5 max-w-sm text-sm leading-relaxed text-navy-300">
                    Studio digital yang membantu bisnis membangun website, aplikasi web, dan sistem digital yang rapi, aman, dan mudah dikelola.
                </p>
                <p class="mt-4 text-xs text-navy-400">
                    Website ini adalah proyek portofolio. Seluruh nama perusahaan, proyek, dan data kontak adalah contoh.
                </p>
                <div class="mt-6 flex items-center gap-2">
                    <?php foreach (['linkedin' => 'LinkedIn', 'instagram' => 'Instagram', 'github' => 'GitHub'] as $icon => $label): ?>
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-white/10 text-navy-400" title="<?= $label ?> (contoh)">
                            <?= nexa_icon($icon, 'h-4 w-4') ?>
                            <span class="sr-only"><?= $label ?> (contoh)</span>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="lg:col-span-2">
                <h2 class="text-sm font-semibold uppercase tracking-widest text-white">Halaman</h2>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <?php foreach ($footerNav as $label => $href): ?>
                        <li><a href="<?= $href ?>" class="transition hover:text-white"><?= $label ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h2 class="text-sm font-semibold uppercase tracking-widest text-white">Layanan</h2>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <?php foreach ($footerServices as $label => $href): ?>
                        <li><a href="<?= $href ?>" class="transition hover:text-white"><?= $label ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h2 class="text-sm font-semibold uppercase tracking-widest text-white">Kontak</h2>
                <ul class="mt-4 space-y-3 text-sm">
                    <li class="flex gap-3">
                        <?= nexa_icon('mail', 'mt-0.5 h-4 w-4 shrink-0 text-accent-400') ?>
                        <span>hello@nexadigital.example<span class="block text-xs text-navy-400">Data demo</span></span>
                    </li>
                    <li class="flex gap-3">
                        <?= nexa_icon('phone', 'mt-0.5 h-4 w-4 shrink-0 text-accent-400') ?>
                        <span>+62 21 5000 8899<span class="block text-xs text-navy-400">Data demo</span></span>
                    </li>
                    <li class="flex gap-3">
                        <?= nexa_icon('map-pin', 'mt-0.5 h-4 w-4 shrink-0 text-accent-400') ?>
                        <span>Jakarta Selatan, Indonesia<span class="block text-xs text-navy-400">Alamat demo</span></span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-12 flex flex-col gap-3 border-t border-white/10 pt-6 text-xs text-navy-400 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; <?= $currentYear ?> Nexa Digital Studio. Seluruh hak dilindungi.</p>
            <p>Dibangun dengan PHP Native, MySQL, dan Tailwind CSS.</p>
        </div>
    </div>
</footer>

<script src="assets/js/ui.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
