<?php

declare(strict_types=1);

final class PortfolioRepository
{
    private const SELECT_COLUMNS = 'SELECT p.*, s.title AS service_title
        FROM portfolio_projects p
        LEFT JOIN services s ON s.id = p.service_id';

    public static function paginate(string $search, string $status, int $serviceId, int $page, int $perPage = 5): array
    {
        $pdo = Database::connection();
        $conditions = [];
        $parameters = [];

        if ($search !== '') {
            $conditions[] = "p.title LIKE :search ESCAPE '!'";
            $parameters['search'] = like_pattern($search);
        }

        if (in_array($status, ['draft', 'published'], true)) {
            $conditions[] = 'p.status = :status';
            $parameters['status'] = $status;
        }

        if ($serviceId > 0) {
            $conditions[] = 'p.service_id = :service_id';
            $parameters['service_id'] = $serviceId;
        }

        $where = $conditions === [] ? '' : ' WHERE ' . implode(' AND ', $conditions);

        $count = $pdo->prepare('SELECT COUNT(*) FROM portfolio_projects p' . $where);
        $count->execute($parameters);
        $state = pagination_state((int) $count->fetchColumn(), $perPage, $page);

        $statement = $pdo->prepare(
            self::SELECT_COLUMNS . $where . ' ORDER BY p.sort_order ASC, p.id ASC LIMIT :limit OFFSET :offset'
        );

        foreach ($parameters as $key => $value) {
            $statement->bindValue(':' . $key, $value);
        }

        $statement->bindValue(':limit', $state['per_page'], PDO::PARAM_INT);
        $statement->bindValue(':offset', $state['offset'], PDO::PARAM_INT);
        $statement->execute();

        return ['items' => $statement->fetchAll(), 'state' => $state];
    }

    public static function paginatePublished(int $page, int $perPage = 6): array
    {
        $pdo = Database::connection();
        $count = $pdo->query("SELECT COUNT(*) FROM portfolio_projects WHERE status = 'published'");
        $state = pagination_state((int) $count->fetchColumn(), $perPage, $page);

        $statement = $pdo->prepare(
            self::SELECT_COLUMNS . " WHERE p.status = 'published'
             ORDER BY p.sort_order ASC, p.id ASC LIMIT :limit OFFSET :offset"
        );
        $statement->bindValue(':limit', $state['per_page'], PDO::PARAM_INT);
        $statement->bindValue(':offset', $state['offset'], PDO::PARAM_INT);
        $statement->execute();

        return ['items' => $statement->fetchAll(), 'state' => $state];
    }

    public static function find(int $id): ?array
    {
        $statement = Database::connection()->prepare(self::SELECT_COLUMNS . ' WHERE p.id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        $project = $statement->fetch();

        return $project === false ? null : $project;
    }

    public static function findBySlug(string $slug): ?array
    {
        $statement = Database::connection()->prepare(
            self::SELECT_COLUMNS . " WHERE p.slug = :slug AND p.status = 'published' LIMIT 1"
        );
        $statement->execute(['slug' => $slug]);
        $project = $statement->fetch();

        return $project === false ? null : $project;
    }

    public static function featuredPublished(int $limit): array
    {
        $statement = Database::connection()->prepare(
            self::SELECT_COLUMNS . " WHERE p.status = 'published' AND p.is_featured = 1
             ORDER BY p.sort_order ASC, p.id ASC LIMIT :limit"
        );
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    public static function countAll(): int
    {
        return (int) Database::connection()->query('SELECT COUNT(*) FROM portfolio_projects')->fetchColumn();
    }

    public static function countPublished(): int
    {
        return (int) Database::connection()
            ->query("SELECT COUNT(*) FROM portfolio_projects WHERE status = 'published'")
            ->fetchColumn();
    }

    public static function slugExists(string $slug, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM portfolio_projects WHERE slug = :slug';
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
        $slug = $base === '' ? 'proyek' : $base;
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
            'INSERT INTO portfolio_projects
                (title, slug, service_id, client_name, summary, description, thumbnail_path, project_url, completed_at, status, is_featured, sort_order)
             VALUES
                (:title, :slug, :service_id, :client_name, :summary, :description, :thumbnail_path, :project_url, :completed_at, :status, :is_featured, :sort_order)'
        );

        $statement->execute($data);

        return (int) Database::connection()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $statement = Database::connection()->prepare(
            'UPDATE portfolio_projects SET
                title = :title,
                slug = :slug,
                service_id = :service_id,
                client_name = :client_name,
                summary = :summary,
                description = :description,
                thumbnail_path = :thumbnail_path,
                project_url = :project_url,
                completed_at = :completed_at,
                status = :status,
                is_featured = :is_featured,
                sort_order = :sort_order
             WHERE id = :id'
        );

        $statement->execute($data + ['id' => $id]);
    }

    public static function delete(int $id): void
    {
        Database::connection()->prepare('DELETE FROM portfolio_projects WHERE id = :id')->execute(['id' => $id]);
    }
}
