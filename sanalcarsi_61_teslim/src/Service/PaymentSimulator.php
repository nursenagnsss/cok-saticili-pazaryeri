<?php

declare(strict_types=1);

namespace App\Service;

use App\Exception\ValidationException;

/** Gerçek POS yok (kapsam dışı): kart bilgisi yalnızca biçim olarak doğrulanır, ASLA saklanmaz. */
final class PaymentSimulator
{
    public function validate(array $in): void
    {
        $errors = [];
        if (mb_strlen(trim((string) ($in['address'] ?? ''))) < 10) {
            $errors['address'] = 'Teslimat adresi en az 10 karakter olmalıdır.';
        }
        if (mb_strlen(trim((string) ($in['card_name'] ?? ''))) < 3) {
            $errors['card_name'] = 'Kart üzerindeki ismi girin.';
        }
        if (!preg_match('/^\d{16}$/', preg_replace('/\s+/', '', (string) ($in['card_number'] ?? '')))) {
            $errors['card_number'] = 'Kart numarası 16 haneli olmalıdır.';
        }
        if (!preg_match('/^(0[1-9]|1[0-2])\/\d{2}$/', (string) ($in['card_exp'] ?? ''))) {
            $errors['card_exp'] = 'Son kullanma tarihi AA/YY biçiminde olmalıdır.';
        }
        if (!preg_match('/^\d{3}$/', (string) ($in['card_cvv'] ?? ''))) {
            $errors['card_cvv'] = 'CVV 3 haneli olmalıdır.';
        }
        if ($errors !== []) {
            throw new ValidationException($errors);
        }
    }
}
