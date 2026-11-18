<?php

declare(strict_types=1);

namespace App\Strategy;

final class PercentageDiscount implements DiscountStrategyInterface
{
    public function __construct(private readonly float $percent)
    {
        if ($percent <= 0 || $percent > 100) {
            throw new \InvalidArgumentException('Yüzde 0 ile 100 arasında olmalıdır.');
        }
    }

    public function calculate(float $subtotal): float
    {
        return round(max(0.0, $subtotal) * $this->percent / 100, 2);
    }
}
