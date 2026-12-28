<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Order;

interface OrderRepositoryInterface
{
    /**
     * Alt siparişlerin tamamını tek işlemde kaydeder (hepsi ya da hiçbiri).
     *
     * @param list<Order> $orders
     * @return list<Order> id atanmış halleri
     */
    public function saveMany(array $orders): array;

    public function find(int $id): ?Order;

    public function update(Order $order): void;

    /** @return list<Order> */
    public function byBuyer(int $buyerId): array;

    /** @return list<Order> */
    public function bySeller(int $sellerId): array;

    /** @return list<Order> */
    public function byGroup(string $groupId): array;
}
