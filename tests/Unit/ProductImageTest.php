<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Exception\ValidationException;
use App\Model\Product;
use App\Service\ImageUploader;
use App\Service\ProductService;
use PHPUnit\Framework\TestCase;
use Tests\Fake\FakeCategoryRepository;
use Tests\Fake\FakeProductRepository;

/** Ürün fotoğrafı: yalnızca güvenli yollar/adresler kabul edilir (XSS: javascript: şeması reddedilir). */
final class ProductImageTest extends TestCase
{
    private FakeProductRepository $products;
    private ProductService $service;

    protected function setUp(): void
    {
        $this->products = new FakeProductRepository();
        $this->service = new ProductService($this->products, new FakeCategoryRepository());
    }

    public function testProductCanBeCreatedWithUploadedImagePath(): void
    {
        $p = $this->service->create(10, ['name' => 'Kulaklık', 'category' => 'Elektronik', 'price' => '100', 'stock' => '2', 'image' => '/uploads/products/abc123.jpg']);
        $this->assertSame('/uploads/products/abc123.jpg', $p->image);
    }

    public function testImageIsOptional(): void
    {
        $p = $this->service->create(10, ['name' => 'Kulaklık', 'category' => 'Elektronik', 'price' => '100', 'stock' => '2']);
        $this->assertSame('', $p->image);
    }

    public function testDangerousImageValueIsRejected(): void
    {
        foreach (['javascript:alert(1)', 'data:text/html;base64,AAAA', '/etc/passwd', '../../x.jpg'] as $bad) {
            try {
                $this->service->create(10, ['name' => 'Kulaklık', 'category' => 'Elektronik', 'price' => '100', 'stock' => '2', 'image' => $bad]);
                $this->fail("Reddedilmesi gerekirdi: $bad");
            } catch (ValidationException $e) {
                $this->assertArrayHasKey('image', $e->errors);
            }
        }
    }

    public function testUpdateKeepsExistingImageWhenNoNewOneGiven(): void
    {
        $this->products->add(new Product(0, 10, 'A', 'Giyim', 10.0, 2, '', '/uploads/products/old.png'));
        $this->service->update(10, 1, ['price' => '20', 'stock' => '3']);
        $this->assertSame('/uploads/products/old.png', $this->products->find(1)->image);
        $this->service->update(10, 1, ['price' => '20', 'stock' => '3', 'image' => 'https://example.com/a.jpg']);
        $this->assertSame('https://example.com/a.jpg', $this->products->find(1)->image);
    }

    public function testAllowedPaths(): void
    {
        $this->assertTrue(ImageUploader::isAllowedPath(''));
        $this->assertTrue(ImageUploader::isAllowedPath('https://images.unsplash.com/photo-1?w=500'));
        $this->assertTrue(ImageUploader::isAllowedPath('/assets/img/seed-1.svg'));
        $this->assertFalse(ImageUploader::isAllowedPath('ftp://x/y.jpg'));
    }
}
