<?php
namespace App\Service\Discount;

class PercentageDiscount implements CouponStrategy {
    public function __construct(private float $percentage) {}

    public function calculateDiscount(float $total): float {
        return $total * ($this->percentage / 100);
    }
}