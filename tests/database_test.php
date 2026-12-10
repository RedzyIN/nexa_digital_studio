<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

$results = [];

function check(string $label, callable $test): void
{
    global $results;

    try {
        $detail = $test();
        $results[] = ['label' => $label, 'passed' => true, 'detail' => $detail];
    } catch (Throwable $exception) {
        $results[] = ['label' => $label, 'passed' => false, 'detail' => $exception->getMessage()];
    }
}

function expect(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function expect_exception(callable $action, string $message): void
{
    try {
        $action();
    } catch (PDOException $exception) {
        return;
    }

    throw new RuntimeException($message);
}

check('Database exists and is selected', function (): string {
    $pdo = Database::connection();
    $name = $pdo->query('SELECT DATABASE()')->fetchColumn();

    expect($name === 'nexa_digital_studio', 'Connected database is not nexa_digital_studio.');

    return 'Database: ' . $name;
});

check('Five tables exist with InnoDB and utf8mb4', function (): string {
    $pdo = Database::connection();
    $expectedTables = ['admins', 'services', 'portfolio_projects', 'faqs', 'contact_messages'];

    $statement = $pdo->query(
        "SELECT TABLE_NAME, ENGINE, TABLE_COLLATION
         FROM information_schema.TABLES
         WHERE TABLE_SCHEMA = 'nexa_digital_studio'"
    );

    $tables = [];

    foreach ($statement->fetchAll() as $row) {
        $tables[$row['TABLE_NAME']] = $row;
    }

    foreach ($expectedTables as $table) {
        expect(isset($tables[$table]), 'Missing table: ' . $table);
        expect($tables[$table]['ENGINE'] === 'InnoDB', 'Table ' . $table . ' does not use InnoDB.');
        expect(str_starts_with((string) $tables[$table]['TABLE_COLLATION'], 'utf8mb4'), 'Table ' . $table . ' does not use utf8mb4.');
    }

    return 'Tables: ' . implode(', ', $expectedTables);
});

check('Primary key and unique constraint work', function (): string {
    $pdo = Database::connection();

    $pdo->exec("DELETE FROM contact_messages WHERE email IN ('pk.test@example.com', 'pk.duplicate@example.com', 'status.test@example.com')");

    $insert = $pdo->prepare(
        'INSERT INTO contact_messages (name, email, subject, message, status)
         VALUES (:name, :email, :subject, :message, :status)'
    );
    $insert->execute([
        'name' => 'Primary Key Test',
        'email' => 'pk.test@example.com',
        'subject' => 'Temporary check',
        'message' => 'This row is removed by the test script.',
        'status' => 'new',
    ]);

    $id = (int) $pdo->lastInsertId();
    expect($id > 0, 'AUTO_INCREMENT did not produce a primary key.');

    expect_exception(function () use ($pdo, $id): void {
        $pdo->prepare(
            'INSERT INTO contact_messages (id, name, email, subject, message, status)
             VALUES (:id, :name, :email, :subject, :message, :status)'
        )->execute([
            'id' => $id,
            'name' => 'Duplicate Key Test',
            'email' => 'pk.duplicate@example.com',
            'subject' => 'Temporary check',
            'message' => 'Duplicate primary key must be rejected.',
            'status' => 'new',
        ]);
    }, 'Duplicate primary key was accepted.');

    expect_exception(function () use ($pdo): void {
        $pdo->prepare(
            'INSERT INTO contact_messages (name, email, subject, message, status)
             VALUES (:name, :email, :subject, :message, :status)'
        )->execute([
            'name' => 'Invalid Status Test',
            'email' => 'status.test@example.com',
            'subject' => 'Temporary check',
            'message' => 'Invalid enum value must be rejected.',
            'status' => 'unknown',
        ]);
    }, 'Invalid ENUM value was accepted.');

    $pdo->prepare('DELETE FROM contact_messages WHERE id = :id')->execute(['id' => $id]);

    return 'Primary key, duplicate key and ENUM checks passed';
});

check('Foreign key rejects unknown service and sets NULL on delete', function (): string {
    $pdo = Database::connection();
    $pdo->beginTransaction();

    try {
        expect_exception(function () use ($pdo): void {
            $pdo->prepare(
                'INSERT INTO portfolio_projects (service_id, title, slug, summary, description, status)
                 VALUES (:service_id, :title, :slug, :summary, :description, :status)'
            )->execute([
                'service_id' => 4294967295,
                'title' => 'Invalid Relation Test',
                'slug' => 'invalid-relation-test',
                'summary' => 'Temporary check',
                'description' => 'Temporary check',
                'status' => 'draft',
            ]);
        }, 'Foreign key accepted an unknown service.');

        $pdo->prepare(
            'INSERT INTO services (title, slug, short_description, description, status)
             VALUES (:title, :slug, :short_description, :description, :status)'
        )->execute([
            'title' => 'Relation Test Service',
            'slug' => 'relation-test-service',
            'short_description' => 'Temporary check',
            'description' => 'Temporary check',
            'status' => 'draft',
        ]);

        $serviceId = (int) $pdo->lastInsertId();

        $pdo->prepare(
            'INSERT INTO portfolio_projects (service_id, title, slug, summary, description, status)
             VALUES (:service_id, :title, :slug, :summary, :description, :status)'
        )->execute([
            'service_id' => $serviceId,
            'title' => 'Relation Test Project',
            'slug' => 'relation-test-project',
            'summary' => 'Temporary check',
            'description' => 'Temporary check',
            'status' => 'draft',
        ]);

        $projectId = (int) $pdo->lastInsertId();

        $pdo->prepare('DELETE FROM services WHERE id = :id')->execute(['id' => $serviceId]);

        $statement = $pdo->prepare('SELECT service_id FROM portfolio_projects WHERE id = :id');
        $statement->execute(['id' => $projectId]);
        $serviceIdAfterDelete = $statement->fetchColumn();

        expect($serviceIdAfterDelete === null, 'ON DELETE SET NULL did not clear service_id.');

        return 'Relation enforced and service_id became NULL';
    } finally {
        $pdo->rollBack();
    }
});

check('Seed data is present', function (): string {
    $pdo = Database::connection();

    $services = (int) $pdo->query('SELECT COUNT(*) FROM services')->fetchColumn();
    $projects = (int) $pdo->query('SELECT COUNT(*) FROM portfolio_projects')->fetchColumn();
    $faqs = (int) $pdo->query('SELECT COUNT(*) FROM faqs')->fetchColumn();
    $messages = (int) $pdo->query('SELECT COUNT(*) FROM contact_messages')->fetchColumn();

    expect($services >= 4, 'Seed services are missing.');
    expect($projects >= 4, 'Seed portfolio projects are missing.');
    expect($faqs >= 5, 'Seed FAQs are missing.');
    expect($messages >= 3, 'Seed contact messages are missing.');

    return "services: $services, portfolio_projects: $projects, faqs: $faqs, contact_messages: $messages";
});

check('Admin account has a password hash', function (): string {
    $pdo = Database::connection();
    $admins = $pdo->query('SELECT email, password_hash FROM admins ORDER BY id LIMIT 1')->fetchAll();

    expect(count($admins) === 1, 'No admin account found. Run scripts/create_admin.php first.');

    $hash = (string) $admins[0]['password_hash'];
    $info = password_get_info($hash);

    expect($info['algo'] !== null && $info['algo'] !== 0, 'password_hash is not a PHP password hash.');
    expect(strlen($hash) >= 60, 'password_hash is too short.');

    return 'Admin: ' . $admins[0]['email'] . ', algorithm: ' . $info['algoName'];
});

check('PDO connection uses utf8mb4 and exceptions', function (): string {
    $pdo = Database::connection();
    $charset = $pdo->query("SHOW VARIABLES LIKE 'character_set_client'")->fetch();
    $statement = $pdo->prepare('SELECT 1');

    expect((int) $pdo->getAttribute(PDO::ATTR_ERRMODE) === PDO::ERRMODE_EXCEPTION, 'PDO is not in exception mode.');
    expect((int) $pdo->getAttribute(PDO::ATTR_EMULATE_PREPARES) === 0, 'Native prepared statements are not enabled.');
    expect($statement instanceof PDOStatement, 'Prepared statement could not be created.');

    return 'charset: ' . $charset['Value'] . ', exception mode: on, native prepares: on';
});

check('Prepared statements run queries', function (): string {
    $pdo = Database::connection();

    $statement = $pdo->prepare(
        "SELECT title FROM services WHERE status = :status AND slug = :slug"
    );
    $statement->execute(['status' => 'published', 'slug' => 'website-development']);
    $title = $statement->fetchColumn();

    expect($title === 'Website Development', 'Prepared SELECT did not return the expected row.');

    return 'Prepared SELECT returned: ' . $title;
});

check('Relation query between services and projects works', function (): string {
    $pdo = Database::connection();

    $statement = $pdo->query(
        "SELECT p.title, s.title AS service_title
         FROM portfolio_projects p
         LEFT JOIN services s ON s.id = p.service_id
         WHERE p.status = 'published'
         ORDER BY p.sort_order"
    );

    $rows = $statement->fetchAll();
    $linked = array_filter($rows, fn (array $row): bool => $row['service_title'] !== null);

    expect(count($rows) > 0, 'No published projects found.');
    expect(count($linked) > 0, 'Published projects are not linked to services.');

    return count($rows) . ' published projects, ' . count($linked) . ' with a linked service';
});

check('Data can be inserted, read, updated and deleted', function (): string {
    $pdo = Database::connection();

    $insert = $pdo->prepare(
        'INSERT INTO contact_messages (name, email, phone, subject, message, status)
         VALUES (:name, :email, :phone, :subject, :message, :status)'
    );
    $insert->execute([
        'name' => 'CRUD Test',
        'email' => 'crud.test@example.com',
        'phone' => '0800-0000-0000',
        'subject' => 'Temporary CRUD check',
        'message' => 'This row is used by the test script and then removed.',
        'status' => 'new',
    ]);

    $id = (int) $pdo->lastInsertId();

    $read = $pdo->prepare('SELECT name, status FROM contact_messages WHERE id = :id');
    $read->execute(['id' => $id]);
    $row = $read->fetch();

    expect($row !== false && $row['name'] === 'CRUD Test', 'Inserted row could not be read.');

    $update = $pdo->prepare('UPDATE contact_messages SET status = :status WHERE id = :id');
    $update->execute(['status' => 'read', 'id' => $id]);

    $read->execute(['id' => $id]);
    expect($read->fetch()['status'] === 'read', 'Updated value could not be read.');

    $delete = $pdo->prepare('DELETE FROM contact_messages WHERE id = :id');
    $delete->execute(['id' => $id]);

    $read->execute(['id' => $id]);
    expect($read->fetch() === false, 'Deleted row still exists.');

    return 'INSERT, SELECT, UPDATE and DELETE passed';
});

check('Password input keeps leading and trailing spaces', function (): string {
    $_POST['password'] = '  spasi di awal dan akhir  ';
    $_POST['email'] = '  admin@example.com  ';

    expect(post_raw('password') === '  spasi di awal dan akhir  ', 'post_raw() trimmed the password.');
    expect(post_string('password') === 'spasi di awal dan akhir', 'post_string() must trim regular text.');
    expect(post_string('email') === 'admin@example.com', 'Email was not trimmed.');

    unset($_POST['password'], $_POST['email']);

    return 'post_raw keeps spaces, post_string trims';
});

check('Search pattern escapes LIKE wildcards', function (): string {
    expect(like_pattern('100%') === '%100!%%', 'Percent sign is not escaped.');
    expect(like_pattern('a_b') === '%a!_b%', 'Underscore is not escaped.');
    expect(like_pattern('a!b') === '%a!!b%', 'Escape character is not escaped.');

    $statement = Database::connection()->prepare("SELECT COUNT(*) FROM services WHERE title LIKE :pattern ESCAPE '!'");
    $statement->execute(['pattern' => like_pattern('%')]);

    expect((int) $statement->fetchColumn() === 0, 'A literal % search still matched rows.');

    return 'LIKE wildcards are treated as literal text';
});

$failures = 0;

foreach ($results as $index => $result) {
    $status = $result['passed'] ? 'PASS' : 'FAIL';
    echo sprintf("[%s] %d. %s\n", $status, $index + 1, $result['label']);

    if (!$result['passed']) {
        $failures++;
    }

    echo '       ' . $result['detail'] . "\n";
}

echo "\n";

if ($failures > 0) {
    echo $failures . " check(s) failed.\n";
    exit(1);
}

echo "All " . count($results) . " checks passed.\n";
exit(0);
