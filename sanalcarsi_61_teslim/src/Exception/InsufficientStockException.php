<?php

declare(strict_types=1);

namespace App\Exception;

final class InsufficientStockException extends \RuntimeException
{
    public function __construct(public readonly string $productName)
    {
        parent::__construct("Stok yetersiz: {$productName}");
    }
}
