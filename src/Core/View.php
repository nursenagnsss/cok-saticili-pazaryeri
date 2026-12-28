<?php

declare(strict_types=1);

namespace App\Core;

final class View
{
    public function __construct(private readonly string $dir)
    {
    }

    public function render(string $template, array $data = []): string
    {
        $content = $this->capture($template, $data);

        return $this->capture('layout', [...$data, 'content' => $content]);
    }

    /** Çıktı kaçışı: kullanıcı verisi HER ZAMAN bundan geçer (XSS). */
    public function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public function money(float $value): string
    {
        return number_format($value, 2, ',', '.') . ' ₺';
    }

    private function capture(string $template, array $data): string
    {
        extract($data, EXTR_SKIP);
        ob_start();
        try {
            require $this->dir . '/' . $template . '.php';
        } catch (\Throwable $e) {
            ob_end_clean();
            throw $e;
        }

        return (string) ob_get_clean();
    }
}
