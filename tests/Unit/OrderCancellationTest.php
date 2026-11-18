<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Exception\ForbiddenException;
use App\Exception\ValidationException;
use App\Model\Order;
use App\Model\Product;
use App\Service\OrderService;
use PHPUnit\Framework\TestCase;
use Tests\Fake\FakeOrderRepository;
use Tests\Fake\FakeProductRepository;

final class OrderCancellationTest extends TestCase
{
    private FakeOrderRepository $orders;
    private FakeProductRepository $products;
    private OrderService $service;

    protected function setUp(): void
    {
        $this->orders = new FakeOrderRepository();
        $this->products = new FakeProductRepository();
        $this->service = new OrderService($this->orders, $this->products);
    }

    public function testBuyerCanCancelPreparingOrderAndStockIsRestored(): void
    {
        $p = $this->products->add(new Product(0, 20, 'Tişört', 'Giyim', 100.0, 5));
        $o = $this->orders->saveMany([new Order(0, 'G1', 10, 20, [['productId' => $p->id, 'name' => 'Tişört', 'price' => 100.0, 'qty' => 2, 'option' => 'M']], 200.0, 0.0, 200.0, Order::PREPARING, null, '2026-11-18 12:00:00')])[0];

        $this->service->cancelByBuyer(10, $o->id);

        $this->assertSame(Order::CANCELLED, $this->orders->find($o->id)->status);
        $this->assertSame(7, $this->products->find($p->id)->stock); // 5 + 2 = 7
    }

    public function testSellerCanCancelOrderAndStockIsRestored(): void
    {
        $p = $this->products->add(new Product(0, 20, 'Ayakkabı', 'Spor', 500.0, 2));
        $o = $this->orders->saveMany([new Order(0, 'G2', 10, 20, [['productId' => $p->id, 'name' => 'Ayakkabı', 'price' => 500.0, 'qty' => 1, 'option' => '42']], 500.0, 0.0, 500.0, Order::PREPARING, null, '2026-11-18 12:00:00')])[0];

        $this->service->cancelBySeller(20, $o->id);

        $this->assertSame(Order::CANCELLED, $this->orders->find($o->id)->status);
        $this->assertSame(3, $this->products->find($p->id)->stock);
    }

    public function testBuyerCannotCancelShippedOrder(): void
    {
        $o = $this->orders->saveMany([new Order(0, 'G3', 10, 20, [], 100.0, 0.0, 100.0, Order::SHIPPED, null, '2026-11-18 12:00:00')])[0];

        $this->expectException(ValidationException::class);
        $this->service->cancelByBuyer(10, $o->id);
    }

    public function testAnotherBuyerCannotCancelOrder(): void
    {
        $o = $this->orders->saveMany([new Order(0, 'G4', 10, 20, [], 100.0, 0.0, 100.0, Order::PREPARING, null, '2026-11-18 12:00:00')])[0];

        $this->expectException(ForbiddenException::class);
        $this->service->cancelByBuyer(99, $o->id);
    }
}
