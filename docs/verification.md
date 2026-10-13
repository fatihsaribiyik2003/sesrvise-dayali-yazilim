# Doğrulama kaydı — 13 Ekim 2026

## Son yerel sonuçlar

- User/Auth: 14 test, 111 assertion; Product: 12 test, 30 assertion; Order: 17 test, 69 assertion. Toplam **43 test / 210 assertion**, hata ve uyarı yok. PHP 8.3 Docker test imajlarında çalıştırıldı.
- Newman: **71 istek / 207 assertion / 0 hata**. İki API sürümü, public okumalar, tüm korunan endpointlerde 401, invalid register/login 422, bilinmeyen provider callback 404 ve OpenAPI 200. Pozitif iş akışları ayrı entegrasyon testiyle doğrulandı.
- `scripts/integration-test.py`: **13 kontrol** geçti. `docs/runtime-evidence.json` correlation ve kontrol adlarını saklar. Local ödeme sonucu CLI’da simüle edilir; gerçek iyzico işlemi değildir.
- Gerçek MySQL/RabbitMQ: success → completed; failure → compensating → compensated; iptal tekrarında stok değişmedi; yetersiz stok rejected; aynı order.created tekrar gönderilince rezervasyon ikinci kez uygulanmadı.
- İki farklı müşterinin son ürüne eşzamanlı checkout’u: biri awaiting_payment, biri rejected; stok negatif olmadı; iptalden sonra birim geri geldi.
- Kimlik servisi kapalı: ürün/kategori okumaları 200; korunan işlem 503. Servis dönünce token tekrar kullanılabildi.
- Broker kapalı: sipariş pending ve outbox kalıcı kaldı. Broker dönünce rezervasyon tamamlandı ve iptal telafisi işlendi.
- Metadata ID’siz malformed mesaj doğrudan product.dead; geçici rezervasyon hatası 5 denemeden sonra product.dead; tüketici çalışmaya devam etti. Test DLQ kanıtları tutulur.
- DB izolasyonu: üç servis hesabı kendi DB’sini okudu; diğer altı cross-DB bağlantısı MySQL 1044/1045 ile reddedildi. scripts/check-database-isolation.php tekrar üretir.
- 100 ürünlü sepet tek private toplu fiyat sorgusu kullandı; indirimli toplam 1231.66 ve correlation/service-key doğrulandı.
- Gateway sipariş API’si kapalıyken sıfırdan yeniden oluşturuldu; katalog ve kimlik çalıştı.
- Toplu fiyat API’si gateway’den 404 verir, yalnız iç ağda service key ile erişilir.
- İki eşzamanlı checkout testi mevcut tek stok tüketicisiyle çalıştırıldı; çoklu tüketici yük testi yapılmadı.
- Product bağımsız derlendi ve yeniden başlatıldı; User/Auth kullanılabilir kaldı.
- Compose `up -d --build --wait`: migration/broker-init exit 0, API/cache/DB/worker sağlıklı. Var olan hacimler korundu. Tamamen boş hacim kurulumunu bu bilgisayarda veri silerek denemedik; CI yeni hacimlerde çalışacak.
- Kaynak DB’den salt okunur export ve hedef import: 9 kullanıcı, 5 kategori, 17 ürün, 15 geçmiş sipariş. NULL SKU ve tarihsel ürün adı hedefte kararlı fallback ile tamamlandı. Kaynak DB değiştirilmedi.
- Resmî AWS Lambda Python 3.12/RIE, order.completed tüketicisi tarafından çağrıldı; runtime invocation logu ve Mailpit teslimi görüldü. Aynı order.completed olayı Lambda’ya iki kez daha gönderildi; iki çağrı da kalıcı duplicate receipt döndürdü. Bu yerel testtir, AWS’ye dağıtım değildir.
- Alloy → Loki: `{service="gateway"} |= "smoke-2d137fff5465"` sorgusu HTTP 200, bir stream döndürdü. Gateway/HTTP/olay/Lambda korelasyonu aynı kimliği taşır.
- Tarayıcı: kayıt, giriş, katalog, sepet, checkout, iptal ve `pending → awaiting_payment → compensating → compensated` görüldü. Kanıt: output/screenshots/compensated-ui.png. Yönetici ekranı rol ile açılır; müşteri yönetim alanını görmez.
- Korunan CMS: /hakkimizda, /universiteler, /sss, /login gateway üzerinden 200. content profili eski DB’ye bağlıdır; ticaret yazma yolları cutover middleware tarafından kapatılır.
- Composer güncellemesi üç servis ve kökte tamamlandı; Laravel 12.69, güncelleme audit çıktısında bilinen duyuru yoktu. Bu tüm konteyner paketlerinin güvenlik taraması değildir.

## Kesin sınırlar

Gerçek iyzico sandbox anahtarları ve dış HTTPS callback yok; ücret alınmadı. AWS yönetilen Lambda dağıtımı, gerçek dış SMTP ve uzak GitHub CI çalışması yapılmadı. Ödev PDF’si bulunamadı; paylaşılan madde listesine göre değerlendirme yapıldı. Eski Filament’in tüm görsel/yardımcı özelliklerinin birebir taşındığı iddia edilmiyor; commerce yönetimi servis API’leri üzerinden yeni ekranda, CMS ayrı korunur. SMTP receipt ve gönderim tek transaction olamadığından çökme sınırında exactly-once e-posta garantisi yoktur.

Testleri yeniden üretmek için microservices-setup.md; durum/gap ayrımı için compliance.md kullanın. Kişisel export, JWT, secret ve gerçek parolalar bu rapora dahil edilmez.
