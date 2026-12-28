<?php

declare(strict_types=1);

namespace App\Service;

use App\Exception\ValidationException;
use App\Model\Coupon;
use App\Repository\CouponRepositoryInterface;
use App\Strategy\DiscountStrategyInterface;
use App\Strategy\FixedDiscount;
use App\Strategy\PercentageDiscount;

final class CouponService
{
    public function __construct(private readonly CouponRepositoryInterface $coupons)
    {
    }

    public function strategyFor(Coupon $coupon): DiscountStrategyInterface
    {
        return match ($coupon->type) {
            'percent' => new PercentageDiscount($coupon->value),
            'fixed' => new FixedDiscount($coupon->value),
            default => throw new \InvalidArgumentException("Bilinmeyen kupon türü: {$coupon->type}"),
        };
    }

    /** Kupon boşsa 0; geçersizse ValidationException. */
    public function discountFor(?string $code, float $subtotal): float
    {
        $code = trim((string) $code);
        if ($code === '') {
            return 0.0;
        }
        $coupon = $this->coupons->findByCode($code)
            ?? throw new ValidationException(['coupon' => 'Geçersiz kupon kodu.']);

        return $this->strategyFor($coupon)->calculate($subtotal);
    }

    public function create(string $code, string $type, float $value): Coupon
    {
        $code = strtoupper(trim($code));
        $errors = [];
        if (!preg_match('/^[A-Z0-9]{3,20}$/', $code)) {
            $errors['code'] = 'Kod 3-20 karakter, yalnızca harf ve rakam olmalıdır.';
        } elseif ($this->coupons->findByCode($code) !== null) {
            $errors['code'] = 'Bu kupon kodu zaten var.';
        }
        if (!in_array($type, ['percent', 'fixed'], true)) {
            $errors['type'] = 'Kupon türü geçersiz.';
        } elseif ($type === 'percent' && ($value <= 0 || $value > 100)) {
            $errors['value'] = 'Yüzde değeri 1-100 arasında olmalıdır.';
        } elseif ($type === 'fixed' && $value <= 0) {
            $errors['value'] = 'Tutar 0\'dan büyük olmalıdır.';
        }
        if ($errors !== []) {
            throw new ValidationException($errors);
        }

        return $this->coupons->add(new Coupon(0, $code, $type, $value));
    }
}
