<?php

$projectHref = 'portfolio-detail.php?slug=' . urlencode($project['slug']);
?>
<article class="card card-hover group flex h-full flex-col overflow-hidden">
    <a href="<?= htmlspecialchars($projectHref, ENT_QUOTES, 'UTF-8') ?>" class="relative block overflow-hidden bg-navy-100" tabindex="-1" aria-hidden="true">
        <img
            src="<?= e(image_url($project['thumbnail_path'] ?? null)) ?>"
            alt=""
            class="h-52 w-full object-cover transition duration-500 group-hover:scale-[1.03]"
            loading="lazy"
            data-fallback
        >
        <span class="absolute left-4 top-4 badge-info bg-white/95 backdrop-blur"><?= e($project['service_title'] ?? 'Proyek') ?></span>
    </a>

    <div class="flex flex-1 flex-col p-6">
        <p class="text-xs font-semibold uppercase tracking-wider text-navy-500"><?= htmlspecialchars($project['client_name'], ENT_QUOTES, 'UTF-8') ?></p>
        <h3 class="mt-2 text-lg font-semibold text-navy-950">
            <a href="<?= htmlspecialchars($projectHref, ENT_QUOTES, 'UTF-8') ?>" class="relative focus:outline-none">
                <?= htmlspecialchars($project['title'], ENT_QUOTES, 'UTF-8') ?>
            </a>
        </h3>
        <p class="mt-2 flex-1 text-sm leading-relaxed text-navy-600"><?= htmlspecialchars($project['summary'], ENT_QUOTES, 'UTF-8') ?></p>

        <div class="mt-5 flex items-center justify-between border-t border-navy-100 pt-4">
            <span class="text-xs text-navy-500"><?= format_date($project['completed_at'], 'M Y') ?></span>
            <span class="inline-flex items-center gap-1.5 text-sm font-semibold text-accent-700">
                Lihat studi kasus
                <?= nexa_icon('arrow-up-right', 'h-4 w-4 transition group-hover:translate-x-0.5 group-hover:-translate-y-0.5') ?>
            </span>
        </div>
    </div>
</article>
