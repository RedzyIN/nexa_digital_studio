<?php

require_once __DIR__ . '/icon.php';

function nexa_status_badge(string $status): string
{
    $badges = [
        'published' => ['label' => 'Published', 'class' => 'badge-success', 'icon' => 'check-circle'],
        'draft' => ['label' => 'Draft', 'class' => 'badge-neutral', 'icon' => 'edit'],
        'new' => ['label' => 'New', 'class' => 'badge-info', 'icon' => 'inbox'],
        'read' => ['label' => 'Read', 'class' => 'badge-warning', 'icon' => 'eye'],
        'replied' => ['label' => 'Replied', 'class' => 'badge-success', 'icon' => 'send'],
    ];

    $badge = $badges[$status] ?? ['label' => ucfirst($status), 'class' => 'badge-neutral', 'icon' => 'help-circle'];

    return '<span class="' . $badge['class'] . '">' . nexa_icon($badge['icon'], 'h-3.5 w-3.5') . $badge['label'] . '</span>';
}
