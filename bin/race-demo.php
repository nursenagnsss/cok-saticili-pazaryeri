<?php

declare(strict_types=1);

/**
 * Sunum için (Aşama 3 - MySQL): "SON 1 ADET" ürünü 6 ayrı PHP süreci AYNI ANDA satın almaya çalışır.
 * Beklenen: tam 1 başarı, 5 "stok yetersiz", stok 0 (SELECT ... FOR UPDATE koruması).
 * Kullanım: php bin/seed.php && php bin/race-demo.php
 */

use App\Core\Container;
use App\Exception\InsufficientStockException;
use App\Model\User;

require __DIR__ . '/../bootstrap.php';
$root = dirname(__DIR__);
$c = new Container($root);

$target = null;
foreach ($c->products->search('SON 1 ADET') as $p) {
    $target = $p;
}
if ($target === null) {
    exit("Önce 'php bin/seed.php' çalıştırın.\n");
}

if (($argv[1] ?? '') === 'worker') {
    $buyerId = (int) $argv[2];
    $wait = (int) $argv[3] - (int) (microtime(true) * 1e6);
    usleep(max(0, $wait));
    try {
        $c->checkout->checkout($buyerId, [$target->id => 1], null, [$target->id => 'Siyah (RGB)']);
        echo "alıcı {$buyerId}: BAŞARILI\n";
    } catch (InsufficientStockException) {
        echo "alıcı {$buyerId}: stok yetersiz\n";
    }
    exit;
}

// Foreign key kısıtı için 6 test alıcısını oluştur
$buyerIds = [];
$hash = password_hash('demo12345', PASSWORD_DEFAULT);
for ($i = 1; $i <= 6; $i++) {
    $email = "race{$i}@demo.com";
    $u = $c->users->findByEmail($email) ?? $c->users->add(new User(0, "Yarış Alıcı {$i}", $email, $hash, 'buyer'));
    $buyerIds[] = $u->id;
}

$start = (int) (microtime(true) * 1e6) + 400000;
$procs = [];
foreach ($buyerIds as $idx => $bid) {
    $procs[] = proc_open([PHP_BINARY, __FILE__, 'worker', (string) $bid, (string) $start], [1 => ['pipe', 'w']], $pipes[$idx + 1]);
}
foreach ($procs as $i => $p) {
    echo stream_get_contents($pipes[$i + 1][1]);
    proc_close($p);
}
$orders = array_merge(...array_map(fn ($b) => $c->orders->byBuyer($b), $buyerIds));
echo 'Son stok: ' . $c->products->find($target->id)->stock . ' | Oluşan sipariş: ' . count($orders) . "\n";
