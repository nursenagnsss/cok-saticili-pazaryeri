<?php

declare(strict_types=1);

namespace Tests\Fake;

use App\Model\Coupon;
use App\Repository\CouponRepositoryInterface;

final class FakeCouponRepository implements CouponRepositoryInterface
{
    /** @var array<string,Coupon> */
    public array $items = [];

    public function findByCode(string $code): ?Coupon
    {
        return $this->items[strtoupper($code)] ?? null;
    }

    public function add(Coupon $coupon): Coupon
    {
        $c = new Coupon(count($this->items) + 1, strtoupper($coupon->code), $coupon->type, $coupon->value);
        $this->items[$c->code] = $c;

        return $c;
    }

    public function all(): array
    {
        return array_values($this->items);
    }
}
