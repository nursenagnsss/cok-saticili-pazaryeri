<?php

declare(strict_types=1);

// Veritabanı şemasını ve başlangıç verisini yükler. Kullanım: php bin/seed.php

use App\Core\{Container, Database};
use App\Model\{Coupon, Product, User};

require __DIR__ . '/../bootstrap.php';

$root = dirname(__DIR__);
$pdoInit = new PDO('mysql:host=127.0.0.1;port=3306;charset=utf8mb4', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$pdoInit->exec("CREATE DATABASE IF NOT EXISTS `sanalcarsi` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$pdo = Database::connect($root);

$schemaSql = file_get_contents($root . '/database/schema.sql');
if ($schemaSql === false) {
    exit("database/schema.sql okunamadı.\n");
}
$pdo->exec($schemaSql);

$c = new Container($root);

foreach (['Elektronik', 'Giyim', 'Kozmetik', 'Spor'] as $cat) {
    $c->categories->add($cat);
}
$hash = password_hash('demo12345', PASSWORD_DEFAULT);
$admin = $c->users->add(new User(0, 'Yönetici', 'admin@demo.com', $hash, 'admin'));
$ahmet = $c->users->add(new User(0, "Ahmet'in Mağazası", 'satici1@demo.com', $hash, 'seller'));
$tek = $c->users->add(new User(0, 'Teknolojik Ev', 'satici2@demo.com', $hash, 'seller'));
$alici1 = $c->users->add(new User(0, 'Demo Alıcı', 'alici@demo.com', $hash, 'buyer'));
$alici2 = $c->users->add(new User(0, 'İkinci Alıcı', 'alici2@demo.com', $hash, 'buyer'));

$rows = [
    [$ahmet, 'Adidas Handball Spezial Bordo Ayakkabı', 'Spor', 3499.99, 10, '/uploads/products/ayakkabi.jpg', 'Klasik tasarım, bordo süet ve mavi şerit detaylı ikonik spor ayakkabı. Renk: Bordo - Mavi.', ['38', '39', '40', '41', '42', '43', '44'], 'Numara', []],
    [$ahmet, 'Uzun Kollu Siyah Tişört', 'Giyim', 420.00, 25, '/uploads/products/tisort.jpg', 'Şık ve rahat kesim günlük siyah kadın tişört. %100 pamuklu kumaş. Renk: Siyah.', ['XS', 'S', 'M', 'L', 'XL'], 'Beden', []],
    [$ahmet, 'Kaydırmaz Profesyonel Yoga Matı', 'Spor', 350.00, 40, '/uploads/products/yoga-mati.webp', 'Evde ve spor salonunda pilates, yoga ve fitness için uygun kaydırmaz mavi mat.', ['Mavi', 'Mor', 'Siyah'], 'Renk', []],
    [$ahmet, 'Nemlendirici Krem', 'Kozmetik', 1220.00, 15, '/uploads/products/45ce513a3f49e300c15c554b.jpg', 'Cildi derinlemesine nemlendiren ve besleyen günlük bakım kremi.', [], '', []],
    [$tek, 'Kablosuz Kulak İçi Kulaklık', 'Elektronik', 1850.00, 20, '/uploads/products/kulaklik.jpg', 'Yüksek ses kalitesi ve aktif gürültü engelleme özellikli beyaz kablosuz kulaklık.', ['Beyaz', 'Siyah'], 'Renk', []],
    [$tek, 'Akıllı Saat', 'Elektronik', 27000.00, 5, '/uploads/products/263ba1335703bc2d0925155e.jpg', 'Gelişmiş sağlık ve spor takibi özellikli akıllı saat.', ['Siyah', 'Gümüş'], 'Renk', []],
    [$tek, 'Kablolu Dijital Göstergeli Powerbank', 'Elektronik', 890.00, 35, '/uploads/products/powerbank.jpg', 'Hızlı şarj destekli, dahili kablolu ve LED dijital göstergeli taşınabilir şarj cihazı.', ['Açık Mavi', 'Siyah', 'Beyaz'], 'Renk', []],
    [$tek, 'RGB Işıklı Mekanik Oyuncu Klavyesi (SON 1 ADET)', 'Elektronik', 950.00, 1, '/uploads/products/klavye.jpg', 'Bilek destekli, çok renkli aydınlatmalı mekanik hisli oyuncu klavyesi.', ['Siyah (RGB)', 'Beyaz (RGB)'], 'Renk', ['Beyaz (RGB)']],
    [$tek, 'Gürültü Önleyici Bluetooth Kulak Üstü Kulaklık (TÜKENDİ)', 'Elektronik', 2499.00, 0, '/uploads/products/kulaklik.jpg', 'Yüksek çözünürlüklü Hi-Res ses kalitesi, hibrit aktif gürültü engelleme (ANC) ve 40 saate varan pil ömrü sunan kablosuz kulak üstü kulaklık.', ['Siyah', 'Gümüş Gri', 'Gece Mavisi'], 'Renk', ['Siyah', 'Gümüş Gri', 'Gece Mavisi']],
];

$createdProducts = [];
foreach ($rows as $row) {
    $product = new Product(0, $row[0]->id, $row[1], $row[2], (float) $row[3], (int) $row[4], (string) $row[6], (string) $row[5], (array) $row[7], (string) $row[8], (array) $row[9]);
    $createdProducts[] = $c->products->add($product);
}

$c->coupons->add(new Coupon(0, 'HOSGELDIN10', 'percent', 10));
$c->coupons->add(new Coupon(0, 'INDIRIM50', 'fixed', 50));

// Rapor ekranının dolu görünmesi için 1 adet örnek çok satıcılı tamamlanmış sipariş
$c->checkout->checkout($alici1->id, [$createdProducts[1]->id => 2, $createdProducts[4]->id => 1], 'HOSGELDIN10', [$createdProducts[1]->id => 'M', $createdProducts[4]->id => 'Beyaz']);

echo "MySQL Seed tamam. Giriş: alici@demo.com | satici1@demo.com | satici2@demo.com | admin@demo.com  (parola: demo12345)\n";
