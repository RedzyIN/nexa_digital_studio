<?php

$serviceLink = $serviceLink ?? 'services.php#' . $service['slug'];
$serviceLinkLabel = $serviceLinkLabel ?? 'Pelajari layanan';
?>
<article id="<?= htmlspecialchars($service['slug'], ENT_QUOTES, 'UTF-8') ?>" class="card card-hover group relative flex h-full flex-col p-6 sm:p-7">
    <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-navy-950 text-accent-400">
        <?= nexa_icon($service['icon'], 'h-6 w-6') ?>
    </span>
    <h3 class="mt-5 text-lg font-semibold text-navy-950">
        <a href="<?= htmlspecialchars($serviceLink, ENT_QUOTES, 'UTF-8') ?>" class="focus:outline-none after:absolute after:inset-0 after:rounded-2xl after:content-['']">
            <?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?>
        </a>
    </h3>
    <p class="mt-2 text-sm leading-relaxed text-navy-600"><?= htmlspecialchars($service['short_description'], ENT_QUOTES, 'UTF-8') ?></p>
    <span class="mt-6 inline-flex items-center gap-1.5 text-sm font-semibold text-accent-700">
        <?= htmlspecialchars($serviceLinkLabel, ENT_QUOTES, 'UTF-8') ?>
        <?= nexa_icon('arrow-right', 'h-4 w-4 transition group-hover:translate-x-0.5') ?>
    </span>
</article>
