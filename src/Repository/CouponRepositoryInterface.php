<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Coupon;

interface CouponRepositoryInterface
{
    public function findByCode(string $code): ?Coupon;

    public function add(Coupon $coupon): Coupon;

    /** @return list<Coupon> */
    public function all(): array;
}
