<?php

declare(strict_types=1);

final class MessageRepository
{
    public static function paginate(string $search, string $status, int $page, int $perPage = 8): array
    {
        $pdo = Database::connection();
        $conditions = [];
        $parameters = [];

        if ($search !== '') {
            $conditions[] = "(name LIKE :search_name ESCAPE '!' OR email LIKE :search_email ESCAPE '!' OR subject LIKE :search_subject ESCAPE '!')";
            $parameters['search_name'] = like_pattern($search);
            $parameters['search_email'] = like_pattern($search);
            $parameters['search_subject'] = like_pattern($search);
        }

        if (in_array($status, ['new', 'read', 'replied'], true)) {
            $conditions[] = 'status = :status';
            $parameters['status'] = $status;
        }

        $where = $conditions === [] ? '' : ' WHERE ' . implode(' AND ', $conditions);

        $count = $pdo->prepare('SELECT COUNT(*) FROM contact_messages' . $where);
        $count->execute($parameters);
        $state = pagination_state((int) $count->fetchColumn(), $perPage, $page);

        $statement = $pdo->prepare(
            'SELECT * FROM contact_messages' . $where . ' ORDER BY created_at DESC, id DESC LIMIT :limit OFFSET :offset'
        );

        foreach ($parameters as $key => $value) {
            $statement->bindValue(':' . $key, $value);
        }

        $statement->bindValue(':limit', $state['per_page'], PDO::PARAM_INT);
        $statement->bindValue(':offset', $state['offset'], PDO::PARAM_INT);
        $statement->execute();

        return ['items' => $statement->fetchAll(), 'state' => $state];
    }

    public static function find(int $id): ?array
    {
        $statement = Database::connection()->prepare('SELECT * FROM contact_messages WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        $message = $statement->fetch();

        return $message === false ? null : $message;
    }

    public static function create(array $data): int
    {
        $statement = Database::connection()->prepare(
            'INSERT INTO contact_messages (name, email, subject, message, status)
             VALUES (:name, :email, :subject, :message, :status)'
        );
        $statement->execute($data);

        return (int) Database::connection()->lastInsertId();
    }

    public static function updateStatus(int $id, string $status): void
    {
        Database::connection()
            ->prepare('UPDATE contact_messages SET status = :status WHERE id = :id')
            ->execute(['status' => $status, 'id' => $id]);
    }

    public static function delete(int $id): void
    {
        Database::connection()->prepare('DELETE FROM contact_messages WHERE id = :id')->execute(['id' => $id]);
    }

    public static function countAll(): int
    {
        return (int) Database::connection()->query('SELECT COUNT(*) FROM contact_messages')->fetchColumn();
    }

    public static function countNew(): int
    {
        return (int) Database::connection()
            ->query("SELECT COUNT(*) FROM contact_messages WHERE status = 'new'")
            ->fetchColumn();
    }

    public static function recent(int $limit): array
    {
        $statement = Database::connection()->prepare(
            'SELECT * FROM contact_messages ORDER BY created_at DESC, id DESC LIMIT :limit'
        );
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }
}
