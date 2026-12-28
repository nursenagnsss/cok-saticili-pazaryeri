<?php

declare(strict_types=1);

namespace App\Model;

/** Bir satıcıya ait alt sipariş. Aynı ödemeden doğan alt siparişler groupId'yi paylaşır. */
final class Order
{
    public const PREPARING = 'Hazırlanıyor';
    public const SHIPPED = 'Kargolandı';
    public const CANCELLED = 'İptal Edildi';

    /** @param list<array{productId:int,name:string,price:float,qty:int}> $items */
    public function __construct(
        public readonly int $id,
        public readonly string $groupId,
        public readonly int $buyerId,
        public readonly int $sellerId,
        public readonly array $items,
        public readonly float $subtotal,
        public readonly float $discount,
        public readonly float $total,
        public readonly string $status,
        public readonly ?string $couponCode,
        public readonly string $createdAt
    ) {
    }

    public static function fromArray(array $a): self
    {
        return new self(
            (int) $a['id'],
            (string) $a['groupId'],
            (int) $a['buyerId'],
            (int) $a['sellerId'],
            (array) $a['items'],
            (float) $a['subtotal'],
            (float) $a['discount'],
            (float) $a['total'],
            (string) $a['status'],
            $a['couponCode'] ?? null,
            (string) $a['createdAt']
        );
    }

    public function toArray(): array
    {
        return get_object_vars($this);
    }

    public function with(array $changes): self
    {
        return self::fromArray([...$this->toArray(), ...$changes]);
    }
}
