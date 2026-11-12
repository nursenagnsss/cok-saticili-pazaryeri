<?php
namespace App\Repository\Contracts;

interface ProductRepositoryInterface {
    public function findById(int $id): ?array;
    public function all(): array;
    public function updateStock(int $productId, int $newStock): bool;
}