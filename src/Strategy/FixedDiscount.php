<?php

declare(strict_types=1);

namespace App\Strategy;

final class FixedDiscount implements DiscountStrategyInterface
{
    public function __construct(private readonly float $amount)
    {
        if ($amount <= 0) {
            throw new \InvalidArgumentException('İndirim tutarı 0\'dan büyük olmalıdır.');
        }
    }

    public function calculate(float $subtotal): float
    {
        return round(min($this->amount, max(0.0, $subtotal)), 2);
    }
}
