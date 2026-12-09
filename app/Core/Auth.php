<?php

declare(strict_types=1);

final class Auth
{
    private const SESSION_KEY = 'admin_id';
    private static ?array $user = null;

    public static function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        $secure = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== '' && $_SERVER['HTTPS'] !== 'off';

        ini_set('session.use_strict_mode', '1');
        session_name('nexa_admin_session');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }

    public static function attempt(string $email, string $password): bool
    {
        $admin = AdminRepository::findByEmail($email);

        if ($admin === null || !password_verify($password, (string) $admin['password_hash'])) {
            return false;
        }

        session_regenerate_id(true);
        $_SESSION[self::SESSION_KEY] = (int) $admin['id'];
        unset($_SESSION['csrf_token']);
        self::$user = $admin;

        AdminRepository::touchLastLogin((int) $admin['id']);

        return true;
    }

    public static function user(): ?array
    {
        if (self::$user !== null) {
            return self::$user;
        }

        $adminId = $_SESSION[self::SESSION_KEY] ?? null;

        if (!is_int($adminId)) {
            return null;
        }

        self::$user = AdminRepository::find($adminId);

        if (self::$user === null) {
            unset($_SESSION[self::SESSION_KEY]);
        }

        return self::$user;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function requireLogin(): void
    {
        if (self::check()) {
            return;
        }

        flash_set('error', 'Silakan masuk untuk membuka panel admin.');
        redirect('login.php');
    }

    public static function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]);
        }

        session_destroy();
        self::$user = null;
    }
}
