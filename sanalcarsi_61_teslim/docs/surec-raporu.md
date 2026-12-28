# Süreç Raporu (Aşama 2) — Sanal Çarşı (Çok Satıcılı Pazar Yeri)

> Taslak: `_..._` ile işaretli yerleri ekibiniz doldurmalıdır (haftalar, kişiler, issue/PR bağlantıları, eleştirmen geri bildirimi). Hedef 2–4 sayfa.

## 1. Proje ve çekirdek problem
Satıcılar ürün ekler; alıcılar farklı satıcıların ürünlerini **tek sepette** toplayıp tek ödemeyle alır. Çekirdek problem: ödeme anında birden fazla alıcının aynı (özellikle son) ürünü alması durumunda **stok çakışması (race condition)** ve sepetin satıcılara göre **alt siparişlere bölünmesi**. Aşama 1'de bunun MySQL `SELECT … FOR UPDATE` ile çözülmesi planlanmıştı; Aşama 2'de aynı garanti `JsonStore::mutate` içindeki `flock(LOCK_EX)` ile sağlanır.

## 2. Haftalık iş özeti
| Hafta | Yapılan iş | Üyeler |
|---|---|---|
| 1 | _…_ | _…_ |
| 2 | _…_ | _…_ |
| 3 | _…_ | _…_ |

## 3. Tasarım / uygulama kararları
1. **Stok kilidi repository içinde.** Alternatif: serviste global kilit. Seçilen: `ProductRepositoryInterface::decrementStock()` hepsi-ya-da-hiçbiri çalışır. Gerekçe: Aşama 3'te aynı metot MySQL transaction + `FOR UPDATE` ile yazılır, servis değişmez.
2. **Kilit `.lock` dosyasında, yazma `rename` ile.** Alternatif: asıl dosyaya `flock` + `file_put_contents`. `rename` asıl dosyanın inode'unu değiştirdiği için asıl dosyadaki kilit anlamsızlaşır ve yarım yazılmış dosya okunabilir; ayrı kilit + geçici dosya + `rename` bunu önler.
3. **Sepet oturumda, sipariş JSON'da.** Alternatif: sepeti de JSON'da tutmak. Sepet geçici ve kullanıcıya özel olduğundan oturum yeterli; `CartService` saf (dizi alır/döndürür) olduğu için test kolay.
4. **İndirim oranlı dağıtılır.** Alternatif: indirimi ilk alt siparişe yazmak. Oransal dağıtım satıcı raporlarında adil; yuvarlama farkı son siparişe yazılarak toplam tam tutturulur.
5. **Sipariş kalemleri sipariş kaydının içinde.** Alternatif: ayrı `order_items.json`. Aşama 3'te `order_items` tablosuna normalize edilecek.

## 4. Yapay zekâ günlüğünden üç örnek
_`docs/ai-gunlugu.md` içinden 3 kayıt seçin; en az biri yapay zekânın yanıldığı örnek olsun._

## 5. Test ve izlenebilirlik
- PHPUnit test sayısı: `vendor/bin/phpunit` çıktısındaki sayıyı yazın (taslak sürümde 32).
- Önemli sınır durumları: son 1 ürünün iki alıcıya satılmaya çalışılması; sabit kuponun sepet tutarını aşması.
- İzlenebilirlik tablosu: `docs/izlenebilirlik.md`
- PHPStan sonucu: _çalıştırdıysanız yazın_

## 6. Karşılaşılan üç sorun ve çözümleri
_…_

## 7. Eleştirmen grup geri bildirimi
_Kabul edilenler / katılmadıklarımız ve gerekçeleri; Issue ve PR bağlantıları._

## 8. Grup üyelerinin katkıları
_Commit ve PR bağlantılarıyla._

## 9. Aşama 3 (MySQL) geçiş planı
- Değişecek sınıflar: `Json{User,Product,Coupon,Category,Order}Repository` → `Mysql*Repository` (PDO). Yalnızca `Core/Container.php` değişir; controller ve servisler aynı kalır.
- `decrementStock`: `BEGIN; SELECT id, stock FROM products WHERE id IN (...) ORDER BY id FOR UPDATE; kontrol; UPDATE …; COMMIT` (kilitleri id sırasıyla almak deadlock riskini azaltır).
- **Risk:** Şu an stok düşme (`decrementStock`) ve sipariş yazma (`saveMany`) ayrı çağrılar; arada hata olursa telafi (`increaseStock`) çalışır. MySQL'de ikisi tek transaction'da olmalı; bunun için bir `TransactionManager`/`UnitOfWork` arayüzü gerekir.
- Sipariş kalemleri `order_items` tablosuna taşınır; parolalar aynı `password_hash` ile taşınır; kimlikler `AUTO_INCREMENT`'e geçer.
