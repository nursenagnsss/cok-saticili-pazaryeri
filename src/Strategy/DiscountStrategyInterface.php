<?php

declare(strict_types=1);

namespace App\Strategy;

interface DiscountStrategyInterface
{
    /** Ara toplama uygulanacak indirim tutarını döndürür (0 ile ara toplam arasında). */
    public function calculate(float $subtotal): float;
}
