<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Exception\ForbiddenException;
use App\Exception\ValidationException;
use App\Model\Order;
use App\Model\Product;
use App\Service\OrderService;
use App\Service\ProductService;
use PHPUnit\Framework\TestCase;
use Tests\Fake\FakeCategoryRepository;
use Tests\Fake\FakeOrderRepository;
use Tests\Fake\FakeProductRepository;

/** İzlenebilirlik: UC-05, FR04, FR12 (yetkisiz erişim: id değiştirerek başkasının verisine erişilemez) */
final class OwnershipTest extends TestCase
{
    private FakeProductRepository $products;
    private ProductService $service;

    protected function setUp(): void
    {
        $this->products = new FakeProductRepository();
        $this->service = new ProductService($this->products, new FakeCategoryRepository());
        $this->products->add(new Product(0, 10, 'Ahmet Ürünü', 'Elektronik', 100.0, 5));
    }

    public function testSellerCannotUpdateOrDeleteAnotherSellersProduct(): void // FR04
    {
        foreach ([
            fn () => $this->service->update(99, 1, ['price' => 1, 'stock' => 1]),
            fn () => $this->service->delete(99, 1),
        ] as $attempt) {
            try {
                $attempt();
                $this->fail('ForbiddenException bekleniyordu');
            } catch (ForbiddenException) {
                $this->addToAssertionCount(1);
            }
        }
        $this->assertSame(100.0, $this->products->find(1)->price);
    }

    public function testOwnerCanUpdateStockToZero(): void
    {
        $this->service->update(10, 1, ['price' => '120.50', 'stock' => '0']);
        $this->assertSame(0, $this->products->find(1)->stock);
        $this->assertSame(120.5, $this->products->find(1)->price);
    }

    public function testCreateRequiresPositivePriceAndStock(): void // FR12
    {
        foreach ([['0', '5'], ['-3', '5'], ['abc', '5'], ['10', '0'], ['10', '2.5']] as [$price, $stock]) {
            try {
                $this->service->create(10, ['name' => 'Yeni', 'category' => 'Giyim', 'price' => $price, 'stock' => $stock]);
                $this->fail("price=$price stock=$stock reddedilmeliydi");
            } catch (ValidationException) {
                $this->addToAssertionCount(1);
            }
        }
        $this->assertCount(1, $this->products->items);
    }

    public function testSellerCanShipOnlyOwnOrders(): void
    {
        $orders = new FakeOrderRepository();
        $saved = $orders->saveMany([new Order(0, 'S1', 1, 10, [], 10.0, 0.0, 10.0, Order::PREPARING, null, 'x')]);
        $service = new OrderService($orders);

        try {
            $service->markShipped(99, $saved[0]->id);
            $this->fail('ForbiddenException bekleniyordu');
        } catch (ForbiddenException) {
        }
        $this->assertSame(Order::PREPARING, $orders->find($saved[0]->id)->status);

        $service->markShipped(10, $saved[0]->id);
        $this->assertSame(Order::SHIPPED, $orders->find($saved[0]->id)->status);
    }

    public function testBuyerCannotViewAnotherBuyersOrderGroup(): void
    {
        $orders = new FakeOrderRepository();
        $orders->saveMany([new Order(0, 'S1', 1, 10, [], 10.0, 0.0, 10.0, Order::PREPARING, null, 'x')]);

        $this->expectException(\App\Exception\NotFoundException::class);
        (new OrderService($orders))->groupForBuyer(2, 'S1');
    }
}
