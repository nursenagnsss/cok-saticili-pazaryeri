<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Model\Product;
use App\Service\CartService;
use App\Service\CheckoutService;
use App\Service\CouponService;
use PHPUnit\Framework\TestCase;
use Tests\Fake\FakeCouponRepository;
use Tests\Fake\FakeOrderRepository;
use Tests\Fake\FakeProductRepository;

/** Stok kalırken satın alınan seçenek (beden/renk) tükendi sayılmamalı. */
final class CheckoutOptionStockTest extends TestCase
{
    private FakeProductRepository $products;
    private CheckoutService $checkout;

    protected function setUp(): void
    {
        $this->products = new FakeProductRepository();
        $this->products->add(new Product(0, 10, 'Tişört', 'Giyim', 100.0, 5, '', '', ['S', 'M', 'L'], 'Beden'));
        $this->checkout = new CheckoutService(
            $this->products,
            new FakeOrderRepository(),
            new CartService($this->products),
            new CouponService(new FakeCouponRepository()),
            fn () => new \DateTimeImmutable('2026-01-01 12:00:00')
        );
    }

    public function testPurchasedOptionStaysAvailableWhileStockRemains(): void
    {
        $this->checkout->checkout(1, [1 => 1], null, [1 => 'S']);

        $product = $this->products->find(1);
        $this->assertSame(4, $product->stock);
        $this->assertFalse($product->isOptionSoldOut('S'), 'Stok 4 iken S bedeni tükendi görünmemeli.');
    }

    public function testSecondBuyerCanStillBuyTheSameOption(): void
    {
        $this->checkout->checkout(1, [1 => 1], null, [1 => 'S']);

        $cart = new CartService($this->products);
        $this->assertSame('S', $cart->resolveOption(1, 'S'));
    }
}