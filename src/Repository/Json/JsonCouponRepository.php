<?php

declare(strict_types=1);

namespace App\Repository\Json;

use App\Model\Coupon;
use App\Repository\CouponRepositoryInterface;

final class JsonCouponRepository implements CouponRepositoryInterface
{
    public function __construct(private readonly JsonStore $store)
    {
    }

    public function findByCode(string $code): ?Coupon
    {
        foreach ($this->all() as $c) {
            if (strcasecmp($c->code, $code) === 0) {
                return $c;
            }
        }

        return null;
    }

    public function add(Coupon $coupon): Coupon
    {
        return $this->store->mutate(function (array $rows) use ($coupon): array {
            $new = Coupon::fromArray([...$coupon->toArray(), 'id' => max([0, ...array_column($rows, 'id')]) + 1]);
            $rows[] = $new->toArray();

            return [$rows, $new];
        });
    }

    public function all(): array
    {
        return array_map([Coupon::class, 'fromArray'], $this->store->read());
    }
}
