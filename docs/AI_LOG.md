# Yapay Zeka (AI) Kullanım Günlüğü ve Doğrulama Kaydı

Bu belge, yazılım mühendisliği proje geliştirme sürecinde yapay zeka araçlarından alınan desteğin şeffaf kaydını ve ekip üyeleri tarafından yapılan insan doğrulamasını içerir.

## 1. Kullanım Alanları ve Kararlar
1. **Mimari ve Tasarım Desenleri (Şeyda):**
   - *AI Desteği:* JSON tabanlı veri erişiminde eşzamanlı yazma çakışmalarını önlemek için `flock()` kullanımı ve kupon hesaplamaları için Strategy Pattern arayüz tasarımı üzerine danışıldı.
   - *Ekip Doğrulaması:* `ProductRepositoryInterface` ve `CheckoutService` sınıfları PSR-4 standartlarına göre manuel incelendi ve farklı senaryolarla doğrulandı.
2. **Web Arayüzü, Filtreleme ve AJAX Akışı (Nursena):**
   - *AI Desteği:* Bootstrap 5 tabanlı pazaryeri arayüzü, URL parametrelerini (`?page=1`, `?q=`, `?seller=`) koruyan sayfalama yapısı ve `fetch()` tabanlı canlı stok bileşeni için şablon oluşturuldu.
   - *Ekip Doğrulaması:* Yerel PHP sunucusunda (`localhost:8000`) PRG yönlendirmesi, form güvenliği (`htmlspecialchars`) ve filtre geçişleri tek tek test edildi.
3. **Birim Testleri ve Dokümantasyon (Safiye):**
   - *AI Desteği:* `CheckoutService` ve indirim stratejileri için PHPUnit 10 test senaryoları ve izlenebilirlik matrisi taslağı hazırlandı.
   - *Ekip Doğrulaması:* `./vendor/bin/phpunit` komutu ile 10 testin tamamının izole geçici JSON dosyaları üzerinde başarıyla geçtiği doğrulandı.
