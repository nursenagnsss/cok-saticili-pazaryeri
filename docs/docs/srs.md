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
<img width="1536" height="1024" alt="image" src="https://github.com/user-attachments/assets/11be5e2f-24a2-4e1e-8aa4-7ca025a1ad25" />
