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

## 3. Kullanıcı Hikâyeleri (User Stories)
1. **Alıcı olarak**, aradığım ürünü kolayca bulabilmek için ana sayfada isimle arama yapabilmek istiyorum.
2. **Alıcı olarak**, farklı satıcılardaki ürünleri tek bir sepete ekleyebilmek istiyorum.
3. **Alıcı olarak**, bütçeme uygun ürünleri görebilmek için fiyat filtresi kullanabilmek istiyorum.
4. **Alıcı olarak**, siparişim onaylandığında sistemde siparişimin durumunu görebilmek istiyorum.
5. **Alıcı olarak**, indirimlerden faydalanabilmek için ödeme adımında kupon kodu girebilmek istiyorum.
6. **Alıcı olarak**, ürün almaktan vazgeçtiğimde sepetimdeki ürünleri kolayca silebilmek istiyorum.
7. **Satıcı olarak**, mağazamı yönetebilmek için özel bir satıcı paneline giriş yapabilmek istiyorum.
8. **Satıcı olarak**, satışa sunacağım yeni ürünleri ad, fiyat ve stok bilgisiyle sisteme ekleyebilmek istiyorum.
9. **Satıcı olarak**, tükenen ürünlerimi müşterilerin görmemesi için stok sayısını güncelleyebilmek istiyorum.
10. **Satıcı olarak**, bana gelen siparişleri listeleyip "Kargoya Verildi" statüsüne alabilmek istiyorum.
11. **Satıcı olarak**, günlük ve haftalık kazancımı (ciro) satıcı raporlar sayfasında görebilmek istiyorum.
12. **Yönetici (Admin) olarak**, sistemin düzenini sağlamak için platforma yeni ana kategoriler ekleyebilmek istiyorum.
13. **Yönetici olarak**, kampanya dönemleri için sisteme (yüzdelik veya sabit) indirim kuponları tanımlayabilmek istiyorum.
14. **Yönetici olarak**, sahte veya kural dışı işlem yapan satıcı hesaplarını dondurabilmek istiyorum.
15. **Sistem kullanıcısı olarak**, hesabımın güvenliği için şifremi unuttuğumda yeni bir şifre talep edebilmek istiyorum.
