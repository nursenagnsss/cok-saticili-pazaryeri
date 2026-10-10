# Çok Satıcılı Pazaryeri - Tasarım Belgesi

## 1. Mimari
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
## 2. Sınıf Diyagramı

```mermaid
classDiagram
    class CheckoutController {
        +checkout() void
    }
    class CheckoutService {
        -OrderRepositoryInterface orderRepo
        -CouponStrategy couponRule
        +processCheckout(int userId) array
    }
    class OrderRepositoryInterface {
        <<interface>>
        +save(Order o) void
    }
    class MySqlOrderRepository {
        -PDO pdo
    }
    class CouponStrategy {
        <<interface>>
        +calculateDiscount(float total) float
    }
    class PercentageDiscount {
        +calculateDiscount(float total) float
    }
    class FixedDiscount {
        +calculateDiscount(float total) float
    }
    class User {
        +int id
        +string role
    }
    class Product {
        +int id
        +int store_id
        +int stock
    }
    class Order {
        +int id
        +int user_id
        +int store_id
    }
    class OrderItem {
        +int id
        +int order_id
        +int product_id
    }
    class Store {
        +int id
        +string name
    }

    CheckoutController ..> CheckoutService
    CheckoutService --> OrderRepositoryInterface
    CheckoutService --> CouponStrategy
    MySqlOrderRepository ..|> OrderRepositoryInterface
    PercentageDiscount ..|> CouponStrategy
    FixedDiscount ..|> CouponStrategy
    OrderRepositoryInterface ..> Order
    Order *-- OrderItem


## 3. Sıralama Diyagramı
### 3. Bölüm İçin Kopyalanacak Metin (Sıralama Diyagramı):
```text
```mermaid
sequenceDiagram
    participant T as Tarayıcı
    participant C as CheckoutController
    participant S as CheckoutService
    participant R as Repository

    T->>C: POST /siparis-tamamla
    C->>S: processCheckout(userId)
    S->>R: FOR UPDATE ile stok kilitle ve adet kontrol et
    alt stok yeterli (ürün alınabilir)
        S->>S: Sepeti satıcılara göre alt siparişlere böl
        S->>S: Strategy ile kupon indirimini uygula
        S->>R: siparişleri kaydet (transaction commit)
        R-->>S: kaydedildi
        S-->>C: Başarılı
        C-->>T: 302 /basarili + "Siparişiniz alındı"
    else stok yetersiz (son ürünü başkası aldı)
        S->>R: işlemi iptal et (transaction rollback)
        S-->>C: StockException
        C-->>T: Sepete dön + "Sepetinizdeki bir ürün tükendi" hatası
    end


## 4. ER Diyagramı
### 4. Bölüm İçin Kopyalanacak Metin (ER Diyagramı ve 3NF):
```text
```mermaid
erDiagram
    USERS ||--o{ STORES : "sahiptir (satıcıysa)"
    USERS ||--o{ ORDERS : "sipariş verir"
    USERS ||--o{ CART_ITEMS : "sepete ekler"
    STORES ||--o{ PRODUCTS : "satar"
    CATEGORIES ||--o{ PRODUCTS : "içerir"
    PRODUCTS ||--o{ CART_ITEMS : "bulunur"
    ORDERS ||--o{ ORDER_ITEMS : "bölünür"
    PRODUCTS ||--o{ ORDER_ITEMS : "içerir"
    COUPONS ||--o{ ORDERS : "uygulanır"

    USERS {
        int id PK
        string email UK
        string password
        string role "alıcı, satıcı, yönetici"
    }
    STORES {
        int id PK
        int user_id FK
        string name
    }
    CATEGORIES {
        int id PK
        string name
    }
    PRODUCTS {
        int id PK
        int store_id FK
        int category_id FK
        string name
        decimal price
        int stock
    }
    CART_ITEMS {
        int id PK
        int user_id FK
        int product_id FK
        int quantity
    }
    ORDERS {
        int id PK
        int user_id FK
        int store_id FK
        int coupon_id FK
        decimal total_price
        string status
    }
    ORDER_ITEMS {
        int id PK
        int order_id FK
        int product_id FK
        int quantity
        decimal price
    }
    COUPONS {
        int id PK
        string code UK
        decimal discount_value
        string type "yüzde veya sabit"
    }


## 5. Tasarım Desenleri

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
### 6. Bölüm İçin (Sayfa Haritası)
Sayfa haritası için de şu kodu `## 6. Arayüz` başlığının altına yapıştırın:
```text
**Sayfa Haritamız:**
```mermaid
flowchart LR
    G[Giriş / Kayıt] --> A[Ana Sayfa - Ürünler]
    A --> S[Sepet]
    S --> O[Sipariş Tamamlama]
    A --> SP[Satıcı Paneli - Yalnızca Satıcılar]
    SP --> U[Ürün Ekle/Düzenle]
    SP --> R[Satıcı Ciro Raporu]
    A --> YP[Yönetici Paneli - Yalnızca Yöneticiler]
    YP --> K[Kategori/Kupon Yönetimi]


