<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Exception\InsufficientStockException;
use App\Exception\StorageException;
use App\Model\Product;
use App\Repository\Json\JsonProductRepository;
use App\Repository\Json\JsonStore;
use PHPUnit\Framework\TestCase;

/** Gerçek JSON deposu (geçici klasörde): atomik yazma, bozuk dosya, hepsi-ya-da-hiçbiri stok düşümü. */
final class JsonStorageTest extends TestCase
{
    private string $dir;
    private JsonProductRepository $repo;

    protected function setUp(): void
    {
        $this->dir = sys_get_temp_dir() . '/pazaryeri_' . bin2hex(random_bytes(4));
        mkdir($this->dir);
        $this->repo = new JsonProductRepository(new JsonStore($this->dir . '/products.json'));
        $this->repo->add(new Product(0, 1, 'A', 'Giyim', 10.0, 2));
        $this->repo->add(new Product(0, 1, 'B', 'Giyim', 10.0, 1));
    }

    protected function tearDown(): void
    {
        array_map('unlink', glob($this->dir . '/*') ?: []);
        rmdir($this->dir);
    }

    public function testFailedDecrementLeavesFileUntouched(): void
    {
        try {
            $this->repo->decrementStock([1 => 2, 2 => 5]); // A yeterli, B yetersiz
            $this->fail('InsufficientStockException bekleniyordu');
        } catch (InsufficientStockException) {
        }

        $this->assertSame(2, $this->repo->find(1)->stock);
        $this->assertSame(1, $this->repo->find(2)->stock);
    }

    public function testSuccessfulDecrementIsPersistedAndLeavesNoTempFiles(): void
    {
        $this->repo->decrementStock([1 => 2, 2 => 1]);

        $this->assertSame(0, $this->repo->find(1)->stock);
        $this->assertSame([], glob($this->dir . '/*.tmp'));
    }

    public function testCorruptJsonFileRaisesStorageException(): void
    {
        file_put_contents($this->dir . '/products.json', '{bozuk');
        $this->expectException(StorageException::class);
        $this->repo->find(1);
    }
}
