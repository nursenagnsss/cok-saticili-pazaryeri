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

import matplotlib.pyplot as plt

# Gereksinimlerin yüzdeleri
gereksinimler = ["FR1", "FR2", "FR3", "FR4",
                 "FR5", "FR6", "FR7", "FR8"]

yuzdeler = [25, 20, 15, 15, 10, 10, 3, 2]

# Her sütun için farklı renk
renkler = [
    "#FF6B91", "#FFA34D", "#FFD45C", "#78D68B",
    "#52D6C5", "#64B5F6", "#B69AFB", "#E88AD8"
]

# Grafik alanı
plt.figure(figsize=(12, 7))

# Sütun grafiğini oluştur
cubuklar = plt.bar(
    gereksinimler,
    yuzdeler,
    color=renkler,
    edgecolor="white",
    linewidth=2,
    width=0.65
)

# Sütunların üzerine yüzde değerlerini yaz
for cubuk, yuzde in zip(cubuklar, yuzdeler):
    plt.text(
        cubuk.get_x() + cubuk.get_width() / 2,
        cubuk.get_height() + 0.5,
        f"%{yuzde}",
        ha="center",
        fontsize=12,
        fontweight="bold"
    )

# Başlık ve eksen isimleri
plt.title("Requirement Dağılımı",
          fontsize=20, fontweight="bold", pad=20)
plt.xlabel("Requirement", fontsize=13)
plt.ylabel("Percentage (%)", fontsize=13)

# Dikey eksen 0-30 arasında olsun
plt.ylim(0, 30)
plt.yticks(range(0, 31, 5))

# Arka plan çizgileri
plt.grid(axis="y", linestyle="--", alpha=0.3)
plt.gca().set_axisbelow(True)

# Grafik dosyasını kaydet
plt.tight_layout()
plt.savefig("requirement_grafik.png", dpi=300)
plt.show()

