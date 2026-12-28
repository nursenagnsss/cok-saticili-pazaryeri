<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\User;

interface UserRepositoryInterface
{
    public function findById(int $id): ?User;

    public function findByEmail(string $email): ?User;

    /** id'si 0 olan taslağı kaydeder, id atanmış halini döndürür. */
    public function add(User $user): User;

    /** @return list<User> */
    public function byRole(string $role): array;
}
