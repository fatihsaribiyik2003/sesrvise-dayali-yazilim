# Düzeltmeler öncesi mikroservis incelemesi

Bu belge ilk incelemenin tarihsel kaydıdır. Aşağıdaki bulgular daha sonra uygulanan düzeltmelerin başlangıç noktasıdır; güncel karar için [microservices-decision.md](microservices-decision.md), durumlar için [compliance.md](compliance.md) okuyun.

Tarih: 13 Ekim 2026. Kapsam: ana Laravel uygulaması, üç servis, veri modelleri ve migration'lar, gateway, mesajlaşma, ödeme/Saga, frontend, fonksiyon, Compose, loglama, testler ve CI. Uygulama koduna düzeltme yapılmadı. İnceleme sırasında oluşturulan kanıt scriptleri `tmp/` altında, Git dışında tutuldu.

## Karar

Proje mikroservis prensiplerine **kısmen uygundur**. User, Product ve Order uygulamaları gerçek süreç/veritabanı ayrımı sağlar. Mevcut sistemin tamamı dönüşmüş değildir: eski monolit ve yeni servis mağazası paralel çalışır. En doğru tanım **mikroservislere geçiş aşamasındaki hibrit sistem**dir. Yerel öğrenme/prototip ortamı olarak anlamlıdır; üretime hazır olarak değerlendirilmemelidir.

Microsoft'un mimari ölçütleri servis başına veri sahipliği, bağımsız dağıtım ve servisler arası tutarlılığın açıkça yönetilmesini vurgular. Monorepo, aynı framework veya aynı Compose dosyasının kullanılması tek başına mikroservis yapısını geçersiz kılmaz.

## Uygun olan noktalar

- Üç ayrı Laravel uygulaması, Composer kilidi, Dockerfile ve API sınırı bulunuyor.
- Üç ayrı MySQL konteyneri/veritabanı ve servis kullanıcıları var. Yeni iş servisleri başka servisin tablolarına doğrudan erişmiyor. Order'daki user_id/product_id alanları dış servisin tablosuna foreign key bağlamıyor; kendi order_items ilişkisi yerel foreign key kullanıyor. Bu doğru ayrımdır.
- Sipariş oluşturma ile order.created outbox kaydı aynı transaction içinde yazılıyor. Stok servisinde ürün kilitleri, rezervasyon ve outbox aynı transaction içinde; processed_events tekrarları ayıklıyor.
- Publisher confirm ve kalıcı mesaj/kuyruk kullanımı var. Retry ve dead-letter topolojisi tanımlanmış.
- Saga ödeme sonucu ardından stok onayı/iadesini bekliyor. stock.released gelmeden compensated yazılmıyor.
- Fiyat istemciden alınmıyor; katalogdan okunup sipariş kaleminde snapshot tutuluyor. Checkout idempotency ve rol/sahiplik kontrolleri var.
- JWT, API v1/v2, gateway, OpenAPI/Postman, JSON logları ve Loki/Grafana yapılandırması mevcut.

## Öncelikli bulgular

### P1 - Ana mağaza hâlâ monolit

`gateway/nginx.conf:254` kök yolu `legacy_frontend` üzerinden host 8000'e yönlendirir; yalnızca `/microservices` bağımsız frontend'e gider. `app/Services/Cart.php` doğrudan ana Product modelini, `app/Models/Order.php` doğrudan ana User/Product modellerini kullanır. Filament kaynakları da ana modelleri yönetir. Eski ve yeni katalog/hesap/sipariş verileri farklıdır; bunları bağlayan göç veya senkronizasyon kodu bulunmadı.

Sonuç: yeni servisler çalışsa da mevcut mağazanın işlemleri mikroservislere taşınmış sayılmaz. Önce hangi yolun esas mağaza olacağı belirlenmeli, eski işlevler API'lere aktarılmalı, veri eşleştirme ve geçiş/geri dönüş planı hazırlanmalıdır.

### P1 - Stok rezervasyonunun yaşam süresi tamamlanmamış

`services/product-service/app/Services/StockSaga.php` stoğu rezervasyonda azaltır; sadece payment.failed ile geri artırır. Rezervasyon tablosunda expires_at yoktur. Terk edilmiş ödeme, kayıp callback veya DLQ'da kalan olay için otomatik mutabakat/süre aşımı işleyicisi bulunmadı. `PaymentController.php:19` belirsiz ödeme başlatmasını kalıcı olarak engeller, ancak bu durumu sağlayıcıyla uzlaştırıp sonuçlandıran bir iş bulunmuyor.

Sonuç: ödenmemiş bir sipariş stoğu süresiz tutabilir. Mutabakat, güvenli rezervasyon süresi ve operatör kurtarma işlemleri gerekir. Ödeme sağlayıcısına sorgulamadan belirsiz ödemede körlemesine stok iade edilmemelidir.

