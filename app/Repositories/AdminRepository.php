<?php

declare(strict_types=1);

final class AdminRepository
{
    public static function findByEmail(string $email): ?array
    {
        $statement = Database::connection()->prepare('SELECT * FROM admins WHERE email = :email LIMIT 1');
        $statement->execute(['email' => $email]);
        $admin = $statement->fetch();

        return $admin === false ? null : $admin;
    }

    public static function find(int $id): ?array
    {
        $statement = Database::connection()->prepare('SELECT * FROM admins WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        $admin = $statement->fetch();

        return $admin === false ? null : $admin;
    }

    public static function touchLastLogin(int $id): void
    {
        Database::connection()
            ->prepare('UPDATE admins SET last_login_at = UTC_TIMESTAMP() WHERE id = :id')
            ->execute(['id' => $id]);
    }
}