## 7. Riskler
| Risk | Olasılık | Etki | Önlem |
| :--- | :--- | :--- | :--- |
| **İki alıcının son kalan 1 ürünü aynı anda almaya çalışması (Stok Yarış Durumu)** | Yüksek | Yüksek | PDO transaction ve FOR UPDATE kilidi kullanarak sipariş anında diğer işlemi bekletmek / reddetmek. |
| Sepet alt siparişlere bölünürken sistemin çökmesi ve yarısının kaydedilip yarısının kaybolması | Orta | Yüksek | Sepetin tamamını tek bir veritabanı işlemi (transaction) içine alıp, hata anında tüm işlemi iptal (rollback) etmek. |
| Aynı dosyada aynı satırları değiştirip çakışma (Git Conflict) yaşamamız | Yüksek | Düşük | Ana dala (main) doğrudan yazmak yerine, yeni dallar (branch) açıp Pull Request (PR) ile çalışmak. |
| Kapsamın büyüyüp sürenin yetmemesi | Yüksek | Orta | SRS belgesindeki kapsam sınırına uyarak gerçek ödeme ve kargo entegrasyonu yapmamak, sadece simüle etmek. |
| Yapay zekanın kod üretirken bizim katman kurallarımızı (Controller, Service) bozması | Yüksek | Orta | Yapay zekadan yardım alırken mimari tablomuzu her zaman komutun içine (bağlam olarak) eklemek. |
| Ekip üyelerinden birinin işini aksatması veya unutması | Orta | Yüksek | GitHub Projects üzerinde Backlog panosu kurarak her işe bir "sorumlu (assignee)" atamak ve süreci takip etmek. |


## 8. Plan

| Risk | Olasılık | Etki | Önlem |
| :--- | :--- | :--- | :--- |
| **İki alıcının son kalan 1 ürünü aynı anda almaya çalışması (Stok Yarış Durumu)** | Yüksek | Yüksek | PDO transaction ve FOR UPDATE kullanarak satın alma anında stok satırını kilitlemek. |
| Alt siparişlere bölünürken bir satıcının işleminin çöküp diğerinin geçmesi | Orta | Yüksek | Sepetin tamamını tek bir veritabanı transaction'ı içine alıp hata anında tamamen iptal (rollback) etmek. |
| Aynı dosyada çakışan değişiklikler yapmamız (Git Conflict) | Yüksek | Düşük | Ana dala (main) doğrudan yazmayı yasaklayıp, yeni dallar (branch) ve Pull Request (PR) ile çalışmak. |
| Gerçek ödeme/kargo aşamasında sorun yaşanması | Düşük | Orta | Kapsam sınırlarına uyarak gerçek entegrasyon yapmamak, simüle etmek. |
| Yapay zekanın bizi yanlış yönlendirip katman kurallarını bozması | Yüksek | Orta | Kod yazdırırken mimari tablomuzu yapay zekaya bağlam olarak vermek. |
| Ekip içindeki görevlerin unutulması veya gecikmesi | Orta | Yüksek | GitHub Projects üzerinde Backlog panosu kurup haftalık takip yapmak. |
