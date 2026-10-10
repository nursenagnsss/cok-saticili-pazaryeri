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
