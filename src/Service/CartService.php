<?php

declare(strict_types=1);

namespace App\Service;

use App\Exception\NotFoundException;
use App\Exception\ValidationException;
use App\Repository\ProductRepositoryInterface;

/** Sepet = [ürünId => adet] dizisi (oturumda tutulur). Servis saf çalışır: diziyi alır, yenisini döndürür. */
final class CartService
{
    public function __construct(private readonly ProductRepositoryInterface $products)
    {
    }

    /** @param array<int,int> $cart */
    public function add(array $cart, int $productId, int $qty): array
    {
        if ($qty < 1) {
            throw new ValidationException(['qty' => 'Adet en az 1 olmalıdır.']);
        }

        return $this->setQuantity($cart, $productId, ($cart[$productId] ?? 0) + $qty);
    }

    /** Adet 0 veya altı ise satır sepetten çıkarılır. FR05: adet güncel stoku aşamaz. */
    public function setQuantity(array $cart, int $productId, int $qty): array
    {
        $product = $this->products->find($productId) ?? throw new NotFoundException('Ürün bulunamadı.');
        if ($qty <= 0) {
            unset($cart[$productId]);

            return $cart;
        }
        if ($qty > $product->stock) {
            throw new ValidationException(['qty' => "{$product->name} için en fazla {$product->stock} adet alınabilir."]);
        }
        $cart[$productId] = $qty;

        return $cart;
    }

    public function remove(array $cart, int $productId): array
    {
        unset($cart[$productId]);

        return $cart;
    }

    /**
     * Ürünün seçenekleri (beden/renk) varsa seçim zorunludur ve listede olmalıdır; yoksa null döner.
     * Tükenen seçenekler seçilemez.
     * @throws ValidationException
     */
    public function resolveOption(int $productId, ?string $option): ?string
    {
        $product = $this->products->find($productId) ?? throw new NotFoundException('Ürün bulunamadı.');
        if ($product->options === []) {
            return null;
        }
        if ($option === null || !in_array($option, $product->options, true)) {
            throw new ValidationException(['option' => "{$product->name} için {$product->optionLabel()} seçin."]);
        }
        if (in_array($option, $product->soldOptions, true)) {
            throw new ValidationException(['option' => "{$product->name} için seçilen '{$option}' seçeneği tükenmiştir."]);
        }

        return $option;
    }

    /**
     * @param array<int,int> $cart
     * @param array<int,string> $options ürünId => seçilen beden/renk
     * @return list<array{product:\App\Model\Product,qty:int,total:float,option:?string}>
     */
    public function lines(array $cart, array $options = []): array
    {
        $lines = [];
        foreach ($cart as $id => $qty) {
            $product = $this->products->find((int) $id);
            if ($product !== null && $qty > 0) {
                $lines[] = ['product' => $product, 'qty' => (int) $qty, 'total' => round($product->price * $qty, 2), 'option' => $options[(int) $id] ?? null];
            }
        }

        return $lines;
    }

    public function subtotal(array $lines): float
    {
        return round(array_sum(array_column($lines, 'total')), 2);
    }
}
