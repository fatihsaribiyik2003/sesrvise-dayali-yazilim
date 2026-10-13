# Sepet ve iyzico ödeme akışı

## Yerelde tamamlananlar

- Ana sayfa aktif ürün kayıtlarından son dört ürünü gösterir. Kartın fiyatı, adı ve görseli veritabanından gelir.
- Sepet sunucu oturumunda tutulur. Ürün fiyatı istemciden kabul edilmez. Aynı ürün/seçenek birleştirilir; stok sınırı seçeneklerin toplamına uygulanır.
- Sepete eklemek stok ayırmaz. Sipariş oluşturma, stok ayırma ve sipariş kalemleri aynı veritabanı işlemi içinde gerçekleşir.
- Her ödeme denemesi benzersiz checkout_token taşır. Yinelenen sipariş oluşturulması veritabanı kısıtıyla engellenir.
- Yeni müşteriler kendi şifrelerini seçer. Geçici şifre e-postası gönderilmez.
- Kart bilgileri sitede toplanmaz. Müşteri iyzico Checkout Form ödeme sayfasına yönlendirilir.
- Callback'teki token ile iyzico sunucusuna sorgu yapılır. İmza, sipariş, tutar, para birimi ve fraudStatus=1 doğrulanmadan sipariş paid olmaz.
- Başlatma başarısız olduğunda veya doğrulanmış ödeme FAILURE sonucunda ayrılmış stok geri verilir. İptal işlemi stokları yalnızca bir kez geri verir.
- Geçmiş siparişler ürün adı ve seçeneklerini saklar; müşteri kendi siparişini hesabından inceleyebilir.

## Canlıya geçiş için gerekli kurulum

1. iyzico mağaza hesabından sandbox API anahtarlarını sunucunun `.env` dosyasına ekleyin. Anahtarları sohbete veya Git'e koymayın:

   ```dotenv
   IYZICO_API_KEY=
   IYZICO_SECRET_KEY=
   IYZICO_BASE_URL=https://sandbox-api.iyzipay.com
   ```

2. Uygulamayı geçerli HTTPS sertifikası olan test alan adına alın. `/odeme/iyzico/callback` iyzico tarafından erişilebilir olmalı. APP_URL, proxy ve HTTPS ayarlarını kontrol edin.
3. `php artisan migrate` ve `php artisan config:cache` çalıştırın. Yeni migration yalnızca sipariş tablolarına alan ekler.
4. Sandbox'ta başarılı/başarısız ödeme, yinelenen callback ve yarıda bırakılmış ödeme deneyin. Testlerde sahte sağlayıcı cevapları kullanıldı; gerçek iyzico sandbox hesabıyla henüz ödeme yapılmadı.
5. iyzico onayı sonrası canlı anahtarlarla `IYZICO_BASE_URL=https://api.iyzipay.com` ayarlayın; config önbelleğini yenileyin.

## İşletme kararları / yayın öncesi sınırlar

- Toplam şu anda ürün tutarlarının toplamıdır; ayrıca kargo ücreti hesaplanmaz. Kargo ve vergi politikasını belirleyin.
- `price` tahsil edilecek fiyat olarak korundu. Projedeki `discount_price` alanı önceki ekranda eski fiyat olarak kullanılıyordu; fiyatlandırma politikasını değiştirmedik.
- Başlatılmış, yarıda bırakılmış veya fraud incelemesindeki ödeme siparişleri pending kalır ve stok rezervasyonu sürer. Sağlayıcıyla sonuç uzlaştırması yapılmadan bu stok serbest bırakılmamalıdır. Canlı kullanım öncesi zamanlanmış uzlaştırma ve süre aşımı politikası belirlenmelidir.
- İade/iptal için bankaya para iadesi otomasyonu bu değişikliğin kapsamında değildir. Yönetim panelindeki sipariş iptali banka iadesi yapmaz.
- iyzico alıcı şemasının istediği kimlik numarası yalnızca başlatma isteği için alınır; sipariş tablosuna kaydedilmez. Gerçek bilgilerle canlı test yapılmadan önce müşteri bilgilendirme metinleri tamamlanmalıdır.
- Adet/seçenek kontrolü vardır; farklı bedenler için ayrı fiyat/stok tanımlanabilen bir varyant modeli henüz yoktur.

## Kontroller

`php vendor/phpunit/phpunit/phpunit --no-coverage --do-not-cache-result tests/Feature/CartFlowTest.php`

Testler uygulamanın yerel veritabanını değiştirmeyen SQLite `:memory:` veritabanını kullanır. Harici HTTP istekleri ve e-postalar taklit edilir.

Kaynaklar: [iyzico CF başlatma](https://docs.iyzico.com/en/payment-methods/checkoutform/cf-implementation/cf-initialize), [ödeme sonucu sorgulama](https://docs.iyzico.com/en/payment-methods/checkoutform/cf-implementation/cf-retrieve).
