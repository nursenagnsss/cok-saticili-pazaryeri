<?php
declare(strict_types=1);

header('Content-Type: text/plain; charset=UTF-8');

$storagePath = __DIR__ . '/../../storage/products.json';
if (!file_exists($storagePath)) {
    echo 'Canlı Stok: Veri bekleniyor';
    exit;
}

$products = json_decode((string)file_get_contents($storagePath), true) ?: [];
$sellerStocks = [];

foreach ($products as $product) {
    $sid = (int)($product['seller_id'] ?? 1);
    $sellerStocks[$sid] = ($sellerStocks[$sid] ?? 0) + (int)($product['stock'] ?? 0);
}

ksort($sellerStocks);

$parts = [];
foreach ($sellerStocks as $sid => $totalStock) {
    $parts[] = "Mağaza #{$sid} Stok: {$totalStock}";
}

echo empty($parts) ? 'Canlı Stok: 0' : implode(' | ', $parts);
