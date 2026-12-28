<?php

declare(strict_types=1);

namespace App\Service;

use App\Exception\InsufficientStockException;
use App\Exception\ValidationException;
use App\Model\Order;
use App\Repository\OrderRepositoryInterface;
use App\Repository\ProductRepositoryInterface;

/**
 * ÇEKİRDEK PROBLEM (UC-04): eşzamanlı stok kilitleme + sepetin satıcılara göre alt siparişlere bölünmesi.
 */
final class CheckoutService
{
    private readonly \Closure $clock;

    public function __construct(
        private readonly ProductRepositoryInterface $products,
        private readonly OrderRepositoryInterface $orders,
        private readonly CartService $cart,
        private readonly CouponService $coupons,
        ?callable $clock = null
    ) {
        $this->clock = $clock !== null ? \Closure::fromCallable($clock) : fn () => new \DateTimeImmutable();
    }

    /**
     * @param array<int,int> $cart
     * @return list<Order> satıcı başına bir alt sipariş
     * @throws ValidationException boş sepet / geçersiz kupon
     * @throws InsufficientStockException stok yetersiz (hiçbir stok düşülmez, hiçbir sipariş yazılmaz)
     */
    public function checkout(int $buyerId, array $cart, ?string $couponCode = null, array $options = []): array
    {
        $lines = $this->cart->lines($cart, $options);
        if ($lines === []) {
            throw new ValidationException(['cart' => 'Sepetiniz boş.']);
        }
        $subtotal = $this->cart->subtotal($lines);
        $discount = min($this->coupons->discountFor($couponCode, $subtotal), $subtotal); // kupon HATALIYSA stok'a dokunmadan çık

        $bySeller = [];
        $quantities = [];
        foreach ($lines as $line) {
            $bySeller[$line['product']->sellerId][] = $line;
            $quantities[$line['product']->id] = $line['qty'];
        }

        $this->products->decrementStock($quantities); // atomik; yetersizse InsufficientStockException

        // Tükenen seçenekleri (örn. son 1 adet klavyenin satın alınan rengini) kaydet
        foreach ($lines as $line) {
            $prod = $this->products->find($line['product']->id);
            if ($prod !== null && $prod->stock <= 0) {
                $opt = $line['option'] ?? ($prod->options[0] ?? null);
                if ($opt !== null) {
                    $newSold = array_values(array_unique([...$prod->soldOptions, $opt]));
                    if ($newSold !== $prod->soldOptions) {
                        $this->products->update($prod->with(['soldOptions' => $newSold]));
                    }
                }
            }
        }

        try {
            return $this->orders->saveMany($this->buildOrders($buyerId, $bySeller, $subtotal, $discount, $couponCode));
        } catch (\Throwable $e) {
            $this->products->increaseStock($quantities); // telafi: sipariş yazılamadıysa stok geri verilir
            throw $e;
        }
    }

    /** @return list<Order> */
    private function buildOrders(int $buyerId, array $bySeller, float $subtotal, float $discount, ?string $code): array
    {
        $groupId = 'S' . bin2hex(random_bytes(6));
        $now = ($this->clock)()->format('Y-m-d H:i:s');
        $orders = [];
        $allocated = 0.0;
        $last = array_key_last($bySeller);
        foreach ($bySeller as $sellerId => $lines) {
            $sellerSubtotal = round(array_sum(array_column($lines, 'total')), 2);
            // İndirim satıcılara ara toplam oranında dağıtılır; yuvarlama farkı son siparişe yazılır.
            $share = $sellerId === $last ? round($discount - $allocated, 2) : round($discount * $sellerSubtotal / $subtotal, 2);
            $allocated += $share;
            $items = array_map(fn ($l) => [
                'productId' => $l['product']->id,
                'name' => $l['product']->name,
                'price' => $l['product']->price,
                'qty' => $l['qty'],
                'option' => $l['option'],
            ], $lines);
            $orders[] = new Order(0, $groupId, $buyerId, (int) $sellerId, $items, $sellerSubtotal, $share,
                round($sellerSubtotal - $share, 2), Order::PREPARING, $discount > 0 ? strtoupper(trim((string) $code)) : null, $now);
        }

        return $orders;
    }
}
