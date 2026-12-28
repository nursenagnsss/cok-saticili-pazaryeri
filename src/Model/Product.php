<?php

declare(strict_types=1);

namespace App\Model;

final class Product
{
    public function __construct(
        public readonly int $id,
        public readonly int $sellerId,
        public readonly string $name,
        public readonly string $category,
        public readonly float $price,
        public readonly int $stock,
        public readonly string $description = '',
        public readonly string $image = '',
        /** @var list<string> Giyim için bedenler, diğer kategoriler için renkler */
        public readonly array $options = [],
        /** Seçenek türü: Beden, Numara veya Renk (boşsa kategoriden türetilir) */
        public readonly string $optionType = '',
        /** @var list<string> Tükenen seçenekler / renkler */
        public readonly array $soldOptions = [],
        /** @var array<string, string> Seçenek adına göre görsel yolları */
        public readonly array $optionImages = []
    ) {
    }

    public static function fromArray(array $a): self
    {
        $optionImages = [];
        foreach ((array) ($a['optionImages'] ?? []) as $k => $v) {
            $key = trim((string) $k);
            $val = trim((string) $v);
            if ($key !== '' && $val !== '') {
                $optionImages[$key] = $val;
            }
        }

        return new self(
            (int) $a['id'],
            (int) $a['sellerId'],
            (string) $a['name'],
            (string) $a['category'],
            (float) $a['price'],
            (int) $a['stock'],
            (string) ($a['description'] ?? ''),
            (string) ($a['image'] ?? ''),
            array_values(array_map('strval', (array) ($a['options'] ?? []))),
            (string) ($a['optionType'] ?? ''),
            array_values(array_map('strval', (array) ($a['soldOptions'] ?? []))),
            $optionImages
        );
    }

    public function imageForOption(?string $option): string
    {
        if ($option !== null && isset($this->optionImages[$option]) && $this->optionImages[$option] !== '') {
            return $this->optionImages[$option];
        }

        return $this->image;
    }

    /** Renk seçeneği adından görsel önizleme için HEX rengi üretir (bilinmeyen adlar için null). */
    public static function colorHex(string $label): ?string
    {
        static $map = [
            'siyah' => '#1e2022',
            'beyaz' => '#ffffff',
            'mavi' => '#2563eb',
            'açık mavi' => '#60a5fa',
            'gece mavisi' => '#1e3a5f',
            'lacivert' => '#1e3a8a',
            'mor' => '#7c3aed',
            'bordo' => '#7f1d1d',
            'kırmızı' => '#dc2626',
            'yeşil' => '#16a34a',
            'sarı' => '#eab308',
            'turuncu' => '#f97316',
            'pembe' => '#ec4899',
            'gri' => '#6b7280',
            'gümüş' => '#c0c5ce',
            'gümüş gri' => '#c0c5ce',
            'kahverengi' => '#78350f',
            'bej' => '#d6c7b2',
        ];
        $clean = trim(preg_replace('/\s*\([^)]*\)/', '', mb_strtolower($label)) ?? '');

        return $map[$clean] ?? null;
    }

    /** Seçenek türünün adı: Beden / Numara / Renk. Tür seçilmediyse Giyim → Beden, diğerleri → Renk. */
    public function optionLabel(): string
    {
        if ($this->optionType !== '') {
            return $this->optionType;
        }

        return $this->category === 'Giyim' ? 'Beden' : 'Renk';
    }

    /** Belirli bir seçeneğin tükenip tükenmediği */
    public function isOptionSoldOut(string $option): bool
    {
        return in_array($option, $this->soldOptions, true) || ($this->stock <= 0 && count($this->options) <= 1);
    }

    /** @return list<string> */
    public function getSoldOutOptions(): array
    {
        if ($this->stock <= 0 && $this->soldOptions === [] && $this->options !== []) {
            return $this->options;
        }

        return $this->soldOptions;
    }

    public function toArray(): array
    {
        return get_object_vars($this);
    }

    public function with(array $changes): self
    {
        return self::fromArray([...$this->toArray(), ...$changes]);
    }
}
