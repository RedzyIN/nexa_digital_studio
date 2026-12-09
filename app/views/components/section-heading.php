<?php

$eyebrowText = $eyebrowText ?? null;
$titleText = $titleText ?? '';
$leadText = $leadText ?? null;
$alignClass = ($sectionAlign ?? 'left') === 'center' ? 'mx-auto text-center' : '';
$leadAlignClass = ($sectionAlign ?? 'left') === 'center' ? 'mx-auto' : '';
?>
<div class="max-w-3xl <?= $alignClass ?>">
    <?php if ($eyebrowText !== null): ?>
        <span class="section-eyebrow"><?= htmlspecialchars($eyebrowText, ENT_QUOTES, 'UTF-8') ?></span>
    <?php endif; ?>
    <h2 class="section-title <?= $eyebrowText !== null ? 'mt-5' : '' ?>"><?= htmlspecialchars($titleText, ENT_QUOTES, 'UTF-8') ?></h2>
    <?php if ($leadText !== null): ?>
        <p class="section-lead <?= $leadAlignClass ?>"><?= htmlspecialchars($leadText, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
</div>
