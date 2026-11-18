# Yapay Zekâ Günlüğü

> **ÖNEMLİ:** Bu dosya ödevin kuralı gereği SİZİN kendi kullanımınızı anlatmalıdır. Aşağıdaki kayıtlar bu prototip hazırlanırken gerçekten yaşanan durumlardan taslaktır; **kendi sözcüklerinizle yeniden yazın, kendi kontrollerinizi ekleyin** ve her kaydı kimin yazdığını belirtin.

| # | Tarih | Kim | Hangi iş için yardım alındı | Öneriyi nasıl kontrol ettik | Neyi değiştirdik / reddettik |
|---|---|---|---|---|---|
| 1 | _tarih_ | _üye_ | Aşama 1 tasarımından PHP iskeleti (router/controller/service/repository/view) | `php -l`, PHPUnit, tarayıcıda elle deneme | Katman kurallarına (tasarım tablosu) uyduğunu kontrol ettik |
| 2 | _tarih_ | _üye_ | Stok yarışı: JSON'da `flock` + geçici dosya + `rename` | `bin/race-demo.php`: 6 eşzamanlı süreç, 1 başarı, stok 0 | Kilidi asıl dosyaya değil `.lock` dosyasına koyduk |
| 3 (**YZ yanıldı**) | _tarih_ | _üye_ | Satıcı ürün tablosu | Tarayıcıda "Güncelle" butonunu denedik | Yapay zekâ `<tr>` içine doğrudan `<form>` koymuştu; geçersiz HTML olduğundan alanlar gönderilmiyordu. Formu ayırıp alanlara `form="..."` özniteliği verdik |
| 4 (**YZ yanıldı**) | _tarih_ | _üye_ | Yarış demosunun sonuç satırı | Çıktıyı JSON dosyasıyla karşılaştırdık | Sipariş sayısını dizi `+` operatörüyle birleştirmişti; aynı anahtarlar çakıştığı için sayı yanlış çıkabilirdi. `array_merge` kullandık |
| 5 (**YZ yanıldı**) | _tarih_ | _üye_ | Kupon indirim hesaplama (`FixedDiscount`) | Birim test (`DiscountStrategyTest`) yazdık | YZ, sabit indirimde `$subtotal - $discount` yazmıştı; sepet kupondan küçük olunca tutar eksiye düşüyordu. `max(0.0, ...)` sınırını ekledik |
| 6 (**YZ yanıldı**) | _tarih_ | _üye_ | Satıcı ürün güncelleme / silme yetkilendirmesi | Farklı satıcı kimlikleriyle cURL testi yaptık | YZ ürünün satıcıya ait olup olmadığını denetlemiyordu (IDOR açığı). `owned($sellerId, $productId)` kontrolüyle `ForbiddenException` fırlattırdık |

## Reddedilen / değiştirilen öneriler

1. **Doğrudan `file_put_contents` ve `LOCK_EX` Kullanımı (Stok Yarış Durumu - Race Condition):**
   - **YZ Önerisi:** JSON dosyalarını kaydederken `file_get_contents` ile okuyup ardından `file_put_contents($path, $json, LOCK_EX)` ile doğrudan dosyaya yazmayı önerdi.
   - **Neden reddedildi / değiştirildi:** Okuma ile yazma arasında dosya kilidi olmadığı için, iki eşzamanlı HTTP isteği aynı anda eski stok verisini okuyabiliyor ve araya girip birbirinin verisini ezebiliyordu (klasik race condition). Bu öneri reddedildi. Yerine `JsonStore::mutate` içinde kritik bölgenin tamamını kapsayan ayrı bir `.lock` dosyası üzerinden `flock(LOCK_EX)` kilidi alındı; veri önce geçici bir dosyaya (`.tmp`) yazılıp ardından atomik `rename` ile kalıcı hale getirildi.

