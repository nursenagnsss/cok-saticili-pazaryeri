# Mimari Tasarım ve Güncel ER Diyagramı — Sanal Çarşı (Aşama 3)

## 1. Katmanlı Mimari
- **Sunum (`public/index.php`, `src/Controller/`, `views/`):** Yönlendirme, CSRF/rol denetimi ve PRG akışı.
- **İş Mantığı (`src/Service/`):** `AuthService`, `CatalogService`, `CartService`, `CouponService`, `CheckoutService`, `OrderService`, `ProductService`.
- **Veri Erişim (`src/Repository/Mysql/`):** `User`, `Product`, `Order`, `Coupon`, `Category` repository arayüzlerinin PDO uygulamaları.

## 2. Güncel Veritabanı ER Diyagramı (MySQL Şeması ile Uyumlu)
```mermaid
erDiagram
    USERS ||--o{ PRODUCTS : "satar (seller_id)"
    USERS ||--o{ ORDERS : "satin_alir (buyer_id)"
    USERS ||--o{ ORDERS : "satar (seller_id)"
    ORDERS ||--|{ ORDER_ITEMS : "icerir (order_id)"
    USERS { int id PK; varchar name; varchar email UK; varchar password_hash; enum role }
    CATEGORIES { int id PK; varchar name UK }
    COUPONS { int id PK; varchar code UK; enum type; decimal value }
    PRODUCTS { int id PK; int seller_id FK; varchar name; varchar category; decimal price; int stock; json options_json }
    ORDERS { int id PK; varchar group_id; int buyer_id FK; int seller_id FK; decimal subtotal; decimal discount; decimal total; varchar status; varchar coupon_code }
    ORDER_ITEMS { int id PK; int order_id FK; int product_id; varchar product_name; decimal unit_price; int quantity; varchar selected_option }
$utf8 = New-Object System.Text.UTF8Encoding $false; $teslim = "C:\Users\Lenovo\Desktop\sanalcarsi_61_teslim";
[System.IO.File]::AppendAllText("$teslim\docs\tasarim.md", @'

    PRODUCTS { int id PK; int seller_id FK; varchar name; varchar category; decimal price; int stock; json options_json }
    ORDERS { int id PK; varchar group_id; int buyer_id FK; int seller_id FK; decimal subtotal; decimal discount; decimal total; varchar status; varchar coupon_code }
    ORDER_ITEMS { int id PK; int order_id FK; int product_id; varchar product_name; decimal unit_price; int quantity; varchar selected_option }
```

## 3. Yabancı Anahtarlar ve Stok Kilidi
- **Kısıtlar:** fk_products_seller, fk_orders_buyer, fk_orders_seller (ON DELETE RESTRICT); fk_order_items_order (ON DELETE CASCADE).
- **Stok Kilidi (MysqlProductRepository::decrementStock):** Deadlock önlemek için ksort() ile ürün ID'leri sıralanır, beginTransaction() ve SELECT ... FOR UPDATE ile satır kilidi alınarak atomik stok düşümü yapılır.