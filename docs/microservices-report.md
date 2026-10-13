# IkuToys — Servise Dayalı Yazılım Raporu

13 Ekim 2026 | İnceleme, uygulama ve yerel doğrulama

## I. İş alanı ve başlangıç değerlendirmesi

IkuToys peluş oyuncak mağazasıdır. Başlangıç sistemi tek Laravel/MySQL uygulamasıydı. Kullanıcı, ürün, stok, sepet ve ödeme aynı kod ve veritabanında bulunuyordu. Sonradan eklenen servisler eski mağazayla paralel kalınca yalnız klasör ayrımı gerçek geçişi kanıtlamıyordu. Gerçek API, veri ve kuyruk davranışları incelendi. Ödev PDF’si bu sohbette bulunamadı; kullanıcının paylaştığı 16 maddelik istek esas alındı. PDF’ye özgü uygunluk doğrulanmadı.

## II. Son mimari ve bağımsızlık

Aktif commerce sistemi üç bağımsız Laravel 12 / PHP 8.3 servisine ayrıldı. User/Auth user_db üzerinde hesap/JWT/rol; Product product_db üzerinde kategori/ürün/görsel/stok; Order order_db üzerinde sepet/sipariş/fiyat snapshot/ödeme ve Saga sahibidir. Her servis kendi Composer kilidi ve migration’larına sahiptir. Servisler birbirlerinin tablolarına bağlanmaz. Ortak Dockerfile çalışma zamanı kurulumu sağlar; build arg yalnız ilgili servis kaynaklarını alır. Tek bir servisin yeniden derleme ve yeniden başlatması doğrulandı.

Nginx gateway tek uygulama API girişidir. Mağaza yalnız /api/v1 kullanır. JWT signing secret yalnız user-service’te bulunur. Diğer servisler güncel yetkileri internal key ile kimlik servisinden doğrular. Ayrı Redis ve DB hesapları kullanılır; broker hesaplarının izinleri de servis alanlarına ayrılmıştır. Katalog herkese açık olduğundan kimlik servisi kesintisinde çalışır; korunan işlemler güvenli biçimde 503 verir. Root Laravel uygulaması CMS ve tarihsel veri kaynağı olarak korunur; eski ticaret yazma yolları kapatılır. Bu nedenle bütün depo hâlâ geçiş izleri içerir, fakat aktif commerce süreci gerçek mikroservisler üzerinden çalışır.

## III. Tutarlılık ve Saga

Checkout en fazla 100 ürünün fiyatını private toplu Product API’sinden tek HTTP çağrısıyla alır, istemcinin toplamını kabul etmez. Sepet işlem sırasında değişmişse 409 döner. Sipariş, kalemler ve order.created olayı aynı yerel DB transaction’ında outbox’a yazılır. Yayıncı claim kilidi ve publisher confirm kullanır. Broker kesintisinde kayıt saklanır. Tüketiciler processed_events ile tekrarları eler; stok ID sırasıyla MySQL row lock altında ayrılır. İki müşterinin son birimi eşzamanlı alması testinde yalnız biri rezervasyon aldı.

Saga: pending → awaiting_payment → confirming → completed. Başarısız ödeme: awaiting_payment → compensating → compensated. Telafi ancak stock.released geldikten sonra tamamlanır. Tekrar iptal/olay stok sayısını ikinci kez değiştirmez. Ödeme başlamamış siparişler 30 dakika sonunda telafi edilir. Belirsiz provider sonucu veya yarım ödeme başlatma otomatik başarısız sayılmaz; retrieve ve operatör mutabakatı gerekir. Tüketici malformed olayı doğrudan DLQ’ya, geçici hatayı 10 saniyelik tekrarlarla en fazla beş denemeden sonra DLQ’ya taşır. Retry yayınını doğrulamadan özgün mesaj ack edilmez.

## IV. Gateway, UI, fonksiyon ve işletim

v1 ve v2 dış API sözleşmeleri OpenAPI JSON ile sunulur. Ürün v2 ek api_version/meta alanları verir. Mağazada kayıt/giriş, katalog/görseller, sepet, sipariş/akış detayları, iptal ve rol kısıtlı ürün/kategori/kullanıcı/kargo yönetimi vardır. Admin müşteri işlemlerini aynı servis API’leriyle yönetir. Üniversite, SSS ve diğer CMS sayfaları isteğe bağlı content konteynerinde korunur.

Sipariş tamamlanınca RabbitMQ notification tüketicisi handler.lambda_handler işlevini AWS’nin resmî Lambda Python 3.12 image’inde yerel Runtime Interface Emulator üzerinden çağırır. Gerçek invocation ve Mailpit mesajı doğrulandı. Bu yönetilen AWS FaaS dağıtımı değildir; bu gereksinim Partially satisfied olarak gösterilir. Yerel SQLite receipt normal tekrarları bastırır; bulutta kalıcı receipt altyapısı gerekir. SMTP ile DB receipt arasında atomik transaction olmadığı için mutlak exactly-once e-posta garantisi verilmez.

