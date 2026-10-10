# Çok Satıcılı Pazaryeri - Tasarım Belgesi

## 1. Mimari
(Katman tablosu buraya gelecek)
**Klasör Yapımız:**
`public`, `src/Controller`, `src/Service`, `src/Repository`, `src/Model`, `views`

**Katmanlı Mimari Tablomuz:**
| Katman | Görevi | Asla yapmaz | Pazaryeri Örneğimiz |
| :--- | :--- | :--- | :--- |
| **Router** | Adrese göre hangi controller'ın çalışacağını seçer | İş kuralı içermez | POST /siparis-ver -> CheckoutController::store |
| **Controller** | Veriyi alır, servisi çağırır, görünümü seçer | SQL yazmaz, hesap yapmaz | CheckoutController |
| **Service** | İş kuralları ve sepetin bölünmesi gibi çekirdek algoritmalar | HTML üretmez | CheckoutService::processCheckout |
| **Repository** | Veriyi okur ve yazar | İş kuralı içermez | OrderRepositoryInterface |
| **Model** | Veriyi taşıyan sade sınıf | Veritabanına erişmez | Product, Order, User |
| **View** | HTML'i gösterir | Hesap yapmaz, veri çekmez | views/cart/index.php |

## 2. Sınıf Diyagramı
(Sınıf diyagramı kodu buraya gelecek)

## 3. Sıralama Diyagramı
(Sıralama diyagramı kodu buraya gelecek)

## 4. ER Diyagramı
(Veritabanı çizimi buraya gelecek)

## 5. Tasarım Desenleri
(Tasarım desenleri buraya gelecek)
**1. Repository Deseni (Zorunlu Desen)**
*   **Problem:** Veritabanı sorgularının kodun her yerine dağılması ve yönetimin zorlaşması.
*   **Desen:** Repository: `OrderRepositoryInterface` arayüzü ve `MySqlOrderRepository` sınıfı.
*   **Alternatif:** Tüm SQL sorgularını Controller veya Service içinde yazmak.
*   **Neden:** Veritabanı yapısı değiştiğinde sadece repository sınıfını güncelleyerek kodun geri kalanını bozmamak için.

**2. Strategy Deseni (Çekirdek Problem Çözümü)**
*   **Problem:** Kupon ve kampanya kurallarının (yüzde indirim, sabit indirim, alt limitli indirim vb.) sürekli değişmesi ve artması.
*   **Desen:** Strategy: `CouponStrategy` arayüzü ile `PercentageDiscount` ve `FixedDiscount` sınıfları.
*   **Alternatif:** Dev bir if/elseif/switch zinciri kurarak indirim türünü hesaplamak.
*   **Neden:** Yeni bir indirim türü (örneğin kategoriye özel indirim) eklendiğinde mevcut kodlara hiç dokunmadan sadece yeni bir kural sınıfı ekleyebilmek için.

## 6. Arayüz
(Ekran taslakları buraya eklenecek)

## 7. Riskler
(Risk tablosu buraya gelecek)

## 8. Plan
(GitHub Backlog linki buraya eklenecek)
| Risk | Olasılık | Etki | Önlem |
| :--- | :--- | :--- | :--- |
| **İki alıcının son kalan 1 ürünü aynı anda almaya çalışması (Stok Yarış Durumu)** | Yüksek | Yüksek | PDO transaction ve FOR UPDATE kullanarak satın alma anında stok satırını kilitlemek. |
| Alt siparişlere bölünürken bir satıcının işleminin çöküp diğerinin geçmesi | Orta | Yüksek | Sepetin tamamını tek bir veritabanı transaction'ı içine alıp hata anında tamamen iptal (rollback) etmek. |
| Aynı dosyada çakışan değişiklikler yapmamız (Git Conflict) | Yüksek | Düşük | Ana dala (main) doğrudan yazmayı yasaklayıp, yeni dallar (branch) ve Pull Request (PR) ile çalışmak. |
| Gerçek ödeme/kargo aşamasında sorun yaşanması | Düşük | Orta | Kapsam sınırlarına uyarak gerçek entegrasyon yapmamak, simüle etmek. |
| Yapay zekanın bizi yanlış yönlendirip katman kurallarını bozması | Yüksek | Orta | Kod yazdırırken mimari tablomuzu yapay zekaya bağlam olarak vermek. |
| Ekip içindeki görevlerin unutulması veya gecikmesi | Orta | Yüksek | GitHub Projects üzerinde Backlog panosu kurup haftalık takip yapmak. |
