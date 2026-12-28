<?php

declare(strict_types=1);

namespace App\Repository\Mysql;

use App\Exception\InsufficientStockException;
use App\Model\Product;
use App\Repository\ProductRepositoryInterface;
use PDO;

final class MysqlProductRepository implements ProductRepositoryInterface
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function find(int $id): ?Product
    {
        $stmt = $this->pdo->prepare('SELECT * FROM products WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ? $this->hydrate($row) : null;
    }

    public function search(?string $query = null, ?string $category = null): array
    {
        $sql = 'SELECT * FROM products WHERE 1=1';
        $params = [];
        if ($query !== null && $query !== '') {
            $sql .= ' AND name LIKE :q';
            $params['q'] = '%' . $query . '%';
        }
        if ($category !== null && $category !== '') {
            $sql .= ' AND category = :cat';
            $params['cat'] = $category;
        }
        $sql .= ' ORDER BY id ASC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return array_map([$this, 'hydrate'], $stmt->fetchAll());
    }

    public function bySeller(int $sellerId): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM products WHERE seller_id = :sid ORDER BY id ASC');
        $stmt->execute(['sid' => $sellerId]);

        return array_map([$this, 'hydrate'], $stmt->fetchAll());
    }

    public function add(Product $product): Product
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO products (seller_id, name, category, price, stock, description, image, options_json, option_type, sold_options_json, option_images_json)
             VALUES (:seller_id, :name, :category, :price, :stock, :description, :image, :options_json, :option_type, :sold_options_json, :option_images_json)'
        );
        $stmt->execute([
            'seller_id' => $product->sellerId,
            'name' => $product->name,
            'category' => $product->category,
            'price' => $product->price,
            'stock' => $product->stock,
            'description' => $product->description,
            'image' => $product->image,
            'options_json' => json_encode($product->options, JSON_UNESCAPED_UNICODE),
            'option_type' => $product->optionType,
            'sold_options_json' => json_encode($product->soldOptions, JSON_UNESCAPED_UNICODE),
            'option_images_json' => json_encode($product->optionImages, JSON_UNESCAPED_UNICODE),
        ]);

        return $product->with(['id' => (int) $this->pdo->lastInsertId()]);
    }

    public function update(Product $product): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE products
             SET name = :name, category = :category, price = :price, stock = :stock, description = :description,
                 image = :image, options_json = :options_json, option_type = :option_type,
                 sold_options_json = :sold_options_json, option_images_json = :option_images_json
             WHERE id = :id'
        );
        $stmt->execute([
            'id' => $product->id,
            'name' => $product->name,
            'category' => $product->category,
            'price' => $product->price,
            'stock' => $product->stock,
            'description' => $product->description,
            'image' => $product->image,
            'options_json' => json_encode($product->options, JSON_UNESCAPED_UNICODE),
            'option_type' => $product->optionType,
            'sold_options_json' => json_encode($product->soldOptions, JSON_UNESCAPED_UNICODE),
            'option_images_json' => json_encode($product->optionImages, JSON_UNESCAPED_UNICODE),
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM products WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    /**
     * ÇEKİRDEK (Aşama 3): Transaction + SELECT ... FOR UPDATE satır kilitleme.
     * Deadlock önlemek için ürün ID'leri artan sırada kilitlenir.
     */
    public function decrementStock(array $quantities): void
    {
        if ($quantities === []) {
            return;
        }
        ksort($quantities, SORT_NUMERIC);
        $ids = array_keys($quantities);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));

        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare("SELECT id, name, stock FROM products WHERE id IN ({$placeholders}) ORDER BY id ASC FOR UPDATE");
            $stmt->execute($ids);
            $locked = [];
            foreach ($stmt->fetchAll() as $row) {
                $locked[(int) $row['id']] = $row;
            }

            foreach ($quantities as $id => $qty) {
                if (!isset($locked[$id])) {
                    throw new InsufficientStockException('Bilinmeyen ürün');
                }
                if ((int) $locked[$id]['stock'] < $qty) {
                    throw new InsufficientStockException((string) $locked[$id]['name']);
                }
            }

            $upd = $this->pdo->prepare('UPDATE products SET stock = stock - :qty WHERE id = :id');
            foreach ($quantities as $id => $qty) {
                $upd->execute(['qty' => $qty, 'id' => $id]);
            }

            $this->pdo->commit();
        } catch (\Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function increaseStock(array $quantities): void
    {
        if ($quantities === []) {
            return;
        }
        $this->pdo->beginTransaction();
        try {
            $upd = $this->pdo->prepare('UPDATE products SET stock = stock + :qty WHERE id = :id');
            foreach ($quantities as $id => $qty) {
                $upd->execute(['qty' => $qty, 'id' => $id]);
            }
            $this->pdo->commit();
        } catch (\Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    private function hydrate(array $row): Product
    {
        $options = json_decode((string) ($row['options_json'] ?? '[]'), true);
        $soldOptions = json_decode((string) ($row['sold_options_json'] ?? '[]'), true);
        $optionImages = json_decode((string) ($row['option_images_json'] ?? '{}'), true);

        return new Product(
            (int) $row['id'],
            (int) $row['seller_id'],
            (string) $row['name'],
            (string) $row['category'],
            (float) $row['price'],
            (int) $row['stock'],
            (string) ($row['description'] ?? ''),
            (string) ($row['image'] ?? ''),
            is_array($options) ? array_values(array_map('strval', $options)) : [],
            (string) ($row['option_type'] ?? ''),
            is_array($soldOptions) ? array_values(array_map('strval', $soldOptions)) : [],
            is_array($optionImages) ? $optionImages : []
        );
    }
}
