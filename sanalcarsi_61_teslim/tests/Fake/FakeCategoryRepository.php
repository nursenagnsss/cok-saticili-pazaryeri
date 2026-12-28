<?php

declare(strict_types=1);

namespace Tests\Fake;

use App\Repository\CategoryRepositoryInterface;

final class FakeCategoryRepository implements CategoryRepositoryInterface
{
    public array $items = ['Elektronik', 'Giyim'];

    public function all(): array
    {
        return $this->items;
    }

    public function add(string $name): void
    {
        $this->items[] = $name;
    }
}
