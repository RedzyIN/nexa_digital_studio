<?php

declare(strict_types=1);

$fileName = isset($_GET['file']) ? (string) $_GET['file'] : '';

if (preg_match('/^[a-z]+_[a-f0-9]{32}\.(jpg|png|webp)$/', $fileName) !== 1) {
    http_response_code(404);
    exit;
}

$path = dirname(__DIR__) . '/storage/uploads/' . $fileName;

if (!is_file($path)) {
    http_response_code(404);
    exit;
}

$mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($path);

if (!in_array($mimeType, ['image/jpeg', 'image/png', 'image/webp'], true)) {
    http_response_code(404);
    exit;
}

header('Content-Type: ' . $mimeType);
header('Content-Length: ' . (string) filesize($path));
header('Cache-Control: public, max-age=86400');
header('X-Content-Type-Options: nosniff');

readfile($path);
