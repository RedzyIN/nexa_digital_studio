<?php

declare(strict_types=1);

final class FaqRepository
{
    public static function paginate(string $search, string $status, int $page, int $perPage = 5): array
    {
        $pdo = Database::connection();
        $conditions = [];
        $parameters = [];

        if ($search !== '') {
            $conditions[] = "question LIKE :search ESCAPE '!'";
            $parameters['search'] = like_pattern($search);
        }

        if (in_array($status, ['draft', 'published'], true)) {
            $conditions[] = 'status = :status';
            $parameters['status'] = $status;
        }

        $where = $conditions === [] ? '' : ' WHERE ' . implode(' AND ', $conditions);

        $count = $pdo->prepare('SELECT COUNT(*) FROM faqs' . $where);
        $count->execute($parameters);
        $state = pagination_state((int) $count->fetchColumn(), $perPage, $page);

        $statement = $pdo->prepare(
            'SELECT * FROM faqs' . $where . ' ORDER BY sort_order ASC, id ASC LIMIT :limit OFFSET :offset'
        );

        foreach ($parameters as $key => $value) {
            $statement->bindValue(':' . $key, $value);
        }

        $statement->bindValue(':limit', $state['per_page'], PDO::PARAM_INT);
        $statement->bindValue(':offset', $state['offset'], PDO::PARAM_INT);
        $statement->execute();

        return ['items' => $statement->fetchAll(), 'state' => $state];
    }

    public static function published(int $limit = 0): array
    {
        $sql = "SELECT * FROM faqs WHERE status = 'published' ORDER BY sort_order ASC, id ASC";

        if ($limit > 0) {
            $statement = Database::connection()->prepare($sql . ' LIMIT :limit');
            $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
            $statement->execute();

            return $statement->fetchAll();
        }

        return Database::connection()->query($sql)->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $statement = Database::connection()->prepare('SELECT * FROM faqs WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        $faq = $statement->fetch();

        return $faq === false ? null : $faq;
    }

    public static function create(array $data): int
    {
        $statement = Database::connection()->prepare(
            'INSERT INTO faqs (question, answer, status, sort_order)
             VALUES (:question, :answer, :status, :sort_order)'
        );
        $statement->execute($data);

        return (int) Database::connection()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $statement = Database::connection()->prepare(
            'UPDATE faqs SET question = :question, answer = :answer, status = :status, sort_order = :sort_order
             WHERE id = :id'
        );
        $statement->execute($data + ['id' => $id]);
    }

    public static function delete(int $id): void
    {
        Database::connection()->prepare('DELETE FROM faqs WHERE id = :id')->execute(['id' => $id]);
    }
}
