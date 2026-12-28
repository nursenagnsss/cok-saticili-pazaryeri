<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Exception\ValidationException;
use App\Service\CartService;
use App\Service\ProductService;
use PHPUnit\Framework\TestCase;
use Tests\Fake\FakeCategoryRepository;
use Tests\Fake\FakeProductRepository;

/** Beden (Giyim) ve renk (diğer kategoriler) seçenekleri. */
final class ProductOptionsTest extends TestCase
{
    private FakeProductRepository $products;
    private ProductService $service;
    private CartService $cart;

    protected function setUp(): void
    {
        $this->products = new FakeProductRepository();
        $this->service = new ProductService($this->products, new FakeCategoryRepository());
        $this->cart = new CartService($this->products);
    }

    public function testOptionsAreParsedAndDeduplicated(): void
    {
        $p = $this->service->create(10, ['name' => 'Tişört', 'category' => 'Giyim', 'price' => '50', 'stock' => '5', 'options' => ' S, M ,m, L,, ']);
        $this->assertSame(['S', 'M', 'L'], $p->options);
        $this->assertSame('Beden', $p->optionLabel());
    }

    public function testClothingRequiresSizesButOtherCategoriesDoNot(): void
    {
        $p = $this->service->create(10, ['name' => 'Kulaklık', 'category' => 'Elektronik', 'price' => '50', 'stock' => '5']);
        $this->assertSame([], $p->options);
        $this->assertSame('Renk', $p->optionLabel());

        $this->expectException(ValidationException::class);
        $this->service->create(10, ['name' => 'Tişört', 'category' => 'Giyim', 'price' => '50', 'stock' => '5']);
    }

    public function testInvalidOptionIsRejected(): void
    {
        $this->expectException(ValidationException::class);
        $this->service->create(10, ['name' => 'Kulaklık', 'category' => 'Elektronik', 'price' => '50', 'stock' => '5', 'options' => '<script>']);
    }

    public function testCartRequiresValidOptionWhenProductHasOptions(): void
    {
        $p = $this->service->create(10, ['name' => 'Tişört', 'category' => 'Giyim', 'price' => '50', 'stock' => '5', 'options' => 'S, M']);
        $this->assertSame('M', $this->cart->resolveOption($p->id, 'M'));
        foreach ([null, '', 'XXL'] as $bad) {
            try {
                $this->cart->resolveOption($p->id, $bad);
                $this->fail('Geçersiz seçenek reddedilmeliydi');
            } catch (ValidationException $e) {
                $this->assertArrayHasKey('option', $e->errors);
            }
        }
    }

    public function testProductWithoutOptionsNeedsNoSelection(): void
    {
        $p = $this->service->create(10, ['name' => 'Kulaklık', 'category' => 'Elektronik', 'price' => '50', 'stock' => '5']);
        $this->assertNull($this->cart->resolveOption($p->id, null));
    }

    public function testUpdateChangesOrKeepsOptions(): void
    {
        $p = $this->service->create(10, ['name' => 'Tişört', 'category' => 'Giyim', 'price' => '50', 'stock' => '5', 'options' => 'S']);
        $this->service->update(10, $p->id, ['price' => '50', 'stock' => '5']);
        $this->assertSame(['S'], $this->products->find($p->id)->options);
        $this->service->update(10, $p->id, ['price' => '50', 'stock' => '5', 'options' => 'S, M, L']);
        $this->assertSame(['S', 'M', 'L'], $this->products->find($p->id)->options);
    }

    public function testOptionTypeDefaultsFromCategoryAndAllowsShoeNumbers(): void
    {
        $shirt = $this->service->create(10, ['name' => 'Tişört', 'category' => 'Giyim', 'price' => '50', 'stock' => '5', 'options' => 'S']);
        $watch = $this->service->create(10, ['name' => 'Saat', 'category' => 'Elektronik', 'price' => '50', 'stock' => '5', 'options' => 'Siyah']);
        $shoe = $this->service->create(10, ['name' => 'Ayakkabı', 'category' => 'Giyim', 'price' => '50', 'stock' => '5', 'options' => '40, 41', 'option_type' => 'Numara']);
        $this->assertSame('Beden', $shirt->optionLabel());
        $this->assertSame('Renk', $watch->optionLabel());
        $this->assertSame('Numara', $shoe->optionLabel());
        $this->assertSame(['40', '41'], $shoe->options);
    }

    public function testUnknownOptionTypeIsRejected(): void
    {
        $this->expectException(ValidationException::class);
        $this->service->create(10, ['name' => 'Ayakkabı', 'category' => 'Giyim', 'price' => '50', 'stock' => '5', 'options' => '40', 'option_type' => 'Hack']);
    }

    public function testSoldOutOptionCannotBeSelected(): void
    {
        $p = $this->products->add(new \App\Model\Product(0, 10, 'Klavye', 'Elektronik', 100.0, 1, '', '', ['Siyah', 'Beyaz'], 'Renk', ['Beyaz']));
        $this->assertSame(['Beyaz'], $p->getSoldOutOptions());
        $this->assertTrue($p->isOptionSoldOut('Beyaz'));
        $this->assertFalse($p->isOptionSoldOut('Siyah'));
        $this->assertSame('Siyah', $this->cart->resolveOption($p->id, 'Siyah'));

        $this->expectException(ValidationException::class);
        $this->cart->resolveOption($p->id, 'Beyaz');
    }

}
