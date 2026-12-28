<?php

declare(strict_types=1);

namespace App\Model;

final class Coupon
{
    public function __construct(
        public readonly int $id,
        public readonly string $code,
        public readonly string $type,
        public readonly float $value
    ) {
    }

    public static function fromArray(array $a): self
    {
        return new self((int) $a['id'], (string) $a['code'], (string) $a['type'], (float) $a['value']);
    }

    public function toArray(): array
    {
        return get_object_vars($this);
    }
}
