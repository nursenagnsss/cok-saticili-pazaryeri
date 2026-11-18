<?php

declare(strict_types=1);

namespace App\Repository\Json;

use App\Model\User;
use App\Repository\UserRepositoryInterface;

final class JsonUserRepository implements UserRepositoryInterface
{
    public function __construct(private readonly JsonStore $store)
    {
    }

    public function findById(int $id): ?User
    {
        foreach ($this->all() as $u) {
            if ($u->id === $id) {
                return $u;
            }
        }

        return null;
    }

    public function findByEmail(string $email): ?User
    {
        foreach ($this->all() as $u) {
            if (strcasecmp($u->email, $email) === 0) {
                return $u;
            }
        }

        return null;
    }

    public function add(User $user): User
    {
        return $this->store->mutate(function (array $rows) use ($user): array {
            $new = User::fromArray([...$user->toArray(), 'id' => max([0, ...array_column($rows, 'id')]) + 1]);
            $rows[] = $new->toArray();

            return [$rows, $new];
        });
    }

    public function byRole(string $role): array
    {
        return array_values(array_filter($this->all(), fn (User $u) => $u->role === $role));
    }

    /** @return list<User> */
    private function all(): array
    {
        return array_map([User::class, 'fromArray'], $this->store->read());
    }
}
