# İster - Kod - Test İzlenebilirlik Matrisi (Traceability Matrix)

| İster ID | Fonksiyonel / Mimari İster | İlgili Kod Dosyası & Sınıf | Doğrulayan Test / Kanıt | Durum |
| :--- | :--- | :--- | :--- | :--- |
| **REQ-01** | PSR-4 Autoloading ve Katmanlı Klasör Mimarisi | `composer.json`, `src/Repository/`, `src/Service/` | Composer autoload ve tüm birim testleri | Tamamlandı |
| **REQ-02** | Repository Pattern ve Eşzamanlı Dosya Kilitleme (`flock`) | `src/Repository/ProductRepositoryInterface.php`, `src/Repository/Json/JsonProductRepository.php` | `CheckoutTest::testStockDecrementsAfterSuccessfulCheckout` | Tamamlandı |
| **REQ-03** | Çok Satıcılı Sepeti Satıcı Bazlı Alt Siparişlere Bölme | `src/Service/CheckoutService.php` | `CheckoutTest::testMultiSellerCartSplitsIntoSeparateSubOrders`, `testThreeSellersSplitIntoThreePackages` | Tamamlandı |
| **REQ-04** | Strategy Pattern ile Dinamik Kupon İndirimleri | `src/Service/Discount/CouponStrategy.php`, `PercentageDiscount.php`, `FixedDiscount.php` | `CheckoutTest::testPercentageDiscountStrategyAppliesCorrectly`, `testFixedDiscountStrategyAppliesCorrectly` | Tamamlandı |
| **REQ-05** | Stok Yetersizliği ve Geçersiz Girdi Kontrolü | `src/Service/CheckoutService.php` | `CheckoutTest::testInsufficientStockFailsAndDoesNotCorruptData`, `testInvalidProductIdReturnsError` | Tamamlandı |
| **REQ-06** | Web Vitrini, Çoklu Filtreleme, Sıralama ve URL Sayfalama (`?page=`) | `public/index.php` | Tarayıcı arayüz doğrulaması (`index.php?page=1`) | Tamamlandı |
| **REQ-07** | PRG (Post-Redirect-Get) Akışı ve Flash Bildirimler | `public/index.php` (`header('Location: ...')` + `$_SESSION`) | Sipariş sonrası sayfa yenileme koruması ve başarı mesajı | Tamamlandı |
| **REQ-08** | Kısmi Sayfa Yenileme (AJAX / `fetch` Canlı Stok Durumu) | `public/index.php`, `public/api/cart-badge.php` | Üst bar canlı mağaza stok rozeti güncellemesi | Tamamlandı |
