<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Exception\ValidationException;
use App\Model\Product;
use App\Service\CartService;
use PHPUnit\Framework\TestCase;
use Tests\Fake\FakeProductRepository;

/** İzlenebilirlik: UC-03, FR05 */
final class CartServiceTest extends TestCase
{
    private CartService $cart;

    protected function setUp(): void
    {
        $products = new FakeProductRepository();
        $products->add(new Product(0, 10, 'Kulaklık', 'Elektronik', 100.0, 3));
        $this->cart = new CartService($products);
    }

    public function testAddingMoreThanStockIsRejected(): void
    {
        $cart = $this->cart->add([], 1, 3);
        $this->expectException(ValidationException::class);
        $this->cart->add($cart, 1, 1); // toplam 4 > stok 3
    }

    public function testQuantityZeroRemovesLine(): void
    {
        $cart = $this->cart->add([], 1, 2);
        $this->assertSame([], $this->cart->setQuantity($cart, 1, 0));
    }

    public function testNonPositiveAddQuantityIsRejected(): void
    {
        $this->expectException(ValidationException::class);
        $this->cart->add([], 1, 0);
    }

    public function testSubtotalSumsLines(): void
    {
        $lines = $this->cart->lines($this->cart->add([], 1, 2));
        $this->assertSame(200.0, $this->cart->subtotal($lines));
    }
}
