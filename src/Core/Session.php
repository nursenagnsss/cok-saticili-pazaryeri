<?php

declare(strict_types=1);

namespace App\Core;

use App\Model\User;

final class Session
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
            session_start();
        }
    }

    /** @return array{id:int,name:string,role:string}|null */
    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function login(User $u): void
    {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $u->id, 'name' => $u->name, 'role' => $u->role];
        $_SESSION['cart'] = [];
        $_SESSION['cart_options'] = [];
    }

    public static function logout(): void
    {
        unset($_SESSION['user'], $_SESSION['cart'], $_SESSION['cart_options']);
        session_regenerate_id(true);
    }

    public static function flash(string $type, string $message): void
    {
        $_SESSION['flash'][] = [$type, $message];
    }

    public static function pull(string $key): array
    {
        $v = $_SESSION[$key] ?? [];
        unset($_SESSION[$key]);

        return $v;
    }

    /** Doğrulama hatasında form değerlerini ve hata mesajlarını bir sonraki GET için saklar. */
    public static function remember(array $old, array $errors): void
    {
        $_SESSION['old'] = $old;
        $_SESSION['errors'] = $errors;
    }

    public static function cart(): array
    {
        return $_SESSION['cart'] ?? [];
    }

    public static function setCart(array $cart): void
    {
        $_SESSION['cart'] = $cart;
    }

    /** @return array<int,string> ürünId => seçilen beden/renk */
    public static function cartOptions(): array
    {
        return $_SESSION['cart_options'] ?? [];
    }

    public static function setCartOptions(array $options): void
    {
        $_SESSION['cart_options'] = $options;
    }

    public static function csrf(): string
    {
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(16));
    }

    public static function checkCsrf(?string $token): bool
    {
        return is_string($token) && hash_equals(self::csrf(), $token);
    }
}
