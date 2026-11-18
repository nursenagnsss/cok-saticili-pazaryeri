<?php

declare(strict_types=1);

/**
 * Sunum için: "SON 1 ADET" ürünü 6 ayrı PHP süreci AYNI ANDA satın almaya çalışır.
 * Beklenen: tam 1 başarı, 5 "stok yetersiz", stok 0 (asla eksi değil).
 * Kullanım: php bin/seed.php && php bin/race-demo.php
 */

use App\Core\Container;
use App\Exception\InsufficientStockException;

require __DIR__ . '/../bootstrap.php';
$c = new Container(__DIR__ . '/../storage');
$target = null;
foreach ($c->products->search('SON 1 ADET') as $p) {
    $target = $p;
}
if ($target === null) {
    exit("Önce 'php bin/seed.php' çalıştırın.\n");
}

if (($argv[1] ?? '') === 'worker') {
    $wait = (int) $argv[3] - (int) (microtime(true) * 1e6); // ortak başlangıç anı
    usleep(max(0, $wait));
    try {
        $c->checkout->checkout((int) $argv[2], [$target->id => 1]);
        echo "alıcı {$argv[2]}: BAŞARILI\n";
    } catch (InsufficientStockException) {
        echo "alıcı {$argv[2]}: stok yetersiz\n";
    }
    exit;
}

$start = (int) (microtime(true) * 1e6) + 400000;
$procs = [];
for ($i = 1; $i <= 6; $i++) {
    $procs[] = proc_open([PHP_BINARY, __FILE__, 'worker', (string) (100 + $i), (string) $start], [1 => ['pipe', 'w']], $pipes[$i]);
}
foreach ($procs as $i => $p) {
    echo stream_get_contents($pipes[$i + 1][1]);
    proc_close($p);
}
$orders = array_merge(...array_map(fn ($b) => $c->orders->byBuyer($b), range(101, 106)));
echo 'Son stok: ' . $c->products->find($target->id)->stock . ' | Oluşan sipariş: ' . count($orders) . "\n";
