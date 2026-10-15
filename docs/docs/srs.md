# ÇOK SATICILI PAZARYERİ - YAZILIM GEREKSİNİMLERİ ŞARTNAMESİ (SRS)

**KATILIMCILAR:**
- Şeydanur ERGÜN
- Nursena GÜNEŞ
- Safiye Gül SAYGILI

---

## 1. Çekirdek Problem
Satıcıların kendi ürünlerini sisteme ekleyip satabileceği, alıcıların ise farklı satıcılara ait ürünleri tek bir sepette birleştirerek alışveriş yapabileceği güvenli bir e-ticaret altyapısının eksikliği. Projenin çözdüğü en kritik problem; ödeme işlemi sırasında birden fazla kullanıcının aynı ürünü alması durumunda oluşacak stok çakışmalarının (race condition) veritabanı kilit (lock) mekanizmalarıyla engellenmesidir.

## 2. Kapsam Dışı (Out of Scope)
- Gerçek banka sanal POS API entegrasyonu (Ödeme adımı simüle edilecektir).
- Kargo firmaları (Yurtiçi, MNG vb.) ile kargo takip API entegrasyonu.
- Satıcı ve alıcı arasında canlı mesajlaşma (Chat) modülü.
- Resmi e-fatura kesme ve resmi muhasebe yazılımı entegrasyonları.

## 3. Kullanım Durumu (Use-Case)
- **UC-01:** Kullanıcı kayıt, giriş ve rol yönetimi (Ziyaretçi, Alıcı, Satıcı, Admin).
- **UC-02:** Ürün katalogunda arama, kategori filtreleme.
- **UC-03:** Alıcıların sepetine ürün eklemesi, çıkarması ve miktar güncellemesi.
- **UC-04:** Siparişin tamamlanması, eşzamanlı stok kilitleme ve sepetin satıcılara göre alt siparişlere bölünmesi.
- **UC-05:** Satıcıların kendi ürünlerini eklemesi ve envanter yönetimi.
- **UC-06:** Adminin kategori ve indirim kuponu (Strategy Pattern) kurallarını belirlemesi.

```mermaid
flowchart LR
    Alici([🛍️ Alıcı])
    Satici([🏪 Satıcı])
    Yonetici([⚙️ Yönetici])

    subgraph Çok Satıcılı Pazaryeri
        UC1(Kayıt Ol ve Giriş Yap)
        UC2(Sepet Yönetimi ve Ödeme)
        UC3(Ürün ve Stok Yönetimi)
        UC4(Kupon ve Sistem Yönetimi)
    end

    Alici --> UC1
    Alici --> UC2
    Satici --> UC1
    Satici --> UC3
    Yonetici --> UC1
    Yonetici --> UC4
```
## 4. Kullanıcı Hikayeleri (User Stories)
1. **Ziyaretçi olarak**, sisteme kayıt olabilmek istiyorum, böylece alıcı veya satıcı profili oluşturabilirim.
2. **Kullanıcı olarak**, şifremi unuttuğumda sıfırlama talebinde bulunmak istiyorum, böylece hesabıma tekrar erişebilirim.
3. **Alıcı olarak**, ana sayfada ürün ismine göre arama yapmak istiyorum, böylece aradığım ürüne hızlıca ulaşabilirim.
4. **Alıcı olarak**, ürünleri kategorilere göre filtrelemek istiyorum, böylece sadece ilgilendiğim türdeki ürünleri görebilirim.
5. **Alıcı olarak**, beğendiğim bir ürünü sepetime eklemek istiyorum, böylece satın alma adımına geçebilirim.
6. **Alıcı olarak**, sepetimdeki bir ürünün miktarını artırıp azaltmak istiyorum, böylece alacağım adedi güncelleyebilirim.
7. **Alıcı olarak**, farklı satıcılardan seçtiğim ürünlerin ödemesini tek seferde yapmak istiyorum, böylece zaman kazanabilirim.
8. **Alıcı olarak**, geçmiş siparişlerimi profilimde görmek istiyorum, böylece daha önce neler aldığımı takip edebilirim.
9. **Satıcı olarak**, sisteme yeni bir ürün (isim, fiyat, açıklama, stok) eklemek istiyorum, böylece müşterilere satış yapabilirim.
10. **Satıcı olarak**, mağazamdaki bir ürünün stok miktarını güncellemek istiyorum, böylece envanterimi doğru tutabilirim.
11. **Satıcı olarak**, sadece benim mağazama gelen siparişleri bir listede görmek istiyorum, böylece kargolama sürecini yönetebilirim.
12. **Satıcı olarak**, hazırladığım siparişin durumunu "Kargolandı" olarak değiştirmek istiyorum, böylece müşteri bilgilenebilir.
13. **Yönetici olarak**, sisteme yeni bir ana kategori eklemek istiyorum, böylece ürünler doğru sınıflandırılabilir.
14. **Yönetici olarak**, sisteme yüzdelik veya sabit tutarlı indirim kuponları tanımlamak istiyorum, böylece kampanyalar düzenleyebilirim.
15. **Alıcı olarak**, ödeme adımında elimdeki kupon kodunu girmek istiyorum, böylece sepet toplamında indirim kazanabilirim.