2. **Sabit Kupon İndiriminde Negatif Sepet Tutarı Riski (`FixedDiscount`):**
   - **YZ Önerisi:** Kupon indirimini hesaplarken sepet ara toplamından indirim tutarını doğrudan çıkarmayı önerdi (`return round($subtotal - $this->amount, 2);`).
   - **Neden reddedildi / değiştirildi:** Sepet tutarı kupon indiriminden küçük olduğunda (örneğin 30 TL'lik bir alışverişe 50 TL'lik `INDIRIM50` kuponu girildiğinde) toplam tutar eksi (-20 TL) çıkıyordu. Öneri değiştirilerek `max(0.0, round($subtotal - $this->amount, 2))` mantığı kuruldu ve birim testlerle negatif bakiye oluşması engellendi.

3. **Form Hatalarında PRG (Post-Redirect-Get) Yerine Doğrudan View Basma:**
   - **YZ Önerisi:** Ödeme veya ürün kaydetme sırasında bir doğrulama hatası çıktığında, POST isteğinin cevabında doğrudan `$this->view->render(...)` ile aynı HTML sayfasını geri döndürmeyi önerdi.
   - **Neden reddedildi / değiştirildi:** Bu yöntem tarayıcıda sayfa yenilendiğinde (F5) "Formu yeniden göndermek istiyor musunuz?" uyarısına ve mükerrer sipariş/istek riskine yol açıyordu. PRG modeline sadık kalındı; hatalar ve eski girdiler oturuma (`Session::flash`) aktarılarak kullanıcı 302 ile GET adresine yönlendirildi. Ayrıca kart numarası, CVV ve parola gibi hassas verilerin asla flash oturumuna yazılmaması kuralı konuldu.

4. **Stok Denetiminin Yalnızca İstemci Tarafına (Frontend) Bırakılması:**
   - **YZ Önerisi:** Stoğu tükenmiş veya stok adedi aşılmış ürünler için yalnızca HTML formundaki "Sepete Ekle" butonuna `disabled` koymayı ve `<input max="...">` niteliği vermeyi yeterli gördü.
   - **Neden reddedildi / değiştirildi:** İstemci tarafı denetimleri geliştirici araçları, konsol veya cURL ile kolayca atlatılabilir. Sunucu tarafında `CartService` ve `CheckoutService` içine zorunlu stok doğrulaması eklendi; stok yetersiz veya 0 ise `ValidationException` ve `InsufficientStockException` fırlatılarak ödeme anında da atomik kontrol sağlandı.

5. **Harici Şablon Motoru (Twig/Blade) ve Veritabanı Kütüphaneleri Önermesi:**
   - **YZ Önerisi:** Projeye Composer üzerinden Twig şablon motoru ve SQLite/ORM paketleri kurmayı tavsiye etti.
   - **Neden reddedildi / değiştirildi:** Projenin Aşamalı Mimari gereksinimlerinde veritabanısız (saf JSON) çalışması, harici kütüphane bağımlılığı taşımaması ve hafif olması hedefleniyordu. Dış paket yükü yerine kendi yazdığımız `View::e()` (`htmlspecialchars`) güvenlik süzgeci ve Repository arayüzleri tercih edildi.

6. **Satıcı Paneli IDOR (Yetkisiz Erişim) Açığı:**
   - **YZ Önerisi:** `ProductService::update` ve `delete` fonksiyonlarında URL'den gelen ürün ID'sini alıp doğrudan güncelleyen bir kod üretti.
   - **Neden reddedildi / değiştirildi:** Bir satıcının, başka bir satıcıya ait ürün ID'sini formla göndererek başkasının ürününü değiştirme veya silme riski vardı (IDOR). Servise `owned($sellerId, $productId)` fonksiyonu eklenerek ürünün oturumdaki satıcıya ait olduğu doğrulandı; aksi halde HTTP 403 `ForbiddenException` fırlatılması sağlandı ve `OwnershipTest` ile doğrulandı.

## Not
Üretilen her satırı sunumda açıklayabilmelisiniz: önce `src/Service/CheckoutService.php` ve `src/Repository/Json/JsonStore.php` dosyalarını satır satır okuyun.
