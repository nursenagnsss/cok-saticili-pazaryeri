<?php
namespace App\Repository\Contracts;

interface UserRepositoryInterface {
    public function findByEmail(string $email): ?array;
    public function findById(int $id): ?array;
    public function save(array $userData): bool;
}