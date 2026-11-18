<?php

declare(strict_types=1);

namespace App\Repository\Json;

use App\Repository\CategoryRepositoryInterface;

final class JsonCategoryRepository implements CategoryRepositoryInterface
{
    public function __construct(private readonly JsonStore $store)
    {
    }

    public function all(): array
    {
        return array_values(array_map('strval', $this->store->read()));
    }

    public function add(string $name): void
    {
        $this->store->mutate(function (array $rows) use ($name): array {
            $rows[] = $name;

            return [$rows, null];
        });
    }
}
