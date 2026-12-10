<?php

declare(strict_types=1);

final class ServiceRepository
{
    public static function paginate(string $search, string $status, int $page, int $perPage = 5): array
    {
        $pdo = Database::connection();
        $conditions = [];
        $parameters = [];

        if ($search !== '') {
            $conditions[] = "title LIKE :search ESCAPE '!'";
            $parameters['search'] = like_pattern($search);
        }

        if (in_array($status, ['draft', 'published'], true)) {
            $conditions[] = 'status = :status';
            $parameters['status'] = $status;
        }

        $where = $conditions === [] ? '' : ' WHERE ' . implode(' AND ', $conditions);

        $count = $pdo->prepare('SELECT COUNT(*) FROM services' . $where);
        $count->execute($parameters);
        $state = pagination_state((int) $count->fetchColumn(), $perPage, $page);

        $statement = $pdo->prepare(
            'SELECT * FROM services' . $where . ' ORDER BY sort_order ASC, id ASC LIMIT :limit OFFSET :offset'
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
        $statement = Database::connection()->prepare('SELECT * FROM services WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        $service = $statement->fetch();

        return $service === false ? null : $service;
    }

    public static function allPublished(): array
    {
        return Database::connection()
            ->query("SELECT * FROM services WHERE status = 'published' ORDER BY sort_order ASC, id ASC")
            ->fetchAll();
    }

    public static function featuredPublished(int $limit): array
    {
        $statement = Database::connection()->prepare(
            "SELECT * FROM services
             WHERE status = 'published' AND is_featured = 1
             ORDER BY sort_order ASC, id ASC
             LIMIT :limit"
        );
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    public static function all(): array
    {
        return Database::connection()
            ->query('SELECT * FROM services ORDER BY sort_order ASC, id ASC')
            ->fetchAll();
    }

    public static function countAll(): int
    {
        return (int) Database::connection()->query('SELECT COUNT(*) FROM services')->fetchColumn();
    }

    public static function countPublished(): int
    {
        return (int) Database::connection()
            ->query("SELECT COUNT(*) FROM services WHERE status = 'published'")
            ->fetchColumn();
    }

    public static function slugExists(string $slug, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM services WHERE slug = :slug';
        $parameters = ['slug' => $slug];

        if ($ignoreId !== null) {
            $sql .= ' AND id <> :id';
            $parameters['id'] = $ignoreId;
        }

        $statement = Database::connection()->prepare($sql);
        $statement->execute($parameters);

        return (int) $statement->fetchColumn() > 0;
    }

    public static function uniqueSlug(string $base, ?int $ignoreId = null): string
    {
        $slug = $base === '' ? 'layanan' : $base;
        $candidate = $slug;
        $suffix = 2;

        while (self::slugExists($candidate, $ignoreId)) {
            $candidate = $slug . '-' . $suffix;
            $suffix++;
        }

        return $candidate;
    }

    public static function create(array $data): int
    {
        $statement = Database::connection()->prepare(
            'INSERT INTO services
                (title, slug, short_description, description, icon, image_path, status, is_featured, sort_order)
             VALUES
                (:title, :slug, :short_description, :description, :icon, :image_path, :status, :is_featured, :sort_order)'
        );

        $statement->execute($data);

        return (int) Database::connection()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $statement = Database::connection()->prepare(
            'UPDATE services SET
                title = :title,
                slug = :slug,
                short_description = :short_description,
                description = :description,
                icon = :icon,
                image_path = :image_path,
                status = :status,
                is_featured = :is_featured,
                sort_order = :sort_order
             WHERE id = :id'
        );

        $statement->execute($data + ['id' => $id]);
    }

    public static function delete(int $id): void
    {
        Database::connection()->prepare('DELETE FROM services WHERE id = :id')->execute(['id' => $id]);
    }
}
