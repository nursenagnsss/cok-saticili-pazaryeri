# Sanal Çarşı — Çok Satıcılı Pazar Yeri (Aşama 2 Prototipi)

Veritabanısız çalışan PHP 8.2+ prototipi; veriler `storage/*.json` dosyalarında tutulur.
**Çekirdek problem:** ödeme anında eşzamanlı stok çakışmasını (race condition) önlemek ve sepeti satıcılara göre alt siparişlere bölmek.

## Gereksinimler
- PHP 8.2 veya üzeri (`json`, `mbstring` eklentileri)
- [Composer](https://getcomposer.org)

## Kurulum ve çalıştırma
```bash
git clone <depo-adresi> && cd sanalcarsi
composer install          # PSR-4 otomatik yükleme + PHPUnit
php bin/seed.php          # örnek kullanıcı/ürün/kupon verisini yükler (storage'ı sıfırlar)
composer serve            # = php -S localhost:8000 -t public public/index.php
```
Tarayıcıda <http://localhost:8000> adresini açın.

| Rol | E-posta | Parola |
|---|---|---|
| Alıcı | `alici@demo.com` (ikinci alıcı: `alici2@demo.com`) | `demo12345` |
| Satıcı | `satici1@demo.com` (Ahmet'in Mağazası), `satici2@demo.com` (Teknolojik Ev) | `demo12345` |
| Yönetici | `admin@demo.com` | `demo12345` |

Kuponlar: `HOSGELDIN10` (%10), `INDIRIM50` (50 ₺ sabit).

## Testler
```bash
vendor/bin/phpunit
```
E�zamanlılık gösterimi (6 süreç, 1 ürün): `php bin/seed.php && php bin/race-demo.php` → tam bir başarı, stok 0.

## Mimari
`public/index.php` (tek giriş) → `Router` → `Controller` → `Service` → `Repository` (arayüz) → `Json*Repository` → `JsonStore`.
`View` yalnızca HTML üretir; tüm çıktı `View::e()` ile kaçışlanır. Bağımlılıklar `src/Core/Container.php` içinde bağlanır; Aşama 3'te yalnızca orası `Mysql*Repository`'ye çevrilir.

- **Stok kilidi:** `JsonStore::mutate` → `.lock` dosyasında `flock(LOCK_EX)`, geçici dosyaya yazma, `rename` ile atomik değiştirme. İstisna olursa hiçbir şey yazılmaz.
- **Strategy:** `PercentageDiscount`, `FixedDiscount` (`src/Strategy`).
- **PRG + flash:** başarılı POST sonrası 302 yönlendirme; hatada geçerli değerler korunur (kart numarası/CVV/parola asla geri yazılmaz).
- **Kısmi yenileme:** sepet adedi `fetch` ile `/api/sepet/guncelle` JSON uç noktasına gider; stok kontrolü sunucuda yapılır, hata sayfada gösterilir.
- **Güvenlik:** `password_hash`, CSRF jetonu, rol + sahiplik kontrolü, sunucu tarafı doğrulama; hatalar `storage/logs/app.log` dosyasına yazılır, kullanıcıya teknik ayrıntı gösterilmez.

## Sunum akışı
1. `alici@demo.com` ile giriş → iki farklı satıcıdan ürün ekle → sepette adedi değiştir (sayfa yenilenmez).
2. Ödeme: hatalı kartla hata gösterimi → doğru kartla sipariş → başarı sayfasında alt siparişler → F5.
3. Yetkisiz erişim: alıcıyla `/satici/urunler` → 403; satıcıyla başka satıcının ürününe POST → 403.
4. `php bin/race-demo.php`, ardından `docs/izlenebilirlik.md` ve bir testi bozma gösterimi.

## Dokümanlar
`docs/izlenebilirlik.md`, `docs/ai-gunlugu.md`, `docs/surec-raporu.md` (son ikisi taslaktır; ekip doldurmalıdır).

## Ürün fotoğrafları
- Satıcı panelinde (`/satici/urunler`) yeni ürün eklerken dosya yüklenebilir (JPG/PNG/WEBP, en fazla 2 MB) ya da fotoğraf adresi (https://...) girilebilir.
- Mevcut ürünün fotoğrafı tablodaki dosya alanından değiştirilebilir; yeni dosya seçilmezse eski fotoğraf korunur.
- Yüklenen dosyalar `public/uploads/products/` klasörüne kaydedilir (klasör yazılabilir olmalı). Örnek ürünlerin görselleri `public/assets/img/` altındadır.
- Fotoğrafı olmayan ürünlerde harfli yer tutucu görünür.

## Beden / Numara / Renk seçenekleri ve ürün sayfası
- Satıcı panelinde ürün eklerken seçenek türü (Beden, Numara veya Renk) seçilir ve seçenekler virgülle yazılır (örn. `38, 39, 40`). Giyim ürünlerinde en az bir beden zorunludur. Tür boş bırakılırsa Giyim -> Beden, diğerleri -> Renk olur.
- Seçeneği olan ürünü alıcı, beden/numara/renk seçmeden sepete ekleyemez. Seçim sepette, ödemede ve siparişlerde (alıcı ve satıcı) görünür.
- Sepette aynı ürünün tek bir seçeneği tutulur (stok ürün başına izlenir).
- Katalogda ürün görseline veya adına tıklayınca `/urun/{id}` detay sayfası açılır (görsel, açıklama, seçenekler, stok, sepete ekle).