### P1 - Checkout ile stok olayının sözleşmesi uyumsuz

`OrderController.php` sepet kalem sayısına üst sınır koymaz. `StockSaga.php:16` data.items için max:100 uygular. İzole SQLite bellek veritabanında gerçek checkout denetleyicisi 101 kalem için **201** döndürdü ve 101 kalemli outbox olayı yazdı; aynı olay stok tüketicisinin doğrulamasından geçmedi.

Sonuç: API'nin kabul ettiği sipariş retry sonrası DLQ'ya gidebilir ve pending kalabilir. Sınır checkout/sepet katmanında aynı şekilde uygulanmalı, olay sözleşmesi için producer-consumer contract testi eklenmelidir.

### P1 - Dahili kimlik trafiği genel API rate limitine takılıyor

`services/user-service/app/Providers/RouteServiceProvider.php:28` genel API için kullanıcı/IP başına 60/dakika tanımlar. `/api/internal/catalog-access` aynı api grubundadır. `TrustProxies.php:15` güvenilir proxy tanımlamaz. Gateway herkese açık katalog GET isteklerinde bile kimlik servisine auth_request yapar. Bu rotada kullanıcı doğrulanmadığı için gateway konteynerinin IP'si ortak limit anahtarı olur.

İzole array cache ile gerçek HTTP middleware üzerinden 61 dahili katalog isteği çalıştırıldı: **60 x 204, 1 x 429**. Bu canlı ortama yük testi olarak gönderilmedi. Gateway auth_request 429'u normal yetkilendirme yanıtı olarak işleyemez; servis RemoteAuth da başarılı olmayan doğrulamayı 503'e çevirir.

Sonuç: makul katalog trafiği toplu hatalara neden olabilir. Dahili doğrulama için ayrı limit ve servis kimliği, güvenilir proxy politikası ve herkese açık GET'lerde gereksiz auth bağımlılığının kaldırılması gerekir. Korunan isteklerde gateway ve iş servisi aynı kimlik servisine tekrar sorgu yapar; sipariş durum güncellemesi ek admin middleware'i nedeniyle daha da fazla sorgu yapar.

### P1 - Eski uygulamada açık parolasız giriş rotası

`routes/web.php:115` `/dev-login` isteğinde `auth()->loginUsingId(2)` çağırır. Rotanın üzerinde kimlik doğrulama veya ortam koşulu bulunmuyor. Gateway'in eski uygulamaya catch-all yönlendirmesi bu yolu da kapsar. Kullanıcı 2 mevcutsa parolasız o hesap adına oturum açılabilir; hesabın admin olduğu varsayılmadı ve rota çalıştırılmadı.

Sonuç: bu rota kaldırılmadan ya da güvenli geliştirme koşuluyla sınırlandırılmadan ortam dış erişime açılmamalıdır.

### P2 - CORS iki katmanda aynı başlığı ekliyor

Nginx Access-Control-Allow-Origin ekler; Laravel HandleCors da aynı başlığı üretir. Canlı, salt okunur bir katalog GET isteğinde Origin başlığıyla **200** yanıtında `Access-Control-Allow-Origin: *` iki kez görüldü. Aynı origin'deki mağaza çalışabilir, fakat farklı origin'den browser API kullanımı bozulur.

Sonuç: CORS tek katmanın sorumluluğu olmalı; allowlist ve preflight/actual-response contract testleri eklenmelidir.

### P2 - Bazı bozuk mesajlar retry/DLQ yolunu bozuyor

`EventBroker.php:59` hata işleme bloğunda kontrol etmeden `$message->get('message_id')` çağırıyor. Aynı dosya product ve order servisinde bulunuyor. Kurulu php-amqplib ile message_id taşımayan AMQPMessage üzerinde bu çağrı **OutOfBoundsException** üretti.

Sonuç: bu tür bir mesajın işlem hatasında tüketici ack/retry yapamadan çıkabilir. Unacked mesaj yeniden teslim edilerek yeniden başlama döngüsü oluşturabilir. Metadata yokluğu da güvenle ele alınmalı; kalıcı bozuk mesaj doğrudan veya sınırlı denemeyle DLQ'ya ayrılmalıdır. Canlı kuyruğa bozuk mesaj enjekte edilmedi.

## Üretim ve ölçekleme eksikleri

