# Araştırmaya dayalı mimari kararı

13 Ekim 2026. Karar: **Aktif mağaza iş akışı mikroservis mimarisine uygundur. Depo, korunmuş eski CMS nedeniyle bütün olarak karma bir geçiş yapısıdır.** Başlangıç Laravel uygulaması kullanıcı, ürün ve siparişi tek DB’de yönetiyordu; ilk servis eklentileri eski ticaret ekranlarıyla paralel kaldığından tek başına dönüşüm sayılmıyordu. Şimdi ana mağaza/gateway yeni servisleri kullanır, eski ticaret yazma yolları kapalıdır.

## İnternetteki ölçütleri projeye nasıl uyguladık?

[Microsoft mimari rehberi](https://learn.microsoft.com/en-us/azure/architecture/guide/architecture-styles/microservices) iş alanına göre sınırları, kendi veri sahipliğini, bağımsız dağıtımı ve arızaların sınırlandırılmasını esas alır. [AWS database-per-service rehberi](https://docs.aws.amazon.com/prescriptive-guidance/latest/modernization-data-persistence/database-per-service.html) veriye erişimin sahibinin API’sinden yapılmasını ve diğer servislerin DB’sine doğrudan bağlanmamasını açıklar. [Microservices.io](https://microservices.io/patterns/data/database-per-service.html) ayrı tablo/şema/DB sunucusu seçeneklerini ayırır: ayrı fiziksel bilgisayar şart değildir, veri ve izin sahipliği şarttır.

| Ölçüt | Somut uygulama | Kanıt |
|---|---|---|
| İş alanına göre sınır | User/Auth hesap/rol; Product katalog/stok; Order sepet/sipariş/ödeme | Üç ayrı uygulama/model/migration/Composer lock |
| Bağımsız dağıtım | Her Docker build yalnız SERVICE_PATH içeriğini alır | Product tek başına build/restart; User/Auth çalışmayı sürdürdü |
| DB sahipliği | user_db/user_svc, product_db/product_svc, order_db/order_svc | 3 own-DB erişimi başarılı, 6 cross-DB erişimi MySQL tarafından reddedildi |
| Başka servis tablosuna erişmeme | Order fiyatı private Product API’sinden alır; kimlik User API’sinden doğrulanır | Domain kodunda cross-connection veya cross-service SQL join yok |
| Tek istemci girişi | Nginx gateway, yalnız /api üzerinden frontend | Domain DB/API portları host’a yayınlanmaz |
| Güvenilir çok servisli işlem | Yerel transaction + outbox + RabbitMQ + Saga | Başarı, failure/iptal telafisi, duplicate, broker kesintisi ve DLQ testleri |
| Aşırı senkron çağrıları azaltma | 100 ürün fiyatı tek /api/internal/v1/prices isteğinde alınır | 100 kalem regresyonu: tek quote, doğru indirim toplamı, correlation ve service key |

Üç servis, iki rol, v1/v2 ve serverless maddeleri paylaşılan ödev gereksinim listesindendir; bunlar her mikroservis sisteminin evrensel tanımı değildir. Ödev PDF’si bulunamadığından özgün PDF kontrolü yapılmış sayılmaz. JWT veya farklı programlama dilleri kullanmak tek başına mikroservis kanıtı değildir.

## DB işlemi bir siparişte nasıl ilerler?

1. Gateway kullanıcıyı doğrular. Order müşterinin sepetini kendi order_db’sinden okur. Product’tan bir toplu HTTP çağrısıyla ad/fiyat/indirim alır; product_db’ye bağlanmaz.
2. Order kendi DB transaction’ında sepeti kilitler, hâlâ aynı olduğunu kontrol eder; sipariş, fiyat snapshot’ları ve order.created outbox kaydını birlikte yazar.
3. Yayıncı RabbitMQ confirm aldıktan sonra outbox kaydını yayımlandı işaretler. Broker kapalıysa kayıt bekler; veri kaybolmaz.
4. Product mesajı alır. Yalnız product_db içinde ürün satırlarını kilitler, stok ayırır, processed_events ve stock.reserved outbox kaydını aynı transaction’da yazar.
5. Order stock.reserved olayını alıp kendi siparişini awaiting_payment yapar. Ödeme sonucunu provider’dan doğrular; payment.completed veya payment.failed yayımlar.
6. Başarısızlıkta Product kendi DB’sinde rezervasyonu bir kez geri bırakır. stock.released geldiğinde Order compensated olur. Tek bir üç-DB transaction veya servisler arası SQL foreign key yoktur.

[Transactional outbox](https://microservices.io/patterns/data/transactional-outbox.html) DB yazımı ile olay yayını arasındaki arızayı ele alır. [Saga](https://microservices.io/patterns/data/saga.html) çok servisli işlemi yerel transaction’lar ve telafi adımlarına böler. İletim en az bir kez olduğu için tüketiciler event ID ile dedup yapar. Fiyatın siparişte snapshot olarak tekrar saklanması kasıtlıdır: katalog fiyatı değişince eski siparişin tutarı değişmez.

User/Product/Order, HTTP üzerinden başka bir servisin bilgisine ihtiyaç duyabilir; bağımsızlık hiçbir bağımlılık olmaması demek değildir. Kimlik servisi kapalıyken korunan işlemler 503 verir, katalog açık kalır. Product fiyat servisi kapalıyken yeni checkout kapatılır; eski siparişin kendi kayıtları başka DB’ye SQL sorgusu yapılmadan tutulur. Broker kesintisi asenkron akışı geciktirir, sipariş/outbox kaydını silmez.

## Yapılan son düzeltmeler ve sınırlar

Laravel 12/PHP 8.3, PHP-FPM, kendi DB/cache/broker hesapları, private toplu fiyat API’si, gateway başlıkları, eski ticaret cutover’ı, veri import eşlemeleri, cart kilidi, outbox claim, retry/DLQ, ödeme mutabakatı, zaman aşımı ve telafi düzeltmeleri uygulandı. Kaynak DB korunarak 9 kullanıcı, 5 kategori, 17 ürün ve 15 sipariş taşındı.

Yerel kanıtlar verification.md ve runtime-evidence.json; tam ödev durumları compliance.md; diyagramlar architecture.md; çalıştırma microservices-setup.md içindedir. Yönetilen AWS serverless dağıtımı, gerçek iyzico sandbox işlemi, uzak CI ve PDF kontrolü tamamlanmış değildir. Bu eksikler aktif üç-servis mimarisini monolite dönüştürmez; teslim/üretim doğrulama sınırlarıdır.
