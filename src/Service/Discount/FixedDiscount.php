<?php
namespace App\Service\Discount;

class FixedDiscount implements CouponStrategy {
    public function __construct(private float $amount) {}

    public function calculateDiscount(float $total): float {
        return min($total, $this->amount);
    }
}