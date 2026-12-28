<?php

declare(strict_types=1);

namespace Tests\Fake;

use App\Exception\InsufficientStockException;
use App\Model\Product;
use App\Repository\ProductRepositoryInterface;

final class FakeProductRepository implements ProductRepositoryInterface
{
    /** @var array<int,Product> */
    public array $items = [];

    public function find(int $id): ?Product
    {
        return $this->items[$id] ?? null;
    }

    public function search(?string $query = null, ?string $category = null): array
    {
        return array_values($this->items);
    }

    public function bySeller(int $sellerId): array
    {
        return array_values(array_filter($this->items, fn ($p) => $p->sellerId === $sellerId));
    }

    public function add(Product $product): Product
    {
        $p = $product->with(['id' => count($this->items) + 1]);
        $this->items[$p->id] = $p;

        return $p;
    }

    public function update(Product $product): void
    {
        $this->items[$product->id] = $product;
    }

    public function delete(int $id): void
    {
        unset($this->items[$id]);
    }

    public function decrementStock(array $quantities): void
    {
        foreach ($quantities as $id => $qty) {
            if ($this->items[$id]->stock < $qty) {
                throw new InsufficientStockException($this->items[$id]->name);
            }
        }
        foreach ($quantities as $id => $qty) {
            $this->items[$id] = $this->items[$id]->with(['stock' => $this->items[$id]->stock - $qty]);
        }
    }

    public function increaseStock(array $quantities): void
    {
        foreach ($quantities as $id => $qty) {
            $this->items[$id] = $this->items[$id]->with(['stock' => $this->items[$id]->stock + $qty]);
        }
    }
}
