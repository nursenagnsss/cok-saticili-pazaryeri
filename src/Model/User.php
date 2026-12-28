<?php

declare(strict_types=1);

namespace App\Model;

final class User
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly string $email,
        public readonly string $passwordHash,
        public readonly string $role
    ) {
    }

    public static function fromArray(array $a): self
    {
        return new self((int) $a['id'], (string) $a['name'], (string) $a['email'], (string) $a['passwordHash'], (string) $a['role']);
    }

    public function toArray(): array
    {
        return get_object_vars($this);
    }
}
