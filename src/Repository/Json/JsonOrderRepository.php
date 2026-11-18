<?php

declare(strict_types=1);

namespace App\Repository\Json;

use App\Model\Order;
use App\Repository\OrderRepositoryInterface;

final class JsonOrderRepository implements OrderRepositoryInterface
{
    public function __construct(private readonly JsonStore $store)
    {
    }

    public function saveMany(array $orders): array
    {
        return $this->store->mutate(function (array $rows) use ($orders): array {
            $next = max([0, ...array_column($rows, 'id')]) + 1;
            $saved = [];
            foreach ($orders as $order) {
                $o = $order->with(['id' => $next++]);
                $rows[] = $o->toArray();
                $saved[] = $o;
            }

            return [$rows, $saved];
        });
    }

    public function find(int $id): ?Order
    {
        foreach ($this->all() as $o) {
            if ($o->id === $id) {
                return $o;
            }
        }

        return null;
    }

    public function update(Order $order): void
    {
        $this->store->mutate(function (array $rows) use ($order): array {
            foreach ($rows as $i => $row) {
                if ((int) $row['id'] === $order->id) {
                    $rows[$i] = $order->toArray();
                }
            }

            return [$rows, null];
        });
    }

    public function byBuyer(int $buyerId): array
    {
        return $this->filter(fn (Order $o) => $o->buyerId === $buyerId);
    }

    public function bySeller(int $sellerId): array
    {
        return $this->filter(fn (Order $o) => $o->sellerId === $sellerId);
    }

    public function byGroup(string $groupId): array
    {
        return $this->filter(fn (Order $o) => $o->groupId === $groupId);
    }

    /** @return list<Order> en yeni önce */
    private function filter(callable $pred): array
    {
        return array_reverse(array_values(array_filter($this->all(), $pred)));
    }

    /** @return list<Order> */
    private function all(): array
    {
        return array_map([Order::class, 'fromArray'], $this->store->read());
    }
}
