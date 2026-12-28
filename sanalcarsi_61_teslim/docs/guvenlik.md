# Güvenlik Kontrol Listesi — Sanal Çarşı (Aşama 3)

| Güvenlik Alanı | Uygulanan Önlem | İlgili Konum | Durum |
| :--- | :--- | :--- | :--- |
| SQL Enjeksiyonu | Parametreli PDO::prepare ve ATTR_EMULATE_PREPARES => false | Database.php, Repository/Mysql/*.php | Tamam |
| CSRF Koruması | Tüm POST formlarında oturum tabanlı _csrf token (hash_equals) | Core/Csrf.php, Controller.php | Tamam |
| XSS Koruması | Şablonlarda htmlspecialchars(..., ENT_QUOTES, 'UTF-8') kaçışı | Core/View.php (View::e()) | Tamam |
| Parola Hashleme | password_hash(..., PASSWORD_DEFAULT) ve password_verify() | AuthService.php, bin/seed.php | Tamam |
| Dosya Yükleme | finfo MIME doğrulaması (jpg, png, webp), uzantı beyaz listesi ve boyut limiti | SellerController.php | Tamam |
| Rol Yetkilendirme | Rota bazlı rol zorunluluğu ve satıcı seller_id sahiplik kontrolü | Controller.php, OrderService.php | Tamam |
| Gizli Ayarlar | Şablon .env.example ile dağıtım, .env hariç tutma | .env.example | Tamam |