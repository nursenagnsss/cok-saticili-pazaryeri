<?php

declare(strict_types=1);

namespace App\Repository\Mysql;

use App\Model\Coupon;
use App\Repository\CouponRepositoryInterface;
use PDO;

final class MysqlCouponRepository implements CouponRepositoryInterface
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function findByCode(string $code): ?Coupon
    {
        $stmt = $this->pdo->prepare('SELECT id, code, type, value FROM coupons WHERE UPPER(code) = UPPER(:code)');
        $stmt->execute(['code' => $code]);
        $row = $stmt->fetch();

        return $row ? new Coupon((int) $row['id'], (string) $row['code'], (string) $row['type'], (float) $row['value']) : null;
    }

    public function add(Coupon $coupon): Coupon
    {
        $stmt = $this->pdo->prepare('INSERT INTO coupons (code, type, value) VALUES (:code, :type, :value)');
        $stmt->execute([
            'code' => strtoupper($coupon->code),
            'type' => $coupon->type,
            'value' => $coupon->value,
        ]);

        return new Coupon((int) $this->pdo->lastInsertId(), strtoupper($coupon->code), $coupon->type, $coupon->value);
    }

    public function all(): array
    {
        $stmt = $this->pdo->query('SELECT id, code, type, value FROM coupons ORDER BY id ASC');

        return array_map(
            static fn (array $r): Coupon => new Coupon((int) $r['id'], (string) $r['code'], (string) $r['type'], (float) $r['value']),
            $stmt->fetchAll()
        );
    }
}
