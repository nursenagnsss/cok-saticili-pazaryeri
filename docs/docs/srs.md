# Çok Satıcılı Pazaryeri - SRS (Yazılım Gereksinimleri Şartnamesi)

## 1. Çekirdek Problem ve Kapsam
*Çekirdek Problem:* 
Satıcıların kendi ürünlerini listeleyip satabileceği, alıcıların ise farklı satıcılardan tek bir sepette güvenle alışveriş yapabileceği bir e-ticaret altyapısının (pazaryeri) eksikliği. Özellikle ödeme anında ürün stoklarının eşzamanlı tüketimi (yarış durumu) ve karmaşık sepet bölünme süreçlerinin doğru yönetilememesidir.

*Kapsam Dışı (Out of Scope):*
- Gerçek banka ve Sanal POS entegrasyonu (Ödeme adımı simüle edilecektir).
- Gerçek kargo firması API entegrasyonları (MNG, Yurtiçi Kargo vb. ile entegre olunmayacak).
- Canlı destek (Chat), mesajlaşma veya gelişmiş iade/kargo takip modülleri.
- Resmi e-Fatura kesme ve muhasebe yazılımları ile entegrasyon.

## 2. Kullanım Durumları (Use-Cases)
- *UC-01:* Kullanıcı hesap oluşturma, giriş yapma ve rol ataması.
- *UC-02:* Ürün arama, kategoriye göre listeleme ve filtreleme.
- *UC-03:* Sepet yönetimi (ürün ekleme, çıkarma, miktar güncelleme).
- *UC-04:* Sipariş tamamlama ve sepeti satıcılara göre alt siparişlere bölme (Checkout).
- *UC-05:* Satıcıların mağazalarına ürün eklemesi, düzenlemesi ve stok güncellemesi.
- *UC-06:* Satıcıların kendi panellerinden sipariş durumlarını yönetmesi (Kargolandı vb.).
- *UC-07:* Sistem yöneticisi (Admin) tarafından kategori ve kupon kurallarının oluşturulması.