Compose bir komutla API, ayrı DB/cache, migration işleri, broker izin kurulumunu ve worker’ları açar. İlk kullanım için secret dosyası bir kez oluşturulur. JSON kayıtları Grafana Alloy üzerinden Loki’ye gider. Correlation ID gateway, servis HTTP çağrıları, outbox/message ve Lambda kayıtlarında taşınır. Sorguyla gerçek gateway izi bulundu.

## V. Sonuçlar ve teslim sınırları

43 PHPUnit testi ve 210 assertion geçti. 13 gerçek Compose entegrasyon kontrolü, ayrıca Newman ile 71 istek ve 207 assertion sıfır hata ile tamamlandı. Testler rol/invalid input, gerçek RabbitMQ Saga success/failure, stok iadesi, duplicate, broker/identity kesintisi, MySQL eşzamanlı stok yarışı ve DLQ içerir. Tarayıcıdan kayıt, sepet, checkout ve compensated sonucu görüldü. Ödeme sonuçları yalnız yerel CLI test aracıyla simüle edildi; gerçek ücret alınmadı.

Eski DB korunarak 9 kullanıcı, 5 kategori, 17 ürün ve 15 sipariş kendi servis import araçlarıyla eşlendi. Hash’ler korunur; eski pending siparişlerde yeni ücret veya otomatik iade başlatılmaz. Yeni mağaza bütün eski görsel tasarımı birebir kopyalamaz. Eksikler: gerçek iyzico sandbox ve dış HTTPS callback, AWS yönetilen dağıtımı, uzak GitHub Actions sonucu ve ödev PDF’si kontrolü. Ayrıntılı durum tablosu docs/compliance.md, doğrulama docs/verification.md, çalıştırma docs/microservices-setup.md, sunum docs/demo.md dosyalarındadır.

## VI. Kaynaklar ve yapay zekâ desteği

Microsoft Learn — Microservices Architecture Style: https://learn.microsoft.com/en-us/azure/architecture/guide/architecture-styles/microservices . Bağımsız servis sınırları, gateway ve veri izolasyonu bu projenin ayrı domain API/DB kararlarına uygulandı.

AWS — Database per service: https://docs.aws.amazon.com/prescriptive-guidance/latest/modernization-data-persistence/database-per-service.html . Uygulama hesapları yalnız kendi DB’sine erişir. Üç owner bağlantısı ve altı cross-DB erişim reddi gerçek MySQL’de doğrulandı.

Microsoft Learn — Data Considerations for Microservices: https://learn.microsoft.com/en-us/azure/architecture/microservices/design/data-considerations . Her alan kendi verisini yönetir; tutarlılık için servisler arası SQL join yerine API ve olaylar kullanılır. Ayrı fiziksel sunucu zorunluluğu ile ayrı veri sahipliği karıştırılmadı.

Microservices.io — Saga: https://microservices.io/patterns/data/saga.html ; Transactional Outbox: https://microservices.io/patterns/data/transactional-outbox.html . Sipariş ve stok işlemleri yerel transaction’lar ve telafi mesajlarıyla yürütülür; DB kaydı ile olay yayımlama arasındaki arıza outbox ile ele alınır.

AWS Lambda — Python container images: https://docs.aws.amazon.com/lambda/latest/dg/python-image.html . Resmî runtime, Runtime Interface Client ve yerel Runtime Interface Emulator kullanıldı. Yerel emülasyon ile yönetilen bulut dağıtımı ayrıldı.

Laravel 12: https://laravel.com/framework/docs/12.x/releases ; https://laravel.com/framework/docs/12.x/upgrade . Framework ve paketler desteklenen sürüme yükseltildi; mevcut uygulama yapısı korunarak regresyon testleri çalıştırıldı.

Grafana Alloy: https://grafana.com/docs/alloy/latest/reference/components/loki/loki.source.docker/ . Docker kayıt toplama Promtail yerine Alloy ile uygulandı.

iyzico Checkout Form: https://docs.iyzico.com/en/payment-methods/checkoutform/cf-implementation/cf-initialize ; https://docs.iyzico.com/en/payment-methods/checkoutform/cf-implementation/cf-retrieve . Callback alanı ödeme kanıtı sayılmaz; provider retrieve ve tutar/kimlik doğrulaması kullanılır. Sandbox canlı denemesi yapılmadı.

Yapay zekâ desteği bildirimi: Bu raporun araştırılması, mevcut kodun incelenmesi, düzeltmelerin uygulanması, test araçlarının ve belgelerin hazırlanmasında OpenAI Codex kullanıldı. Kaynaklar ve gerçek araç/test çıktıları incelendi; yapay zekâ çıktısı öğretmen onayı veya bağımsız doğrulama belgesi yerine geçmez. Ödev PDF’sine göre insan incelemesi ve yukarıda açıkça belirtilen dış ortam doğrulamaları gereklidir.
