# İzlenebilirlik Tablosu

Aşama 1 kullanıcı hikâyeleri / gereksinimleri ile Aşama 2 testlerinin eşleşmesi. Testler `vendor/bin/phpunit` ile çalışır.

| Gereksinim / Hikâye | Açıklama | Test (sınıf::yöntem) |
|---|---|---|
| UC-04, FR09 | Sepet satıcılara göre alt siparişlere bölünür | `CheckoutServiceTest::testCartIsSplitIntoOneSubOrderPerSeller` |
| FR10 | Başarılı siparişte stok kalıcı düşer | `CheckoutServiceTest::testStockIsDecreasedAfterSuccessfulCheckout` |
| FR07, FR08, NFR02 | Stok yetersizse hepsi-ya-da-hiçbiri (rollback), stok değişmez | `CheckoutServiceTest::testInsufficientStockRollsBackEverything`, `JsonStorageTest::testFailedDecrementLeavesFileUntouched` |
| NFR02 (sınır) | Son 1 ürünü yalnızca bir alıcı alabilir, stok eksiye düşmez | `CheckoutServiceTest::testLastItemCanBeBoughtByOnlyOneBuyer` (+ canlı: `php bin/race-demo.php`) |
| Geçersiz girdi | Boş sepetle ödeme reddedilir | `CheckoutServiceTest::testEmptyCartIsRejected` |
| FR06, kupon hikâyesi | Yüzdelik kupon uygulanır (Strategy) | `CheckoutServiceTest::testPercentageCouponIsApplied` |
| FR06 | İndirim satıcılara oranlı dağıtılır, toplam tam tutar | `CheckoutServiceTest::testDiscountIsSplitProportionallyAndSumsExactly` |
| FR06 (sınır) | Sabit kupon sepet tutarını aşamaz | `CheckoutServiceTest::testFixedCouponNeverExceedsCartTotal`, `DiscountStrategyTest::testFixedIsCappedAtSubtotal` |
| FR06 (geçersiz) | Geçersiz kuponda stoğa dokunulmaz | `CheckoutServiceTest::testInvalidCouponIsRejectedBeforeAnyStockChange` |
| Telafi | Sipariş yazılamazsa stok geri verilir | `CheckoutServiceTest::testStockIsRestoredWhenOrderCannotBeSaved` |
| UC-03, FR05 | Sepete stoktan fazla eklenemez | `CartServiceTest::testAddingMoreThanStockIsRejected` |
| UC-03 | Adet 0 satırı kaldırır; adet < 1 eklenemez; ara toplam | `CartServiceTest::testQuantityZeroRemovesLine`, `testNonPositiveAddQuantityIsRejected`, `testSubtotalSumsLines` |
| UC-06 | Yüzde/sabit indirim stratejileri ve sınırları | `DiscountStrategyTest::testPercentageRoundsToTwoDecimals`, `testPercentageAbove100IsRejected` |
| UC-06 | Admin kupon oluşturma doğrulamaları | `DiscountStrategyTest::testServiceCreatesCouponAndNormalizesCode`, `testServiceRejectsDuplicateAndInvalidCoupons` |
| UC-01, FR01, NFR03 | Parola `password_hash` ile saklanır | `AuthServiceTest::testPasswordIsStoredHashedNotPlain` |
| UC-01, FR01 | E-posta/parola/rol doğrulaması, tekrar eden e-posta | `AuthServiceTest::testInvalidEmailShortPasswordAndAdminRoleAreRejected`, `testDuplicateEmailIsRejectedCaseInsensitively` |
| FR02 | Giriş doğru/yanlış parola | `AuthServiceTest::testLoginSucceedsWithCorrectCredentials`, `testLoginWithWrongPasswordFailsWithGenericMessage` |
| FR04 | Satıcı başkasının ürününü düzenleyemez/silemez | `OwnershipTest::testSellerCannotUpdateOrDeleteAnotherSellersProduct` |
| FR12 | Fiyat ve stok > 0 doğrulaması | `OwnershipTest::testCreateRequiresPositivePriceAndStock` |
| UC-05 | Sahibi stoğu 0'a çekebilir | `OwnershipTest::testOwnerCanUpdateStockToZero` |
| Satıcı sipariş hikâyeleri | Satıcı yalnızca kendi siparişini "Kargolandı" yapar | `OwnershipTest::testSellerCanShipOnlyOwnOrders` |
| Alıcı sipariş hikâyesi | Alıcı başkasının siparişini göremez | `OwnershipTest::testBuyerCannotViewAnotherBuyersOrderGroup` |
| Veri bütünlüğü | Yazma geçici dosya bırakmaz; bozuk JSON güvenle hata verir | `JsonStorageTest::testSuccessfulDecrementIsPersistedAndLeavesNoTempFiles`, `testCorruptJsonFileRaisesStorageException` |

## Testin gerçekten ölçtüğünü gösterme (sunum için)
`src/Repository/Json/JsonProductRepository.php` içindeki `decrementStock` metodunda `throw new InsufficientStockException(...)` satırını yorum satırı yapın →
`testFailedDecrementLeavesFileUntouched` **başarısız olmalı**. Sonra geri alın. (Fake repository'deki aynı kontrolü bozarak `CheckoutServiceTest` testlerinin kırıldığını da gösterebilirsiniz.)

## Kapsanmayanlar
Şifre sıfırlama hikâyesi, ürün detay sayfası ve NFR01/NFR04 (performans/kapasite) Aşama 2 prototipinde uygulanmadı; raporda gerekçesiyle belirtin.
