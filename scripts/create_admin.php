<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

$options = parse_options(array_slice($argv, 1));

$fullName = trim((string) ($options['name'] ?? ''));
$email = trim((string) ($options['email'] ?? ''));
$plainPassword = (string) ($options['password'] ?? '');

if ($fullName === '' || $email === '') {
    fwrite(STDERR, "Usage: php scripts/create_admin.php --name=\"Admin Name\" --email=\"admin@example.com\" [--password=\"...\"]\n");
    exit(1);
}

if (mb_strlen($fullName) > 100) {
    fwrite(STDERR, "Full name must be 100 characters or fewer.\n");
    exit(1);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
    fwrite(STDERR, "Enter a valid email address with 150 characters or fewer.\n");
    exit(1);
}

if ($plainPassword === '') {
    $plainPassword = generate_password(20);
}

if (mb_strlen($plainPassword) < 12) {
    fwrite(STDERR, "Password must have at least 12 characters.\n");
    exit(1);
}

try {
    $pdo = Database::connection();

    $statement = $pdo->prepare('SELECT id FROM admins WHERE email = :email LIMIT 1');
    $statement->execute(['email' => $email]);

    if ($statement->fetch()) {
        fwrite(STDERR, "An admin with this email already exists.\n");
        exit(1);
    }

    $insert = $pdo->prepare(
        'INSERT INTO admins (full_name, email, password_hash, created_at, updated_at)
         VALUES (:full_name, :email, :password_hash, UTC_TIMESTAMP(), UTC_TIMESTAMP())'
    );

    $insert->execute([
        'full_name' => $fullName,
        'email' => $email,
        'password_hash' => password_hash($plainPassword, PASSWORD_DEFAULT),
    ]);

    echo "Admin account created.\n";
    echo "Email: " . $email . "\n";

    if (!isset($options['password'])) {
        echo "Password: " . $plainPassword . "\n";
        echo "Save this password now. It is shown only once.\n";
    }
} catch (Throwable $exception) {
    fwrite(STDERR, "Admin account was not created. Check the database settings and the server log.\n");
    exit(1);
}

function parse_options(array $arguments): array
{
    $options = [];
    $allowed = ['name', 'email', 'password'];

    for ($index = 0; $index < count($arguments); $index++) {
        $argument = $arguments[$index];

        if (!str_starts_with($argument, '--')) {
            continue;
        }

        $argument = substr($argument, 2);
        $value = null;

        if (str_contains($argument, '=')) {
            [$argument, $value] = explode('=', $argument, 2);
        } elseif (isset($arguments[$index + 1]) && !str_starts_with($arguments[$index + 1], '--')) {
            $value = $arguments[$index + 1];
            $index++;
        }

        if (in_array($argument, $allowed, true) && $value !== null) {
            $options[$argument] = $value;
        }
    }

    return $options;
}

function generate_password(int $length): string
{
    $characters = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789!@#$%^&*';
    $lastIndex = strlen($characters) - 1;
    $password = '';

    for ($position = 0; $position < $length; $position++) {
        $password .= $characters[random_int(0, $lastIndex)];
    }

    return $password;
}
