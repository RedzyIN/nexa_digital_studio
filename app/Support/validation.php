<?php

declare(strict_types=1);

function validate_status(string $status): ?string
{
    return in_array($status, ['draft', 'published'], true) ? null : 'Pilih status yang valid.';
}

function validate_sort_order(string|int $sortOrder): ?string
{
    if (is_string($sortOrder)) {
        $sortOrder = trim($sortOrder);

        if (preg_match('/^\d{1,3}$/', $sortOrder) !== 1) {
            return 'Urutan harus antara 0 dan 999.';
        }

        $sortOrder = (int) $sortOrder;
    }

    return $sortOrder >= 0 && $sortOrder <= 999 ? null : 'Urutan harus antara 0 dan 999.';
}

function validate_slug_format(string $slug): ?string
{
    if ($slug === '') {
        return 'Slug wajib diisi.';
    }

    return preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug) === 1
        ? null
        : 'Slug hanya boleh berisi huruf kecil, angka, dan tanda hubung.';
}

function validate_service_input(array $input): array
{
    $errors = [];
    $title = (string) ($input['title'] ?? '');
    $slug = (string) ($input['slug'] ?? '');
    $shortDescription = (string) ($input['short_description'] ?? '');
    $description = (string) ($input['description'] ?? '');
    $icon = (string) ($input['icon'] ?? '');
    $status = (string) ($input['status'] ?? 'draft');
    $sortOrder = (string) ($input['sort_order'] ?? '0');
    $allowedIcons = ['globe', 'code', 'compass', 'settings', 'layers', 'briefcase', 'shield', 'sparkles'];

    if (mb_strlen($title) < 3 || mb_strlen($title) > 150) {
        $errors['title'] = 'Nama layanan harus 3 sampai 150 karakter.';
    }

    if (($message = validate_slug_format($slug)) !== null) {
        $errors['slug'] = $message;
    }

    if (mb_strlen($shortDescription) < 10 || mb_strlen($shortDescription) > 255) {
        $errors['short_description'] = 'Ringkasan harus 10 sampai 255 karakter.';
    }

    if (mb_strlen($description) < 30) {
        $errors['description'] = 'Deskripsi minimal 30 karakter.';
    }

    if (!in_array($icon, $allowedIcons, true)) {
        $errors['icon'] = 'Pilih ikon yang tersedia.';
    }

    if (($message = validate_status($status)) !== null) {
        $errors['status'] = $message;
    }

    if (($message = validate_sort_order($sortOrder)) !== null) {
        $errors['sort_order'] = $message;
    }

    return $errors;
}

function validate_project_input(array $input): array
{
    $errors = [];
    $title = (string) ($input['title'] ?? '');
    $slug = (string) ($input['slug'] ?? '');
    $clientName = (string) ($input['client_name'] ?? '');
    $summary = (string) ($input['summary'] ?? '');
    $description = (string) ($input['description'] ?? '');
    $projectUrl = (string) ($input['project_url'] ?? '');
    $completedAt = (string) ($input['completed_at'] ?? '');
    $status = (string) ($input['status'] ?? 'draft');
    $sortOrder = (string) ($input['sort_order'] ?? '0');

    if (mb_strlen($title) < 3 || mb_strlen($title) > 150) {
        $errors['title'] = 'Judul proyek harus 3 sampai 150 karakter.';
    }

    if (($message = validate_slug_format($slug)) !== null) {
        $errors['slug'] = $message;
    }

    if (mb_strlen($clientName) > 150) {
        $errors['client_name'] = 'Nama klien maksimal 150 karakter.';
    }

    if (mb_strlen($summary) < 10 || mb_strlen($summary) > 255) {
        $errors['summary'] = 'Ringkasan harus 10 sampai 255 karakter.';
    }

    if (mb_strlen($description) < 30) {
        $errors['description'] = 'Deskripsi minimal 30 karakter.';
    }

    if ($projectUrl !== '' && !is_valid_http_url($projectUrl)) {
        $errors['project_url'] = 'URL proyek harus diawali http:// atau https://.';
    }

    if ($completedAt !== '' && !is_valid_date($completedAt)) {
        $errors['completed_at'] = 'Tanggal selesai tidak valid.';
    }

    if (($message = validate_status($status)) !== null) {
        $errors['status'] = $message;
    }

    if (($message = validate_sort_order($sortOrder)) !== null) {
        $errors['sort_order'] = $message;
    }

    return $errors;
}

function validate_faq_input(array $input): array
{
    $errors = [];
    $question = (string) ($input['question'] ?? '');
    $answer = (string) ($input['answer'] ?? '');
    $status = (string) ($input['status'] ?? 'draft');
    $sortOrder = (string) ($input['sort_order'] ?? '0');

    if (mb_strlen($question) < 5 || mb_strlen($question) > 255) {
        $errors['question'] = 'Pertanyaan harus 5 sampai 255 karakter.';
    }

    if (mb_strlen($answer) < 20) {
        $errors['answer'] = 'Jawaban minimal 20 karakter.';
    }

    if (($message = validate_status($status)) !== null) {
        $errors['status'] = $message;
    }

    if (($message = validate_sort_order($sortOrder)) !== null) {
        $errors['sort_order'] = $message;
    }

    return $errors;
}

function validate_contact_input(array $input): array
{
    $errors = [];
    $name = (string) ($input['name'] ?? '');
    $email = (string) ($input['email'] ?? '');
    $subject = (string) ($input['subject'] ?? '');
    $message = (string) ($input['message'] ?? '');

    if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
        $errors['name'] = 'Nama harus 2 sampai 100 karakter.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
        $errors['email'] = 'Masukkan alamat email yang valid.';
    }

    if (mb_strlen($subject) < 3 || mb_strlen($subject) > 150) {
        $errors['subject'] = 'Subjek harus 3 sampai 150 karakter.';
    }

    if (mb_strlen($message) < 20 || mb_strlen($message) > 2000) {
        $errors['message'] = 'Pesan harus 20 sampai 2000 karakter.';
    }

    return $errors;
}

function validate_login_input(array $input): array
{
    $errors = [];
    $email = (string) ($input['email'] ?? '');
    $password = (string) ($input['password'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Masukkan alamat email yang valid.';
    }

    if ($password === '') {
        $errors['password'] = 'Masukkan password Anda.';
    }

    return $errors;
}

function is_valid_http_url(string $url): bool
{
    $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

    return in_array($scheme, ['http', 'https'], true) && filter_var($url, FILTER_VALIDATE_URL) !== false;
}

function is_valid_date(string $value): bool
{
    $date = DateTime::createFromFormat('Y-m-d', $value);

    return $date instanceof DateTime && $date->format('Y-m-d') === $value;
}
