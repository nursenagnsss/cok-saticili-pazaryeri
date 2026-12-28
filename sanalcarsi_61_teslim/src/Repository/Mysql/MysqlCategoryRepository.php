<?php

declare(strict_types=1);

namespace App\Repository\Mysql;

use App\Repository\CategoryRepositoryInterface;
use PDO;

final class MysqlCategoryRepository implements CategoryRepositoryInterface
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function all(): array
    {
        $stmt = $this->pdo->query('SELECT name FROM categories ORDER BY id ASC');

        return array_map(static fn (array $r): string => (string) $r['name'], $stmt->fetchAll());
    }

    public function add(string $name): void
    {
        $stmt = $this->pdo->prepare('INSERT IGNORE INTO categories (name) VALUES (:name)');
        $stmt->execute(['name' => $name]);
    }
}
