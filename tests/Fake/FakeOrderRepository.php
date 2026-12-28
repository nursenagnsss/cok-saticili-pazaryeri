<?php

declare(strict_types=1);

namespace Tests\Fake;

use App\Model\Order;
use App\Repository\OrderRepositoryInterface;

final class FakeOrderRepository implements OrderRepositoryInterface
{
    /** @var array<int,Order> */
    public array $items = [];
    public bool $failOnSave = false;

    public function saveMany(array $orders): array
    {
        if ($this->failOnSave) {
            throw new \RuntimeException('disk dolu');
        }
        $saved = [];
        foreach ($orders as $o) {
            $n = $o->with(['id' => count($this->items) + 1]);
            $this->items[$n->id] = $n;
            $saved[] = $n;
        }

        return $saved;
    }

    public function find(int $id): ?Order
    {
        return $this->items[$id] ?? null;
    }

    public function update(Order $order): void
    {
        $this->items[$order->id] = $order;
    }

    public function byBuyer(int $buyerId): array
    {
        return array_values(array_filter($this->items, fn ($o) => $o->buyerId === $buyerId));
    }

    public function bySeller(int $sellerId): array
    {
        return array_values(array_filter($this->items, fn ($o) => $o->sellerId === $sellerId));
    }

    public function byGroup(string $groupId): array
    {
        return array_values(array_filter($this->items, fn ($o) => $o->groupId === $groupId));
    }
}
