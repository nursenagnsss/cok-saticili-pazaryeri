<?php

declare(strict_types=1);

namespace App\Service;

use App\Exception\ForbiddenException;
use App\Exception\NotFoundException;
use App\Exception\ValidationException;
use App\Model\Order;
use App\Repository\OrderRepositoryInterface;
use App\Repository\ProductRepositoryInterface;

final class OrderService
{
    public function __construct(
        private readonly OrderRepositoryInterface $orders,
        private readonly ?ProductRepositoryInterface $products = null
    ) {
    }

    /** @return list<Order> */
    public function forBuyer(int $buyerId): array
    {
        return $this->orders->byBuyer($buyerId);
    }

    /** @return list<Order> */
    public function forSeller(int $sellerId): array
    {
        return $this->orders->bySeller($sellerId);
    }

    /** Sahiplik: başkasının sipariş grubu görüntülenemez (boş sonuç = bulunamadı). */
    public function groupForBuyer(int $buyerId, string $groupId): array
    {
        $orders = array_values(array_filter($this->orders->byGroup($groupId), fn (Order $o) => $o->buyerId === $buyerId));
        if ($orders === []) {
            throw new NotFoundException('Sipariş bulunamadı.');
        }

        return $orders;
    }

    public function markShipped(int $sellerId, int $orderId): void
    {
        $order = $this->orders->find($orderId) ?? throw new NotFoundException('Sipariş bulunamadı.');
        if ($order->sellerId !== $sellerId) {
            throw new ForbiddenException('Bu sipariş mağazanıza ait değil.');
        }
        if ($order->status === Order::CANCELLED) {
            throw new ValidationException(['order' => 'İptal edilmiş sipariş kargolanamaz.']);
        }
        $this->orders->update($order->with(['status' => Order::SHIPPED]));
    }

    /** Alıcı siparişi iptal eder (yalnızca Hazırlanıyor aşamasında). */
    public function cancelByBuyer(int $buyerId, int $orderId): void
    {
        $order = $this->orders->find($orderId) ?? throw new NotFoundException('Sipariş bulunamadı.');
        if ($order->buyerId !== $buyerId) {
            throw new ForbiddenException('Bu sipariş size ait değil.');
        }
        if ($order->status === Order::CANCELLED) {
            throw new ValidationException(['order' => 'Bu sipariş zaten iptal edilmiş.']);
        }
        if ($order->status === Order::SHIPPED) {
            throw new ValidationException(['order' => 'Kargoya verilmiş sipariş iptal edilemez.']);
        }

        $this->orders->update($order->with(['status' => Order::CANCELLED]));
        $this->restoreStock($order);
    }

    /** Satıcı siparişi iptal eder ve stok iade edilir. */
    public function cancelBySeller(int $sellerId, int $orderId): void
    {
        $order = $this->orders->find($orderId) ?? throw new NotFoundException('Sipariş bulunamadı.');
        if ($order->sellerId !== $sellerId) {
            throw new ForbiddenException('Bu sipariş mağazanıza ait değil.');
        }
        if ($order->status === Order::CANCELLED) {
            throw new ValidationException(['order' => 'Bu sipariş zaten iptal edilmiş.']);
        }

        $this->orders->update($order->with(['status' => Order::CANCELLED]));
        $this->restoreStock($order);
    }

    /** İptal edilen siparişteki ürünlerin stoklarını iade eder */
    private function restoreStock(Order $order): void
    {
        if ($this->products === null) {
            return;
        }

        $quantities = [];
        foreach ($order->items as $item) {
            $pid = (int) $item['productId'];
            $quantities[$pid] = ($quantities[$pid] ?? 0) + (int) $item['qty'];
        }
        $this->products->increaseStock($quantities);

        // Stok geri döndüğünde, tükenen seçenekler listesinden çıkar (varsa)
        foreach ($order->items as $item) {
            $prod = $this->products->find((int) $item['productId']);
            if ($prod !== null && !empty($item['option']) && in_array($item['option'], $prod->soldOptions, true)) {
                $updatedSold = array_values(array_filter($prod->soldOptions, fn ($opt) => $opt !== $item['option']));
                $this->products->update($prod->with(['soldOptions' => $updatedSold]));
            }
        }
    }
}