## 5. Fonksiyonel Gereksinimler (FR)
- **FR01:** Sistem, kullanıcı kayıtlarında e-posta formatı doğrulaması yapmalı ve şifreleri veritabanına bcrypt ile hashleyerek kaydetmelidir.
- **FR02:** Kullanıcı girişi başarılı olduğunda sistem JWT (JSON Web Token) veya session oluşturarak kullanıcının rolünü (Alıcı/Satıcı/Admin) yetkilendirmelidir.
- **FR03:** Ziyaretçiler sisteme giriş yapmadan ürünlerin detaylarını ve kategorileri görüntüleyebilmelidir.
- **FR04:** Satıcılar sadece "kendi oluşturdukları" ürünler üzerinde Düzenleme ve Silme (CRUD) işlemi yapabilmelidir.
- **FR05:** Alıcı sepete ürün eklediğinde, sistem kullanıcının talep ettiği miktar ile veritabanındaki güncel stoku karşılaştırmalıdır.
- **FR06:** Kullanıcı geçerli bir indirim kuponu girdiğinde sistem, indirim algoritmasını (Strategy Pattern) tetikleyerek yeni sepet tutarını hesaplamalıdır.
- **FR07:** Ödeme onayı verildiği milisaniyede, sistem sepet içindeki ürünlerin stoklarını "FOR UPDATE" komutu ile veritabanı seviyesinde kilitlemelidir (Pessimistic Lock).
- **FR08:** Ödeme anında stok yetersizliği tespit edilirse, sistem işlemi durdurmalı (Rollback) ve kullanıcıya "Stok yetersiz" uyarısı göstermelidir.
- **FR09:** Ödeme başarılı olduğunda, sistem sepetteki farklı satıcılara ait ürünleri gruplayarak veritabanında satıcı bazlı ayrı "Alt Siparişler" (Sub-Orders) oluşturmalıdır.
- **FR10:** Başarılı sipariş sonrası sistem, satılan ürünlerin ilgili miktarını veritabanındaki stoktan kalıcı olarak düşmelidir.
- **FR11:** Yönetici paneli, sistemdeki tüm kayıtlı satıcıların listesini ve durumlarını görüntüleyebilmelidir.
- **FR12:** Ürün ekleme formunda, ürün fiyatı ve stok miktarı verisinin 0'dan büyük bir sayısal değer olması sistem tarafından doğrulanmalıdır.

## 6. Ölçülebilir Fonksiyonel Olmayan Gereksinimler (NFR)
- **NFR01 (Performans):** Sistem, ana sayfadaki ürün listeleme sorgularını normal yük altında %95 oranında en fazla 2 saniye (2000 ms) içerisinde yükleyebilmelidir.
- **NFR02 (Güvenilirlik ve Bütünlük):** Eşzamanlı sipariş oluşturma (Race Condition) testlerinde, sistemin hatalı/eksi (-) stoka düşme oranı kesinlikle %0 (Sıfır) olmalı; hatalı işlemler %100 oranında geri alınmalıdır (Rollback).
- **NFR03 (Güvenlik):** Veritabanı sızıntılarına karşı sistemdeki kullanıcı şifrelerinin %100'ü düz metin (plain text) yerine güçlü şifreleme algoritmalarıyla korunmalıdır.
- **NFR04 (Kapasite/Ölçeklenebilirlik):** Sistem, aynı anda (eşzamanlı) en az 200 aktif kullanıcının sepete ürün ekleme veya katalogda gezinme isteğini, sunucu yanıt süresi 4 saniyeyi geçmeden karşılayabilmelidir.
- **NFR05 (Kullanılabilirlik):** Yeni üye olmuş bir alıcının aradığı ürünü bulması, sepete atması ve ödeme sayfasına ulaşması süreci, ana sayfadan itibaren en fazla 4 tıklama ile tamamlanabilmelidir.

---

## 7. WEİGER Önceliklendirme Matrisi (Wiegers Matrix)

**Göreceli Ağırlıklar (Relative Weight):** Fayda (1), Ceza (1), Maliyet (1), Risk (1)

