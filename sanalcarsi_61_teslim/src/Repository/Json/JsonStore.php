<?php

declare(strict_types=1);

namespace App\Repository\Json;

use App\Exception\StorageException;

/**
 * Tek bir JSON dosyasına güvenli erişim.
 * - Okuma-değiştirme-yazma işlemi ayrı bir .lock dosyası üzerinde flock(LOCK_EX) ile serileşir.
 *   (Asıl dosya rename ile yer değiştirdiği için kilit asıl dosyaya konmaz.)
 * - Yazma önce geçici dosyaya yapılır, sonra rename() ile atomik olarak değiştirilir.
 * - Callback istisna fırlatırsa hiçbir şey yazılmaz (geri alma).
 */
final class JsonStore
{
    public function __construct(private readonly string $path)
    {
    }

    /** @return list<array<string,mixed>> */
    public function read(): array
    {
        return $this->decode($this->path);
    }

    /**
     * @param callable(array):array{0:array,1:mixed} $fn eski veriyi alır, [yeniVeri, sonuç] döndürür
     */
    public function mutate(callable $fn): mixed
    {
        $lock = @fopen($this->path . '.lock', 'c');
        if ($lock === false || !flock($lock, LOCK_EX)) {
            throw new StorageException('Veri dosyası kilitlenemedi.');
        }
        try {
            [$new, $result] = $fn($this->decode($this->path));
            $tmp = $this->path . '.' . bin2hex(random_bytes(4)) . '.tmp';
            $json = json_encode($new, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
            if (file_put_contents($tmp, $json) === false || !rename($tmp, $this->path)) {
                @unlink($tmp);
                throw new StorageException('Veri dosyasına yazılamadı.');
            }

            return $result;
        } finally {
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }

    private function decode(string $path): array
    {
        if (!is_file($path)) {
            return [];
        }
        $raw = file_get_contents($path);
        if ($raw === false) {
            throw new StorageException('Veri dosyası okunamadı.');
        }
        if (trim($raw) === '') {
            return [];
        }
        try {
            $data = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new StorageException('Veri dosyası bozuk: ' . basename($path), 0, $e);
        }

        return is_array($data) ? $data : [];
    }
}
