<?php

declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $location): void
{
    header('Location: ' . $location, true, 303);
    exit;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function post_string(string $key): string
{
    $value = $_POST[$key] ?? '';

    return is_string($value) ? trim($value) : '';
}

/**
 * Read a POST value without trimming it. Passwords are compared byte for byte
 * by password_verify(), so a leading or trailing space must be kept.
 */
function post_raw(string $key): string
{
    $value = $_POST[$key] ?? '';

    return is_string($value) ? $value : '';
}

function query_string(string $key): string
{
    $value = $_GET[$key] ?? '';

    return is_string($value) ? trim($value) : '';
}

function query_int(string $key, int $default = 1): int
{
    $value = filter_input(INPUT_GET, $key, FILTER_VALIDATE_INT);

    return $value === false || $value === null ? $default : max(1, (int) $value);
}

function flash_set(string $type, string $message): void
{
    $_SESSION['flash'][$type] = $message;
}

function flash_get(string $type): ?string
{
    $message = $_SESSION['flash'][$type] ?? null;

    unset($_SESSION['flash'][$type]);

    return is_string($message) ? $message : null;
}

function require_csrf(): void
{
    if (!Csrf::isValid($_POST['csrf_token'] ?? null)) {
        http_response_code(419);
        exit('Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.');
    }
}

function slugify(string $value): string
{
    $slug = preg_replace('/[^a-z0-9]+/', '-', strtolower($value));

    return trim((string) $slug, '-');
}

function like_pattern(string $term): string
{
    $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $term);

    return '%' . $escaped . '%';
}

function pagination_state(int $total, int $perPage, int $page): array
{
    $totalPages = max(1, (int) ceil($total / $perPage));
    $page = min(max(1, $page), $totalPages);

    return [
        'page' => $page,
        'total_pages' => $totalPages,
        'per_page' => $perPage,
        'offset' => ($page - 1) * $perPage,
        'total' => $total,
    ];
}

function pagination_href(string $path, array $params): string
{
    $params = array_filter($params, fn ($value): bool => $value !== '' && $value !== null);
    $query = http_build_query($params);

    return $path . '?' . ($query === '' ? '' : $query . '&') . 'page=';
}

function image_url(?string $path, string $prefix = ''): string
{
    if ($path === null || $path === '') {
        return $prefix . 'assets/images/placeholder.svg';
    }

    if (str_starts_with($path, 'assets/')) {
        return $prefix . $path;
    }

    return $prefix . 'media.php?file=' . rawurlencode($path);
}

function format_date(?string $value, string $format = 'd M Y'): string
{
    if ($value === null || $value === '') {
        return '-';
    }

    $timestamp = strtotime($value);

    if ($timestamp === false) {
        return '-';
    }

    // PHP prints English month names without the intl extension.
    return strtr(date($format, $timestamp), [
        'January' => 'Januari',
        'February' => 'Februari',
        'March' => 'Maret',
        'April' => 'April',
        'May' => 'Mei',
        'June' => 'Juni',
        'July' => 'Juli',
        'August' => 'Agustus',
        'September' => 'September',
        'October' => 'Oktober',
        'November' => 'November',
        'December' => 'Desember',
        'Jan' => 'Jan',
        'Feb' => 'Feb',
        'Mar' => 'Mar',
        'Apr' => 'Apr',
        'Jun' => 'Jun',
        'Jul' => 'Jul',
        'Aug' => 'Agu',
        'Sep' => 'Sep',
        'Oct' => 'Okt',
        'Nov' => 'Nov',
        'Dec' => 'Des',
    ]);
}

function field_error(array $errors, string $field): string
{
    return $errors[$field] ?? '';
}

function has_error(array $errors, string $field): bool
{
    return isset($errors[$field]);
}
