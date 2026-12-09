<?php

$faqOpen = $faqOpen ?? false;
$faqPanelId = 'faq-panel-' . $faq['id'];
$faqButtonId = 'faq-button-' . $faq['id'];
?>
<div class="overflow-hidden rounded-2xl border border-navy-100 bg-white" data-accordion-item>
    <h3>
        <button
            type="button"
            id="<?= $faqButtonId ?>"
            class="flex w-full items-center justify-between gap-4 px-5 py-5 text-left text-base font-semibold text-navy-950 transition hover:bg-navy-50/60 focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-accent-500"
            aria-expanded="<?= $faqOpen ? 'true' : 'false' ?>"
            aria-controls="<?= $faqPanelId ?>"
            data-accordion-trigger
        >
            <span><?= htmlspecialchars($faq['question'], ENT_QUOTES, 'UTF-8') ?></span>
            <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-navy-50 text-navy-600" data-accordion-icon>
                <?= nexa_icon('chevron-down', 'h-4 w-4') ?>
            </span>
        </button>
    </h3>
    <div id="<?= $faqPanelId ?>" class="px-5 pb-5 text-sm leading-relaxed text-navy-600" role="region" aria-labelledby="<?= $faqButtonId ?>" data-accordion-panel <?= $faqOpen ? '' : 'hidden' ?>>
        <?= htmlspecialchars($faq['answer'], ENT_QUOTES, 'UTF-8') ?>
    </div>
</div>
