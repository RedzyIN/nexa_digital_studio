<?php

$eyebrow = $eyebrow ?? 'Nexa Digital Studio';
$title = $title ?? '';
$lead = $lead ?? '';
$actions = $actions ?? [];
?>
<section class="relative overflow-hidden border-b border-navy-100 bg-navy-50">
    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(60%_120%_at_85%_-10%,rgba(34,211,238,0.20),transparent)]"></div>
    <div class="pointer-events-none absolute inset-0 opacity-60 [background-image:linear-gradient(rgba(16,40,68,0.05)_1px,transparent_1px),linear-gradient(90deg,rgba(16,40,68,0.05)_1px,transparent_1px)] [background-size:48px_48px]"></div>
    <div class="container-page relative py-16 sm:py-20">
        <div class="max-w-3xl">
            <span class="section-eyebrow"><?= htmlspecialchars($eyebrow, ENT_QUOTES, 'UTF-8') ?></span>
            <h1 class="mt-5 text-4xl font-bold leading-[1.1] tracking-tight text-navy-950 sm:text-5xl"><?= $title ?></h1>
            <p class="mt-5 max-w-2xl text-base leading-relaxed text-navy-600 sm:text-lg"><?= $lead ?></p>

            <?php if ($actions !== []): ?>
                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <?php foreach ($actions as $action): ?>
                        <a href="<?= $action['href'] ?>" class="<?= $action['style'] ?? 'btn-secondary' ?>">
                            <?= htmlspecialchars($action['label'], ENT_QUOTES, 'UTF-8') ?>
                            <?= nexa_icon($action['icon'] ?? 'arrow-right', 'h-4 w-4') ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
