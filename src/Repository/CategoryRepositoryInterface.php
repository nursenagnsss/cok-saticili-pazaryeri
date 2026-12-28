<?php

declare(strict_types=1);

namespace App\Repository;

interface CategoryRepositoryInterface
{
    /** @return list<string> */
    public function all(): array;

    public function add(string $name): void;
}
