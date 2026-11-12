<?php
namespace App\Service\Discount;

interface CouponStrategy {
    public function calculateDiscount(float $total): float;
}