| Özellik (Feature) | Relative Benefit | Relative Penalty | Total Value | Value % | Relative Cost | Cost % | Relative Risk | Risk % | Priority |
| :--- | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: |
| **FR07 (Stok Kilit)** | 9 | 9 | 18 | 12.68 | 7 | 12.73 | 8 | 16.33 | 0.44 |
| **FR09 (Sepet Bölme)** | 8 | 6 | 14 | 9.86 | 6 | 10.91 | 5 | 10.20 | 0.47 |
| **FR05 (Sepete Ekleme)** | 8 | 7 | 15 | 10.56 | 5 | 9.09 | 4 | 8.16 | 0.61 |
| **FR04 (Satıcı Ürün)** | 7 | 8 | 15 | 10.56 | 5 | 9.09 | 3 | 6.12 | 0.69 |
| **FR03 (Katalog/Arama)** | 7 | 6 | 13 | 9.15 | 3 | 5.45 | 2 | 4.08 | 0.96 |
| **FR06 (Kupon Sistemi)** | 6 | 3 | 9 | 6.34 | 4 | 7.27 | 3 | 6.12 | 0.47 |
| **NFR02 (Race Cond.)** | 9 | 9 | 18 | 12.68 | 8 | 14.55 | 9 | 18.37 | 0.39 |
| **NFR03 (Güvenlik)** | 8 | 9 | 17 | 11.97 | 4 | 7.27 | 5 | 10.20 | 0.69 |
| **NFR01 (Performans)** | 6 | 5 | 11 | 7.75 | 6 | 10.91 | 4 | 8.16 | 0.41 |
| **NFR04 (Ölçek)** | 7 | 5 | 12 | 8.45 | 7 | 12.73 | 6 | 12.24 | 0.34 |
| **TOTAL** | **75** | **67** | **142** | **100** | **55** | **100** | **49** | **100** | **5.47** |
---
## 8. VOLERE Önceliklendirme Matrisi (Volere Matrix)

**Ağırlıklar (Weights):** Müşteri Değeri (%40), İşletme Değeri (%20), Maliyet Minimizasyonu (%10), Uygulama Kolaylığı (%30)

| Özellik (Feature) | Value to Customer (1-10) | % Weight Applied (40) | Value to Business (1-10) | % Weight Applied (20) | Minimise Imp. Cost (1-10) | % Weight Applied (10) | Ease of Imp. (1-10) | % Weight Applied (30) | Priority Rating | Total Weight |
| :--- | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: |
| **FR07 (Stok Kilit)** | 9 | 3.6 | 10 | 2.0 | 3 | 0.3 | 3 | 0.9 | **6.8** | |
| **FR09 (Sepet Bölme)** | 8 | 3.2 | 8 | 1.6 | 4 | 0.4 | 4 | 1.2 | **6.4** | |
| **FR05 (Sepete Ekleme)** | 9 | 3.6 | 8 | 1.6 | 7 | 0.7 | 8 | 2.4 | **8.3** | |
| **FR04 (Satıcı Ürün)** | 7 | 2.8 | 9 | 1.8 | 6 | 0.6 | 6 | 1.8 | **7.0** | |
| **FR03 (Katalog/Arama)** | 8 | 3.2 | 7 | 1.4 | 8 | 0.8 | 7 | 2.1 | **7.5** | |
| **FR06 (Kupon Sistemi)** | 8 | 3.2 | 8 | 1.6 | 6 | 0.6 | 5 | 1.5 | **6.9** | |
| **NFR02 (Race Cond.)** | 9 | 3.6 | 10 | 2.0 | 2 | 0.2 | 2 | 0.6 | **6.4** | |
| **NFR03 (Güvenlik)** | 8 | 3.2 | 10 | 2.0 | 5 | 0.5 | 5 | 1.5 | **7.2** | |
| **NFR01 (Performans)** | 7 | 2.8 | 8 | 1.6 | 5 | 0.5 | 6 | 1.8 | **6.7** | |
| **NFR04 (Ölçek)** | 6 | 2.4 | 9 | 1.8 | 3 | 0.3 | 4 | 1.2 | **5.7** | |
---
## 9. VALUE GRAFİĞİ (Gereksinimlerin Değer Yüzdeleri)

Aşağıdaki grafik, sistemdeki gereksinimlerin (FR ve NFR) projenin toplam değerine yüzdelik (%) olarak ne kadar katkı sağladığını göstermektedir.

