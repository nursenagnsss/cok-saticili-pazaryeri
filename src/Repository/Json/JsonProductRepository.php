<?php
namespace App\Repository\Json;

use App\Repository\Contracts\ProductRepositoryInterface;

class JsonProductRepository implements ProductRepositoryInterface {
    private string $filePath;

    public function __construct(string $filePath = __DIR__ . '/../../../storage/products.json') {
        $this->filePath = $filePath;
    }

    public function all(): array {
        if (!file_exists($this->filePath)) return [];
        $fp = fopen($this->filePath, 'r');
        if (flock($fp, LOCK_SH)) {
            $content = stream_get_contents($fp);
            flock($fp, LOCK_UN);
            fclose($fp);
            return json_decode($content, true) ?? [];
        }
        fclose($fp);
        return [];
    }

    public function findById(int $id): ?array {
        foreach ($this->all() as $product) {
            if ($product['id'] === $id) return $product;
        }
        return null;
    }

    public function updateStock(int $productId, int $newStock): bool {
        $products = $this->all();
        $updated = false;

        foreach ($products as &$product) {
            if ($product['id'] === $productId) {
                $product['stock'] = $newStock;
                $updated = true;
                break;
            }
        }

        if ($updated) {
            // Güvenli Dosya Yazımı: Atomic Write & flock kullanımı
            $tempFile = tempnam(dirname($this->filePath), 'tmp_prod_');
            $fp = fopen($tempFile, 'w');
            if (flock($fp, LOCK_EX)) {
                fwrite($fp, json_encode($products, JSON_PRETTY_PRINT));
                fflush($fp);
                flock($fp, LOCK_UN);
                fclose($fp);
                rename($tempFile, $this->filePath);
                return true;
            }
            fclose($fp);
            @unlink($tempFile);
        }

        return false;
    }
}