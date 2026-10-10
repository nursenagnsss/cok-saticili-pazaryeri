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
        sequenceDiagram
    autonumber
    Client->>Deposu: POST /siparis-t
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

flowchart LR
    G[Giriş / Kayıt] --> A[Ana Sayfa - Ürünler]
    A --> S[Sepet]
    S --> O[Sipariş Tamamlama]
    A --> SP[Satıcı Paneli - Yalnızca Satıcılar]
    SP --> U[Ürün Ekle/Düzenle]
    SP --> R[Satıcı Ciro Raporu]
    A --> YP[Yönetici Paneli - Yalnızca Yöneticiler]
    YP --> K[Kategori/Kupon Yönetimi]

