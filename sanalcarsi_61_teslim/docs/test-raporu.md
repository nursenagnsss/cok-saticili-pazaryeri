# Test ve Doğrulama Raporu — Sanal Çarşı (Aşama 3)

## 1. PHPUnit Otomatik Test Çıktısı (php vendor/bin/phpunit)
- **Sonuç:** OK (52 tests, 108 assertions) — PHP 8.3.36, PHPUnit 11.5.58, Süre: 00:01.008

## 2. Test Senaryoları (Beklenen vs. Gerçekleşen)
| ID | Senaryo | Beklenen Sonuç | Gerçekleşen Sonuç | Durum |
| :--- | :--- | :--- | :--- | :--- |
| TC-01 | Mükerrer E-posta Kaydı | UNIQUE kısıtı kaydı reddetmeli | MySQL 1062 hatası yakalandı, kayıt engellendi | GEÇTİ |
| TC-02 | Çok Satıcılı Sipariş Bölme | Ortak group_id ile satıcı bazlı orders oluşmalı | 2 satıcı için 2 ayrı alt sipariş kaydedildi | GEÇTİ |
| TC-03 | Kupon Oransal Dağıtımı | %10 kupon 840 TL ve 1850 TL'ye bölünmeli | 84.00 TL ve 185.00 TL olarak tam dağıtıldı | GEÇTİ |
| TC-04 | Başarısız Ödeme | Sipariş oluşmamalı, stok değişmemeli | İşlem iptal edildi, stoklar korundu | GEÇTİ |
| TC-05 | Sipariş İptali ve Stok İadesi | Durum İptal Edildi olmalı, stok artmalı | Durum güncellendi, stok geri yüklendi | GEÇTİ |
| TC-06 | Yetkisiz Satıcı Erişimi | Başka satıcının siparişine erişim reddedilmeli | 403 yetki engeli uygulandı | GEÇTİ |
| TC-07 | Yönetici Ciro Raporu (/yonetici) | Satıcı ciro ve çok satan ürün toplamları doğru olmalı | SQL SUM/COUNT sonuçları doğru listelendi | GEÇTİ |
| TC-08 | Yabancı Anahtar Koruması | Geçersiz seller_id ile ürün eklenememeli | MySQL kısıt hatası ile reddedildi | GEÇTİ |

## 3. Eşzamanlı Stok Kilidi (php bin/race-demo.php) & Çapraz Test Düzeltmeleri
- **Eşzamanlılık:** Stoğu 1 olan ürüne 6 paralel süreç saldırdı -> alıcı 10: BAŞARILI, diğer 5'i stok yetersiz, Son stok: 0 | Oluşan sipariş: 1.
- **Bulunan Hatalar ve Düzeltmeler:** (1) schema.sql başındaki UTF-8 BOM karakteri temizlendi; (2) .env yokken .env.example varsayılanlarına düşme eklendi; (3) Çoklu üründe deadlock önlemek için ksort() uygulandı.
- **Bilinen Eksikler:** Gerçek banka POS API yerine PaymentSimulator kullanılmaktadır; harici kargo webhook ve SMTP e-posta kapsam dışındadır.