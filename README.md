# BlueMarket — Çok Satıcılı Pazar Yeri (Aşama 2)

Farklı mağazalara ait ürünlerin tek sepette toplanabildiği, indirim kuponlarının **Strategy Pattern** ile hesaplandığı ve sipariş onayında sepetin otomatik olarak **satıcı bazlı alt siparişlere** bölündüğü katmanlı PHP web uygulaması.

## Mimari ve Öne Çıkan Özellikler
- **PSR-4 Autoloading (`App\`):** `src/Repository` ve `src/Service` katmanları ile sunum katmanı (`public/`) ayrıştırılmıştır.
- **Repository Pattern & Dosya Kilitleme:** `JsonProductRepository`, `flock()` mekanizması ile veri tutarlılığını korur.
- **Strategy Pattern Kupon Sistemi:** `INDIRIM10` (%10 yüzdelik) ve `SABIT50` (50 TL sabit) kupon stratejileri desteklenir.
- **Kapsamlı Pazaryeri Arayüzü (`public/index.php`):** Ürün arama, mağaza filtresi, min-max fiyat aralığı, stok filtresi, sıralama ve URL korumalı sayfalama (`?page=1`).
- **PRG & AJAX Kısmi Yenileme:** Form gönderimlerinde Post-Redirect-Get akışı ve `public/api/cart-badge.php` üzerinden canlı stok güncellemesi.

## Kurulum ve Yerel Çalıştırma
```bash
# 1. Bağımlılıkları ve PHPUnit paketlerini kurun
composer install

# 2. Örnek ürün ve kullanıcı verilerini oluşturun
php bin/seed.php

# 3. Yerel web sunucusunu başlatın (Tarayıcı: http://localhost:8000/index.php?page=1)
php -S localhost:8000 -t public

# 4. Birim testlerini çalıştırın
./vendor/bin/phpunit
```
