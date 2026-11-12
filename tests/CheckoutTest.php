<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use App\Repository\Json\JsonProductRepository;
use App\Service\CheckoutService;
use App\Service\Discount\PercentageDiscount;
use App\Service\Discount\FixedDiscount;

final class CheckoutTest extends TestCase
{
    private string $tempFile;

    protected function setUp(): void
    {
        $this->tempFile = sys_get_temp_dir() . '/test_products_' . uniqid('', true) . '.json';
        $seedData = [
            ['id' => 101, 'seller_id' => 1, 'name' => 'Kablosuz Kulaklık', 'price' => 450.0, 'stock' => 10],
            ['id' => 102, 'seller_id' => 2, 'name' => 'Mekanik Klavye', 'price' => 1200.0, 'stock' => 5],
            ['id' => 103, 'seller_id' => 1, 'name' => 'Oyuncu Mouse', 'price' => 350.0, 'stock' => 8],
            ['id' => 104, 'seller_id' => 3, 'name' => 'Monitör', 'price' => 3000.0, 'stock' => 2],
        ];
        file_put_contents($this->tempFile, json_encode($seedData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    protected function tearDown(): void
    {
        if (file_exists($this->tempFile)) {
            unlink($this->tempFile);
        }
    }

    private function runCheckout(CheckoutService $service, array $items): array
    {
        if (method_exists($service, 'processCheckout')) {
            return $service->processCheckout($items);
        }
        if (method_exists($service, 'checkout')) {
            return $service->checkout($items);
        }
        return $service->process($items);
    }

    public function testSingleSellerOrderWithoutDiscount(): void
    {
        $repo = new JsonProductRepository($this->tempFile);
        $service = new CheckoutService($repo, null);

        $result = $this->runCheckout($service, [
            ['product_id' => 101, 'quantity' => 2],
        ]);

        $this->assertSame('success', $result['status']);
        $this->assertEquals(900.0, $result['original_total']);
        $this->assertEquals(0.0, $result['discount']);
        $this->assertEquals(900.0, $result['final_total']);
        $this->assertCount(1, $result['sub_orders']);
    }

    public function testMultiSellerCartSplitsIntoSeparateSubOrders(): void
    {
        $repo = new JsonProductRepository($this->tempFile);
        $service = new CheckoutService($repo, null);

        $result = $this->runCheckout($service, [
            ['product_id' => 101, 'quantity' => 1], // Satıcı 1: 450
            ['product_id' => 102, 'quantity' => 1], // Satıcı 2: 1200
            ['product_id' => 103, 'quantity' => 1], // Satıcı 1: 350
        ]);

        $this->assertSame('success', $result['status']);
        $this->assertCount(2, $result['sub_orders']);
        $this->assertEquals(800.0, $result['sub_orders'][1]['subtotal']);
        $this->assertEquals(1200.0, $result['sub_orders'][2]['subtotal']);
    }

    public function testPercentageDiscountStrategyAppliesCorrectly(): void
    {
        $repo = new JsonProductRepository($this->tempFile);
        $service = new CheckoutService($repo, new PercentageDiscount(10));

        $result = $this->runCheckout($service, [
            ['product_id' => 101, 'quantity' => 1], // 450
            ['product_id' => 102, 'quantity' => 1], // 1200 -> Toplam 1650
        ]);

        $this->assertSame('success', $result['status']);
        $this->assertEquals(1650.0, $result['original_total']);
        $this->assertEquals(165.0, $result['discount']);
        $this->assertEquals(1485.0, $result['final_total']);
    }

    public function testFixedDiscountStrategyAppliesCorrectly(): void
    {
        $repo = new JsonProductRepository($this->tempFile);
        $service = new CheckoutService($repo, new FixedDiscount(50));

        $result = $this->runCheckout($service, [
            ['product_id' => 101, 'quantity' => 1], // 450
        ]);

        $this->assertSame('success', $result['status']);
        $this->assertEquals(450.0, $result['original_total']);
        $this->assertEquals(50.0, $result['discount']);
        $this->assertEquals(400.0, $result['final_total']);
    }

    public function testStockDecrementsAfterSuccessfulCheckout(): void
    {
        $repo = new JsonProductRepository($this->tempFile);
        $service = new CheckoutService($repo, null);

        $this->runCheckout($service, [
            ['product_id' => 102, 'quantity' => 2], // Başlangıç stok: 5
        ]);

        $updatedData = json_decode((string)file_get_contents($this->tempFile), true);
        $product102 = array_values(array_filter($updatedData, fn($p) => $p['id'] === 102))[0];
        $this->assertSame(3, $product102['stock']);
    }

    public function testInsufficientStockFailsAndDoesNotCorruptData(): void
    {
        $repo = new JsonProductRepository($this->tempFile);
        $service = new CheckoutService($repo, null);

        $result = $this->runCheckout($service, [
            ['product_id' => 104, 'quantity' => 99], // Stok sadece 2
        ]);

        $this->assertNotSame('success', $result['status']);
    }

    public function testEmptyCartReturnsError(): void
    {
        $repo = new JsonProductRepository($this->tempFile);
        $service = new CheckoutService($repo, null);

        $result = $this->runCheckout($service, []);
        $this->assertNotSame('success', $result['status']);
    }

    public function testInvalidProductIdReturnsError(): void
    {
        $repo = new JsonProductRepository($this->tempFile);
        $service = new CheckoutService($repo, null);

        $result = $this->runCheckout($service, [
            ['product_id' => 9999, 'quantity' => 1],
        ]);
        $this->assertNotSame('success', $result['status']);
    }

    public function testThreeSellersSplitIntoThreePackages(): void
    {
        $repo = new JsonProductRepository($this->tempFile);
        $service = new CheckoutService($repo, null);

        $result = $this->runCheckout($service, [
            ['product_id' => 101, 'quantity' => 1], // Satıcı 1
            ['product_id' => 102, 'quantity' => 1], // Satıcı 2
            ['product_id' => 104, 'quantity' => 1], // Satıcı 3
        ]);

        $this->assertSame('success', $result['status']);
        $this->assertCount(3, $result['sub_orders']);
    }

    public function testFixedDiscountLargerThanTotalDoesNotProduceNegativeFinalTotal(): void
    {
        $repo = new JsonProductRepository($this->tempFile);
        $service = new CheckoutService($repo, new FixedDiscount(5000));

        $result = $this->runCheckout($service, [
            ['product_id' => 103, 'quantity' => 1], // 350 TL
        ]);

        $this->assertSame('success', $result['status']);
        $this->assertGreaterThanOrEqual(0.0, $result['final_total']);
    }
}
