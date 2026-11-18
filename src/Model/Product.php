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
        public readonly array $soldOptions = []
    ) {
    }

    public static function fromArray(array $a): self
    {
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
            array_values(array_map('strval', (array) ($a['soldOptions'] ?? [])))
        );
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
