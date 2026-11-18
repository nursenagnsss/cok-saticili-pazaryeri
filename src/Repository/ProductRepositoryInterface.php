<?php

declare(strict_types=1);

namespace App\Repository;

use App\Exception\InsufficientStockException;
use App\Model\Product;

interface ProductRepositoryInterface
{
    public function find(int $id): ?Product;

    /** @return list<Product> */
    public function search(?string $query = null, ?string $category = null): array;

    /** @return list<Product> */
    public function bySeller(int $sellerId): array;

    public function add(Product $product): Product;

    public function update(Product $product): void;

    public function delete(int $id): void;

    /**
     * ÇEKİRDEK: Tüm ürünlerin stokunu TEK ATOMİK işlemde düşer (hepsi ya da hiçbiri).
     * JSON'da dosya kilidi, MySQL'de "SELECT ... FOR UPDATE" + transaction karşılığıdır.
     *
     * @param array<int,int> $quantities ürünId => adet
     * @throws InsufficientStockException
     */
    public function decrementStock(array $quantities): void;

    /** Telafi işlemi: sipariş kaydı başarısız olursa düşülen stoku geri verir. */
    public function increaseStock(array $quantities): void;
}