- PHP Docker imajları `artisan serve` ile çalışıyor; üretim PHP-FPM/uygun process yönetimi, TLS ve kaynak limitleri planlanmamış.
- User servisi token iptali için yerel file cache volume'u kullanıyor. Bu tek hostta çalışabilir; farklı hostlara ölçeklemede ortak iptal/limit cache'i gerekir. Compose'daki sabit servis portları doğrudan replica artırmayı da sınırlar.
- JWT signing secret ortak environment üzerinden product ve order servislerine de veriliyor; bu servisler tokenı imzalamak yerine RemoteAuth kullanıyor. İmzalama anahtarının gereksiz dağıtılması güvenlik etki alanını büyütür. Broker'da da servis başına kullanıcı/ACL ayrımı yok.
- Sağlık rotaları sabit ok yanıtı veriyor; DB/broker hazır olma durumu, worker sağlığı, kuyruk gecikmesi, DLQ alarmı ve işlevsel SLO ölçülmüyor. Korelasyon ID'si var, ancak OrderController'ın ürün fiyatı HTTP çağrısı bu başlığı aktarmıyor; consumer loglarına olay korelasyonu bağlanmıyor. Merkezi loglar tam dağıtık izleme değildir.
- CI üç serviste PHP test/lint çalıştırır; Docker build, MySQL eşzamanlılık testi, gerçek AMQP kopma/retry/DLQ testi, frontend testi, sözleşme doğrulaması ve dağıtım pipeline'ı yok.
- Checkout'un sepet snapshot'ı transaction öncesi okunuyor; paralel checkout/sepet değişiklikleri için cart aggregate kilidi veya sürüm kontrolü ve MySQL concurrency testleri gerekli. Bu incelemede canlı eşzamanlılık testi yapılmadı.
- E-posta fonksiyonu Docker'da sürekli çalışan Python HTTPServer'dır; plandaki Python/Docker alternatifi olarak uygundur. Yönetilen FaaS, otomatik ölçekleme veya sıfıra ölçekleme gösterilmemiştir. SMTP gönderimiyle dedup kaydı arasında çökme penceresi bulunur.
- Gerçek iyzico sandbox sonucu önceki smoke testinde yerel CLI ile enjekte edilmiştir; provider callback'in uçtan uca çalıştığı kanıtlanmış değildir.

## Bağımlılık durumu

Laravel 10'un güvenlik desteği **4 Şubat 2025** tarihinde sona ermiştir. Order servisinin mevcut kilidine `composer audit --locked --no-dev` uygulanınca laravel/framework için güvenlik duyuruları döndü. Dört kayıt içinde aynı CRLF duyurusuna iki kaynak referansı vardır; dört ayrı benzersiz açık şeklinde yorumlanmamalıdır. Bu, her duyurunun uygulamada sömürülebilir olduğu anlamına gelmez; desteklenen sürüme geçiş ihtiyacını doğrular.

Promtail desteği **2 Mart 2026** tarihinde sona ermiştir. Yeni kurulumun bu bileşene dayanması sürdürülebilir değildir; Grafana Alloy gibi desteklenen toplayıcıya geçiş planlanmalıdır.

## Bu incelemedeki doğrulamalar

- Tüm mevcut servis testleri yeniden çalıştırıldı: **27 test / 108 assertion başarılı**. Bunların 6'sı iskelet örnek testi; 21'i işlevsel senaryolardır.
- Compose süreçleri çalışıyor; üç API, üç DB ve RabbitMQ sağlıkları healthy görünüyor. Bu yalnızca mevcut local çalışma anının kontrolüdür.
- Rate limit, 101 kalem sözleşme uyumsuzluğu ve eksik AMQP message_id bellek/proses seviyesinde izole doğrulandı; canlı iş verileri değiştirilmedi.
- CORS başlığı gerçek gateway yanıtında incelendi.
- Bağımlılık güvenlik duyuruları salt okunur sorgulandı.
- Kubernetes zorunluluğu, repo sayısı veya kullanılan programlama dili bir uygunluk koşulu olarak alınmadı.

## Önerilen sıra

1. Açık dev-login rotası, dahili rate limit ve checkout/olay sınır uyuşmazlığını düzeltin.
2. Rezervasyon süre aşımı, ödeme mutabakatı ve bozuk mesaj kurtarmasını tamamlayın.
3. Eski mağaza/Filament işlemlerini API'lere taşıyıp veri göçü ve geri dönüşü planlayın.
4. Desteklenen Laravel ve log toplayıcısına geçin; signing secret ve broker yetkilerini ayırın.
5. MySQL concurrency, broker hata senaryoları, iyzico sandbox ve API contract testlerini CI'ya ekleyin.
6. Üretim sunucusu, ortak cache, readiness/metrics/alarmlar ve servis başına dağıtımı tamamlayın.

## Resmi kaynaklar

- [Microsoft: Microservices architecture](https://learn.microsoft.com/en-us/azure/architecture/guide/architecture-styles/microservices)
- [Microsoft: Microservices data considerations](https://learn.microsoft.com/en-us/azure/architecture/microservices/design/data-considerations)
- [Laravel 10 support policy](https://laravel.com/framework/docs/10.x/releases)
- [Laravel framework security advisory](https://github.com/laravel/framework/security/advisories/GHSA-5vg9-5847-vvmq)
- [Grafana: Promtail EOL](https://grafana.com/docs/loki/latest/send-data/promtail/)
