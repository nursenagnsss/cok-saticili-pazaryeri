# Sanal Çarşı — Çok Satıcılı E-Ticaret Pazaryeri (Aşama 3: MySQL / PDO)

Alıcı (`buyer`), satıcı (`seller`) ve yönetici (`admin`) rollerine sahip; çok satıcılı sepet bölme, kupon dağıtımı, yönetici ciro raporları ve `SELECT ... FOR UPDATE` eşzamanlı stok kilidi sunan PHP 8.3 + MySQL web uygulamasıdır.

## 1. Ortam ve Sürümler
- **PHP:** 8.2 / 8.3+ (`pdo_mysql`, `mbstring`, `openssl`, `fileinfo`)
- **Veritabanı:** MySQL 8.0+ / MariaDB 10.6+ (InnoDB, `utf8mb4`)
- **Test:** PHPUnit 11.x (`vendor/bin/phpunit`)

## 2. Kurulum ve Çalıştırma
1. **Bağımlılıklar:** `vendor/` hazırdır (gerekirse `composer install`).
2. **Veritabanı Ayarı:** `.env.example` dosyasını `.env` olarak kopyalayıp DB ayarlarını girin (`cp .env.example .env`).
3. **Veritabanı Kurulumu (Çalıştırma Sırası):**
   - Otomatik: `php bin/seed.php`
   - Manuel SQL sırası: 1) `database/schema.sql` (veya `database/migrations/001..003`) -> 2) `database/seed.sql`
4. **Başlatma:** `php -S localhost:8000 -t public public/index.php` (veya Windows'ta `BASLAT.bat` çift tıkla) -> `http://localhost:8000`

## 3. Örnek Hesaplar (Ortak Parola: `demo12345`)
- **Alıcı:** `alici@demo.com` (Sepet, kupon, sipariş, iptal)
- **Satıcı 1:** `satici1@demo.com` (Ürün/stok ve sipariş durumu yönetimi)
- **Satıcı 2:** `satici2@demo.com` (Ürün/stok ve sipariş durumu yönetimi)
- **Yönetici:** `admin@demo.com` (Kategori, kupon ve `/yonetici` satış/ciro raporları)

## 4. Testler
- **PHPUnit (52 Test):** `php vendor/bin/phpunit`
- **Eşzamanlılık Testi:** `php bin/seed.php && php bin/race-demo.php`