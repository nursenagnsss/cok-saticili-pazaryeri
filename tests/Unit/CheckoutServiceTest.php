<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Exception\InsufficientStockException;
use App\Exception\ValidationException;
use App\Model\Coupon;
use App\Model\Order;
use App\Model\Product;
use App\Service\CartService;
use App\Service\CheckoutService;
use App\Service\CouponService;
use PHPUnit\Framework\TestCase;
use Tests\Fake\FakeCouponRepository;
use Tests\Fake\FakeOrderRepository;
use Tests\Fake\FakeProductRepository;

/** İzlenebilirlik: UC-04, FR05-FR10, FR06, NFR02 (bkz. docs/izlenebilirlik.md) */
final class CheckoutServiceTest extends TestCase
{
    private FakeProductRepository $products;
    private FakeOrderRepository $orders;
    private FakeCouponRepository $couponRepo;
    private CheckoutService $checkout;

    protected function setUp(): void
    {
        $this->products = new FakeProductRepository();
        $this->orders = new FakeOrderRepository();
        $this->couponRepo = new FakeCouponRepository();
        // Ürün 1,2: satıcı 10 | Ürün 3: satıcı 20 (son 1 adet)
        $this->products->add(new Product(0, 10, 'Ürün 1', 'Elektronik', 100.0, 5));
        $this->products->add(new Product(0, 10, 'Ürün 2', 'Elektronik', 50.0, 5));
        $this->products->add(new Product(0, 20, 'Ürün 3', 'Giyim', 250.0, 1));
        $this->couponRepo->add(new Coupon(0, 'YUZDE10', 'percent', 10));
        $this->couponRepo->add(new Coupon(0, 'BUYUK500', 'fixed', 500));
        $this->checkout = new CheckoutService(
            $this->products,
            $this->orders,
            new CartService($this->products),
            new CouponService($this->couponRepo),
            fn () => new \DateTimeImmutable('2026-01-01 12:00:00') // sabit saat: test tekrarlanabilir
        );
    }

    public function testCartIsSplitIntoOneSubOrderPerSeller(): void // FR09
    {
        $orders = $this->checkout->checkout(1, [1 => 2, 2 => 1, 3 => 1]);

        $this->assertCount(2, $orders);
        $this->assertSame(10, $orders[0]->sellerId);
        $this->assertSame(250.0, $orders[0]->subtotal);
        $this->assertSame(20, $orders[1]->sellerId);
        $this->assertSame($orders[0]->groupId, $orders[1]->groupId);
        $this->assertSame('2026-01-01 12:00:00', $orders[0]->createdAt);
    }

    public function testStockIsDecreasedAfterSuccessfulCheckout(): void // FR10
    {
        $this->checkout->checkout(1, [1 => 2, 3 => 1]);

        $this->assertSame(3, $this->products->find(1)->stock);
        $this->assertSame(0, $this->products->find(3)->stock);
    }

    public function testInsufficientStockRollsBackEverything(): void // FR07, FR08, NFR02
    {
        $this->products->update($this->products->find(3)->with(['stock' => 0]));

        try {
            $this->checkout->checkout(1, [1 => 2, 3 => 1]);
            $this->fail('InsufficientStockException bekleniyordu');
        } catch (InsufficientStockException $e) {
            $this->assertSame('Ürün 3', $e->productName);
        }

        $this->assertSame(5, $this->products->find(1)->stock, 'Ürün 1 stoku değişmemeli (hepsi ya da hiçbiri)');
        $this->assertCount(0, $this->orders->items);
    }

    public function testLastItemCanBeBoughtByOnlyOneBuyer(): void // çekirdek: son 1 ürün yarışı
    {
        $first = $this->checkout->checkout(1, [3 => 1]);
        $this->assertCount(1, $first);

        $this->expectException(InsufficientStockException::class);
        try {
            $this->checkout->checkout(2, [3 => 1]);
        } finally {
            $this->assertSame(0, $this->products->find(3)->stock, 'Stok asla eksiye düşmemeli');
            $this->assertCount(1, $this->orders->items);
        }
    }

    public function testEmptyCartIsRejected(): void
    {
        $this->expectException(ValidationException::class);
        $this->checkout->checkout(1, []);
    }

    public function testPercentageCouponIsApplied(): void // FR06
    {
        $orders = $this->checkout->checkout(1, [1 => 2], 'yuzde10'); // 200 TL, %10

        $this->assertSame(20.0, $orders[0]->discount);
        $this->assertSame(180.0, $orders[0]->total);
        $this->assertSame('YUZDE10', $orders[0]->couponCode);
    }

    public function testDiscountIsSplitProportionallyAndSumsExactly(): void
    {
        $orders = $this->checkout->checkout(1, [1 => 1, 3 => 1], 'YUZDE10'); // 100 + 250 = 350 -> 35 TL

        $this->assertSame(35.0, array_sum(array_map(fn (Order $o) => $o->discount, $orders)));
        $this->assertSame(10.0, $orders[0]->discount);
        $this->assertSame(25.0, $orders[1]->discount);
    }

    public function testFixedCouponNeverExceedsCartTotal(): void // sınır durumu
    {
        $orders = $this->checkout->checkout(1, [2 => 1], 'BUYUK500'); // sepet 50 TL, kupon 500 TL

        $this->assertSame(50.0, $orders[0]->discount);
        $this->assertSame(0.0, $orders[0]->total);
    }

    public function testInvalidCouponIsRejectedBeforeAnyStockChange(): void
    {
        try {
            $this->checkout->checkout(1, [1 => 2], 'YOKBOYLEKOD');
            $this->fail('ValidationException bekleniyordu');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('coupon', $e->errors);
        }

        $this->assertSame(5, $this->products->find(1)->stock);
    }

    public function testStockIsRestoredWhenOrderCannotBeSaved(): void // telafi işlemi
    {
        $this->orders->failOnSave = true;

        try {
            $this->checkout->checkout(1, [1 => 2]);
            $this->fail('Hata bekleniyordu');
        } catch (\RuntimeException) {
        }

        $this->assertSame(5, $this->products->find(1)->stock);
    }
}
