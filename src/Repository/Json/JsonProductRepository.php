<?php

declare(strict_types=1);

namespace App\Repository\Json;

use App\Exception\InsufficientStockException;
use App\Model\Product;
use App\Repository\ProductRepositoryInterface;

final class JsonProductRepository implements ProductRepositoryInterface
{
    public function __construct(private readonly JsonStore $store)
    {
    }

    public function find(int $id): ?Product
    {
        foreach ($this->all() as $p) {
            if ($p->id === $id) {
                return $p;
            }
        }

        return null;
    }

    public function search(?string $query = null, ?string $category = null): array
    {
        return array_values(array_filter($this->all(), function (Product $p) use ($query, $category): bool {
            return ($query === null || mb_stripos($p->name, $query) !== false)
                && ($category === null || $p->category === $category);
        }));
    }

    public function bySeller(int $sellerId): array
    {
        return array_values(array_filter($this->all(), fn (Product $p) => $p->sellerId === $sellerId));
    }

    public function add(Product $product): Product
    {
        return $this->store->mutate(function (array $rows) use ($product): array {
            $new = $product->with(['id' => max([0, ...array_column($rows, 'id')]) + 1]);
            $rows[] = $new->toArray();

            return [$rows, $new];
        });
    }

    public function update(Product $product): void
    {
        $this->store->mutate(function (array $rows) use ($product): array {
            foreach ($rows as $i => $row) {
                if ((int) $row['id'] === $product->id) {
                    $rows[$i] = $product->toArray();
                }
            }

            return [$rows, null];
        });
    }

    public function delete(int $id): void
    {
        $this->store->mutate(fn (array $rows): array => [
            array_values(array_filter($rows, fn ($r) => (int) $r['id'] !== $id)),
            null,
        ]);
    }

    public function decrementStock(array $quantities): void
    {
        // Kilit altında: önce HEPSİNİ kontrol et, sonra HEPSİNİ düş. İstisna => dosyaya hiçbir şey yazılmaz.
        $this->store->mutate(function (array $rows) use ($quantities): array {
            foreach ($rows as $i => $row) {
                $qty = $quantities[(int) $row['id']] ?? null;
                if ($qty !== null && (int) $row['stock'] < $qty) {
                    throw new InsufficientStockException((string) $row['name']);
                }
            }
            foreach ($rows as $i => $row) {
                $rows[$i]['stock'] = (int) $row['stock'] - ($quantities[(int) $row['id']] ?? 0);
            }

            return [$rows, null];
        });
    }

    public function increaseStock(array $quantities): void
    {
        $this->store->mutate(function (array $rows) use ($quantities): array {
            foreach ($rows as $i => $row) {
                $rows[$i]['stock'] = (int) $row['stock'] + ($quantities[(int) $row['id']] ?? 0);
            }

            return [$rows, null];
        });
    }

    /** @return list<Product> */
    private function all(): array
    {
        return array_map([Product::class, 'fromArray'], $this->store->read());
    }
}
