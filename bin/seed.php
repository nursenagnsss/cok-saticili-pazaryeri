<?php
declare(strict_types=1);

$storageDir = __DIR__ . '/../storage';
if (!is_dir($storageDir)) {
    mkdir($storageDir, 0777, true);
}

$products = [
    ['id' => 101, 'seller_id' => 1, 'name' => 'Kablosuz Kulaklık', 'price' => 450.0, 'stock' => 15],
    ['id' => 102, 'seller_id' => 2, 'name' => 'Mekanik Klavye', 'price' => 1200.0, 'stock' => 5],
    ['id' => 103, 'seller_id' => 1, 'name' => 'Oyuncu Mouse', 'price' => 350.0, 'stock' => 12],
    ['id' => 104, 'seller_id' => 3, 'name' => '27 İnç IPS Monitör', 'price' => 4800.0, 'stock' => 4],
    ['id' => 105, 'seller_id' => 2, 'name' => 'Laptop Sırt Çantası', 'price' => 620.0, 'stock' => 9],
    ['id' => 106, 'seller_id' => 3, 'name' => 'Akıllı Saat Pro', 'price' => 2100.0, 'stock' => 7],
];

$users = [
    ['id' => 1, 'name' => 'Ahmet Yılmaz', 'role' => 'customer'],
    ['id' => 2, 'name' => 'TeknoMağaza', 'role' => 'seller'],
];

file_put_contents($storageDir . '/products.json', json_encode($products, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
file_put_contents($storageDir . '/users.json', json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo "Seed işlemi tamamlandı! Örnek veriler storage/ klasörüne yazıldı.\n";
