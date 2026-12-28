<?php

declare(strict_types=1);

namespace App\Service;

use App\Exception\ValidationException;
use App\Model\User;
use App\Repository\UserRepositoryInterface;

final class AuthService
{
    public const SELF_REGISTER_ROLES = ['buyer', 'seller'];

    public function __construct(private readonly UserRepositoryInterface $users)
    {
    }

    public function register(string $name, string $email, string $password, string $role): User
    {
        $errors = [];
        $name = trim($name);
        $email = trim($email);
        if (mb_strlen($name) < 2) {
            $errors['name'] = 'Ad en az 2 karakter olmalıdır.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Geçerli bir e-posta adresi girin.';
        } elseif ($this->users->findByEmail($email) !== null) {
            $errors['email'] = 'Bu e-posta ile zaten bir hesap var.';
        }
        if (mb_strlen($password) < 8) {
            $errors['password'] = 'Parola en az 8 karakter olmalıdır.';
        }
        if (!in_array($role, self::SELF_REGISTER_ROLES, true)) {
            $errors['role'] = 'Geçersiz hesap türü.';
        }
        if ($errors !== []) {
            throw new ValidationException($errors);
        }

        return $this->users->add(new User(0, $name, $email, password_hash($password, PASSWORD_DEFAULT), $role));
    }

    public function login(string $email, string $password): User
    {
        $user = $this->users->findByEmail(trim($email));
        // Kullanıcı var/yok bilgisini sızdırmamak için tek mesaj
        if ($user === null || !password_verify($password, $user->passwordHash)) {
            throw new ValidationException(['login' => 'E-posta veya parola hatalı.']);
        }

        return $user;
    }
}
