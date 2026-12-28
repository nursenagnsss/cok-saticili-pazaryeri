<?php

declare(strict_types=1);

namespace App\Service;

use App\Exception\ForbiddenException;
use App\Exception\NotFoundException;
use App\Exception\ValidationException;
use App\Model\Product;
use App\Repository\CategoryRepositoryInterface;
use App\Repository\ProductRepositoryInterface;

final class ProductService
{
    public const OPTION_TYPES = ['Beden', 'Numara', 'Renk'];

    public function __construct(
        private readonly ProductRepositoryInterface $products,
        private readonly CategoryRepositoryInterface $categories
    ) {
    }

    /** FR12: fiyat ve stok sayısal ve 0'dan büyük olmalı. */
    public function create(int $sellerId, array $in): Product
    {
        [$name, $category, $price, $stock, $desc] = $this->validate($in, true);
        $image = $this->image($in);
        $options = $this->options($in['options'] ?? '');
        if ($category === 'Giyim' && $options === []) {
            throw new ValidationException(['options' => 'Giyim ürünleri için en az bir beden girin (örn. S, M, L).']);
        }

        $type = $this->optionType($in['option_type'] ?? '', $category);

        return $this->products->add(new Product(0, $sellerId, $name, $category, $price, $stock, $desc, $image, $options, $type));
    }

    /** FR04: yalnızca ürünün sahibi değiştirebilir. Güncellemede stok 0 olabilir (tükendi). */
    public function update(int $sellerId, int $productId, array $in): Product
    {
        $product = $this->owned($sellerId, $productId);
        $price = $in['price'] ?? null;
        $stock = $in['stock'] ?? null;
        $errors = [];
        if (!is_numeric($price) || (float) $price <= 0) {
            $errors['price'] = 'Fiyat 0\'dan büyük bir sayı olmalıdır.';
        }
        if (filter_var($stock, FILTER_VALIDATE_INT) === false || (int) $stock < 0) {
            $errors['stock'] = 'Stok 0 veya daha büyük bir tam sayı olmalıdır.';
        }
        if ($errors !== []) {
            throw new ValidationException($errors);
        }
        $changes = ['price' => round((float) $price, 2), 'stock' => (int) $stock];
        if (trim((string) ($in['image'] ?? '')) !== '') { // boş gelirse mevcut fotoğraf korunur
            $changes['image'] = $this->image($in);
        }
        if (array_key_exists('options', $in)) { // alan hiç gönderilmediyse mevcut seçenekler korunur
            $changes['options'] = $this->options($in['options']);
        }
        if (array_key_exists('option_type', $in)) {
            $changes['optionType'] = $this->optionType($in['option_type'], $product->category);
        }
        $updated = $product->with($changes);
        $this->products->update($updated);

        return $updated;
    }

    public function delete(int $sellerId, int $productId): void
    {
        $this->owned($sellerId, $productId);
        $this->products->delete($productId);
    }

    /** Tür boş gelirse Giyim → Beden, diğerleri → Renk olur; listede olmayan değer reddedilir. */
    private function optionType(mixed $raw, string $category): string
    {
        $type = trim((string) $raw);
        if ($type === '') {
            return $category === 'Giyim' ? 'Beden' : 'Renk';
        }
        if (!in_array($type, self::OPTION_TYPES, true)) {
            throw new ValidationException(['options' => 'Seçenek türü Beden, Numara veya Renk olmalıdır.']);
        }

        return $type;
    }

    /**
     * "S, M, L" veya ["S","M"] -> ['S','M','L']. Boşlar atılır, tekrarlar temizlenir.
     * @return list<string>
     */
    private function options(string|array $raw): array
    {
        $parts = is_array($raw) ? $raw : explode(',', $raw);
        $clean = [];
        foreach ($parts as $part) {
            $part = trim((string) $part);
            if ($part === '') {
                continue;
            }
            if (preg_match('/^[\p{L}\p{N} .\/+-]{1,20}$/u', $part) !== 1) {
                throw new ValidationException(['options' => 'Seçenekler en fazla 20 karakter olmalı; yalnızca harf, rakam ve boşluk kullanın.']);
            }
            $clean[mb_strtolower($part)] ??= $part;
        }
        if (count($clean) > 12) {
            throw new ValidationException(['options' => 'En fazla 12 seçenek girebilirsiniz.']);
        }

        return array_values($clean);
    }

    /** Fotoğraf yolunu doğrular (javascript: vb. şemalar reddedilir). */
    private function image(array $in): string
    {
        $image = trim((string) ($in['image'] ?? ''));
        if (!ImageUploader::isAllowedPath($image)) {
            throw new ValidationException(['image' => 'Geçerli bir fotoğraf adresi (http/https) girin veya dosya yükleyin.']);
        }

        return $image;
    }

    private function owned(int $sellerId, int $productId): Product
    {
        $product = $this->products->find($productId) ?? throw new NotFoundException('Ürün bulunamadı.');
        if ($product->sellerId !== $sellerId) {
            throw new ForbiddenException('Bu ürün üzerinde yetkiniz yok.');
        }

        return $product;
    }

    /** @return array{0:string,1:string,2:float,3:int,4:string} */
    private function validate(array $in, bool $stockMustBePositive): array
    {
        $errors = [];
        $name = trim((string) ($in['name'] ?? ''));
        $category = (string) ($in['category'] ?? '');
        $price = $in['price'] ?? null;
        $stock = $in['stock'] ?? null;
        if (mb_strlen($name) < 2) {
            $errors['name'] = 'Ürün adı en az 2 karakter olmalıdır.';
        }
        if (!in_array($category, $this->categories->all(), true)) {
            $errors['category'] = 'Geçerli bir kategori seçin.';
        }
        if (!is_numeric($price) || (float) $price <= 0) {
            $errors['price'] = 'Fiyat 0\'dan büyük bir sayı olmalıdır.';
        }
        if (filter_var($stock, FILTER_VALIDATE_INT) === false || (int) $stock < ($stockMustBePositive ? 1 : 0)) {
            $errors['stock'] = 'Stok 0\'dan büyük bir tam sayı olmalıdır.';
        }
        if ($errors !== []) {
            throw new ValidationException($errors);
        }

        return [$name, $category, round((float) $price, 2), (int) $stock, trim((string) ($in['description'] ?? ''))];
    }
}
