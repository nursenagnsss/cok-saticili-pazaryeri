<?php

declare(strict_types=1);

namespace Tests\Fake;

use App\Model\User;
use App\Repository\UserRepositoryInterface;

final class FakeUserRepository implements UserRepositoryInterface
{
    /** @var array<int,User> */
    public array $items = [];

    public function findById(int $id): ?User
    {
        return $this->items[$id] ?? null;
    }

    public function findByEmail(string $email): ?User
    {
        foreach ($this->items as $u) {
            if (strcasecmp($u->email, $email) === 0) {
                return $u;
            }
        }

        return null;
    }

    public function add(User $user): User
    {
        $u = new User(count($this->items) + 1, $user->name, $user->email, $user->passwordHash, $user->role);
        $this->items[$u->id] = $u;

        return $u;
    }

    public function byRole(string $role): array
    {
        return array_values(array_filter($this->items, fn ($u) => $u->role === $role));
    }
}
