# Aşama 2 Süreç Raporu ve Ekip İş Bölümü

## 1. Proje Özeti
**Çok Satıcılı Pazar Yeri (BlueMarket)** projesi, müşterilerin tek bir sepette farklı mağazalara ait ürünleri bir arada satın alabilmesini, kupon indirimlerinin Strategy Pattern ile uygulanmasını ve sipariş onaylandığında sepetin arka planda satıcı bazlı alt teslimat paketlerine bölünmesini sağlayan katmanlı bir PHP web uygulamasıdır.

## 2. Ekip Görev Dağılımı ve Git İş Akışı
Proje boyunca her ekip üyesi `main` dalından kendi görev dalını (`feature/...`) açmış, geliştirmelerini tamamladıktan sonra Pull Request (PR) oluşturmuş ve diğer ekip üyelerinin kod incelemesi (`Approve`) sonrasında değişiklikler `main` dalına birleştirilmiştir:

* **Şeyda (`feature/seyda-asama2`):** PSR-4 autoloading yapılandırması, `ProductRepositoryInterface`, `flock` destekli `JsonProductRepository`, `CheckoutService` çoklu satıcı bölme mantığı ve Strategy Pattern kupon sınıfları.
* **Nursena (`feature/nursena-arayuz-ve-ajax`):** Kurumsal mavi temalı pazaryeri arayüzü (`public/index.php`), ürün arama/satıcı/fiyat filtreleme, URL tabanlı sayfalama (`?page=1`), PRG akışı, AJAX canlı stok uç noktası (`public/api/cart-badge.php`) ve `bin/seed.php`.
* **Safiye (`feature/safiye-test-ve-rapor`):** PHPUnit 10 birim test paketi (`tests/CheckoutTest.php`), ister-kod-test izlenebilirlik matrisi (`docs/TRACEABILITY.md`), AI kullanım günlüğü (`docs/AI_LOG.md`), süreç raporu (`docs/PROCESS_REPORT.md`) ve proje kurulum kılavuzu (`README.md`).

## 3. Kurulum ve Çalıştırma
```bash
composer install
php bin/seed.php
php -S localhost:8000 -t public
./vendor/bin/phpunit
```