```mermaid
xychart-beta
    title "VALUE GRAFİĞİ"
    x-axis ["FR07", "FR09", "FR05", "FR04", "FR03", "FR06", "NFR02", "NFR03", "NFR01", "NFR04"]
    y-axis "Value (%)" 0 --> 15
    bar [13, 10, 11, 11, 9, 6, 13, 12, 8, 8]
```
## 10. COST GRAFİĞİ (Gereksinimlerin Maliyet Yüzdeleri)

Aşağıdaki grafik, sistemdeki gereksinimlerin (FR ve NFR) projeye getirdiği geliştirme maliyetini (zaman ve teknik zorluk) yüzdelik (%) olarak göstermektedir.

```mermaid
xychart-beta
    title "COST GRAFİĞİ"
    x-axis ["FR07", "FR09", "FR05", "FR04", "FR03", "FR06", "NFR02", "NFR03", "NFR01", "NFR04"]
    y-axis "Cost (%)" 0 --> 20
    bar [13, 11, 9, 9, 5, 7, 15, 7, 11, 13]
```
## 11. İzlenebilirlik ve Analiz Matrisleri (Traceability Matrix)

Gereksinimlerin sistem içinde nasıl birbirine bağlandığını, hangi kullanıcı hikayesinin hangi fonksiyonel kuralı (FR) tetiklediğini ve hangi fonksiyonun hangi güvenlik/performans (NFR) kuralına tabi olduğunu gösteren izlenebilirlik matrisleri aşağıdadır.

### 11.1 Kullanıcı Hikayesi (US) - Fonksiyonel Gereksinim (FR) Matrisi
Hangi kullanıcı hikayesinin (User Story), sistemdeki hangi Fonksiyonel Gereksinimi (FR) karşıladığını gösterir. *(X: Doğrudan İlişkili)*

| Kullanıcı Hikayeleri (US) | FR01 | FR02 | FR03 | FR04 | FR05 | FR06 | FR07 | FR08 | FR09 | FR10 | FR11 | FR12 |
| :--- | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: |
| **US-01 (Kayıt/Üyelik)** | X | X | | | | | | | | | | |
| **US-03/04 (Arama & Filtre)** | | | X | | | | | | | | | |
| **US-05/06 (Sepet İşlemleri)**| | | | | X | | | | | | | |
| **US-07 (Çoklu Ödeme)** | | | | | | | X | X | X | | | |
| **US-09/10 (Satıcı Ürün)** | | | | X | | | | | | | | X |
| **US-11/12 (Sipariş Takibi)** | | | | | | | | | X | X | | |
| **US-13 (Admin Kategori)** | | | | | | | | | | | X | |
| **US-14/15 (Kupon Sistemi)** | | | | | | X | | | | | | |

### 11.2 FR - NFR İzlenebilirlik Matrisi
Sistemdeki fonksiyonların (FR), hangi performans, güvenlik ve bütünlük kurallarına (NFR) uymak zorunda olduğunu gösterir.

| Fonksiyonel Gereksinimler (FR) | NFR01 (Hız/Performans) | NFR02 (Stok Bütünlüğü) | NFR03 (Güvenlik) | NFR04 (Ölçeklenebilirlik) | NFR05 (Kullanılabilirlik) |
| :--- | :---: | :---: | :---: | :---: | :---: |
| **FR01/FR02 (Giriş & Şifre)** | | | X | | |
| **FR03 (Katalog Görüntüleme)**| X | | | X | X |
| **FR05 (Sepete Ekleme)** | | | | X | X |
| **FR06 (Kupon Uygulama)** | X | | | | |
| **FR07 (Stok Kilitleme)** | | X | | | |
| **FR08 (Rollback/İptal)** | | X | | | |
| **FR09 (Alt Siparişe Bölme)** | | X | | | |

### 11.3 NFR Matrisi ve Volere Önceliklendirmesi
Temel sistem gereksinimlerinin müşteri ve işletme değerine göre öncelik tablosu.

| Özellik Modülü | Bağlı Olduğu NFR | Müşteri Değeri | İşletme Değeri | Maliyet Zorluğu | Öncelik Skoru | Durum |
| :--- | :---: | :---: | :---: | :---: | :---: | :--- |
| **Sepet ve Checkout** | NFR04, NFR05 | 9 | 9 | 4 | **Yüksek** | Mutlak (MUST) |
| **Stok Yönetimi (Kilit)**| NFR02 | 8 | 10 | 8 | **Kritik** | Mutlak (MUST) |
| **Kullanıcı Güvenliği** | NFR03 | 9 | 9 | 3 | **Yüksek** | Mutlak (MUST) |
| **İndirim Stratejisi** | NFR01 | 7 | 8 | 5 | **Orta** | Planlanan (PLAN) |
