# Yazılım Gereksinimleri Belirtimi (SRS) — Sanal Çarşı (Aşama 3)

## 1. Kapsam ve Roller
Sanal Çarşı; JSON dosya depolamadan ilişkisel **MySQL / PDO** veritabanı mimarisine geçirilmiş çok satıcılı e-ticaret pazaryeridir.
- **Ziyaretçi:** Katalog listeleme, kategori/anahtar kelime arama ve ürün varyant inceleme.
- **Alıcı (`buyer`):** Kayıt/giriş, çok satıcılı sepet, kupon uygulama, ödeme, sipariş takibi ve iptal.
- **Satıcı (`seller`):** Mağaza ürünü ekleme/güncelleme/silme, stok yönetimi ve kendi alt siparişlerinin durum güncellemesi.
- **Yönetici (`admin`):** Kategori/kupon yönetimi ve `/yonetici` satıcı ciro ile en çok satan ürünler raporları.

## 2. İşlevsel ve Teknik Gereksinimler
- **FR-01 Kimlik ve Yetki:** Benzersiz e-posta (`UNIQUE`), `password_hash` ve rol tabanlı erişim kontrolü.
- **FR-02 Çok Satıcılı Sipariş Bölme:** Tek sepetteki farklı satıcı ürünleri ödeme anında ortak `group_id` altında satıcı bazlı `orders` kayıtlarına ayrılır.
- **FR-03 Kupon Dağıtımı:** `percent` ve `fixed` kupon indirimleri alt sipariş tutarlarına orantılı dağıtılır.
- **FR-04 Atomik Stok Kilidi:** Ödeme sırasında `beginTransaction()` ve `SELECT ... FOR UPDATE` ile satır kilidi uygulanır; stok yetersizse `ROLLBACK` yapılır.
- **FR-05 İptal ve Stok İadesi:** Kargolanmamış sipariş iptal edildiğinde düşülen stok miktarı geri eklenir.
- **FR-06 Yönetici Raporları:** İlişkisel SQL `SUM`/`COUNT` sorgularıyla satıcı ciro ve çok satan ürün raporları üretilir.
- **NFR-01 Güvenlik ve Bütünlük:** InnoDB motoru, `FOREIGN KEY` kısıtları, `PDO::prepare`, CSRF token ve XSS HTML kaçışı zorunludur.