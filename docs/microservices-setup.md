# Mikroservis kurulumu ve çalıştırma

Docker Desktop Linux konteynerleri gerekir. PHP 8.3 ve Laravel 12 konteynerde bulunur; host PHP 8.1 ile yeni uygulama çalıştırılamaz. Python 3.12+ yalnız yardımcı scriptler içindir.

İlk kurulumda yerel secret dosyasını bir kez oluşturun:

```powershell
python scripts/init-microservices-env.py --port 8088
```

Bu script var olan .env.microservices dosyasını değiştirmez. ADMIN_EMAIL/ADMIN_PASSWORD ile yönetici girişi yapılır. Parolayı yalnız kendi bilgisayarınızda dosyadan okuyun. Git’e eklemeyin. Mevcut DB hacimlerinin parolalarını rastgele yeniden oluşturmayın.

Sistemin tek açılış komutu:

```powershell
docker compose --env-file .env.microservices -f compose.microservices.yaml up -d --build --wait --wait-timeout 240
```

Migration ve broker kullanıcı/izin kurulumları Compose init işleriyle otomatik çalışır. Mağaza http://localhost:8088/ adresindedir. Uygulama API’leri yalnız gateway’den erişilir; DB, cache, AMQP, Lambda ve domain servis portları host’a yayınlanmaz. Yönetim ekranları localhost ile sınırlıdır: RabbitMQ 15672, Mailpit 8025, Grafana 3000.

Merkezi logları açın:

```powershell
docker compose --env-file .env.microservices -f compose.microservices.yaml --profile observability up -d loki alloy grafana
```

Eski üniversite/SSS/başvuru/CMS sayfaları korunur. Eski Sail MySQL 3308 portunda çalışırken isteğe bağlı içerik konteynerini açın:

```powershell
docker compose --env-file .env.microservices -f compose.microservices.yaml --profile content up -d --build content-service
```

İçerik servisi kökteki .env ve eski veritabanını kullanır; yeni commerce tablolarına erişmez. Gateway üzerinden /hakkimizda, /universiteler, /sss ve mevcut içerik yönetim sayfalarını sunar. Ticaret için eski Livewire/Filament yazma yolları kapatılır/yeni mağazaya yönlenir. İçerik profili için eski DB ve .env gereklidir; yeni mikroservis kurulumu bunlara bağımlı değildir.

## Testler

PHPUnit Docker imajı örneği; user/product/order için SERVICE_PATH değerini değiştirin:

```powershell
docker build --target test --build-arg SERVICE_PATH=services/order-service -f infra/php/Dockerfile -t ikutoys-order-test .
docker run --rm ikutoys-order-test php artisan test
python scripts/integration-test.py
```

Entegrasyon scripti yalnız local/test ortamında çalıştırılmalı: test kayıtları oluşturur, kimlik servisini ve broker’ı geçici durdurur, finally ile geri açar. Gerçek ödeme almaz. Test kayıtları ve DLQ kanıtları tutulur. Yalnız Saga sonucu yerel ve korumalı CLI aracından simüle edilir; üretimde SAGA_TEST_MODE ile bile APP_ENV=production buna izin vermez.

Postman koleksiyonunu boş token ile çalıştırın. Windows PowerShell:

```powershell
docker run --rm --network ikutoys-microservices_services -v "${PWD}/docs:/etc/newman:ro" postman/newman:alpine run /etc/newman/postman-collection.json --env-var baseUrl=http://gateway --delay-request 150
```

OpenAPI JSON: /api/docs/user, /api/docs/product, /api/docs/order. Postman uç nokta/sözleşme kontrolleridir; pozitif yetkili iş akışları integration-test.py ile test edilir. CI aynı testleri çalıştıracak şekilde yapılandırılmıştır; uzak çalıştırma ayrıca kontrol edilmelidir.

## Ödeme ve kurtarma

Gerçek iyzico için sandbox anahtarları ve dış HTTPS IYZICO_CALLBACK_URL=/api/payment/callback gereklidir. Kimlik numarası yalnız provider initialize çağrısına gönderilir, saklanmaz. Kart bilgisi sağlayıcının hosted sayfasında girilir. Yapılandırma eksikse 503; başlamış belirsiz ödeme için tekrar başlatma 409 verir.

Ödeme başlamamış sipariş 30 dakika sonunda otomatik telafi edilir. Product rezervasyonları 35 dakika sonunda order sahibi servisten mutabakat ister. Provider token varsa retrieve ile doğrulanır; belirsiz sonuç stoğu otomatik bırakmaz. Özel operatör komutu:

```powershell
docker compose --env-file .env.microservices -f compose.microservices.yaml exec order-service php artisan payments:resolve ORDER_UUID
```

Token secret prompt ile alınır; provider doğrulanmadan durum değiştirilmez. Eski import edilmiş pending siparişler otomatik finansal akışa alınmaz.

AWS Lambda Python 3.12 resmî image’i yerelde RIE ile çalışır. Trigger RabbitMQ order.completed tüketicisidir. Bu doğrulama yönetilen AWS dağıtımı anlamına gelmez. SQLite receipt hacmi yerel dayanıklılık sağlar; bulut dağıtımında kalıcı servis/EFS gerekir. SMTP ile receipt yazımı dağıtık transaction değildir: gönderim sonrası çökmede tekrar mail ihtimali vardır; Message-ID sabittir, mutlak exactly-once SMTP iddiası yoktur.

## Veri aktarımı ve bağımsız dağıtım

Kökteki commerce:export eski DB’yi salt okunur JSON’a aktarır. tmp/commerce-export özel veridir ve Git dışında tutulur. Servisler legacy:import-users, legacy:import-catalog ve legacy:import-orders komutlarıyla kendi DB’lerine yazar; user-map/product-map kimlikleri açıkça eşler. Aynı import yeniden çalıştırılınca servis düzenlemeleri ezilmez. SKU boşsa LEGACY-ID atanır; tarihsel ürün adı boşsa export kataloğundan tamamlanır. Eski DB silinmez.

Bir servisi tek başına derleyin/yeniden başlatın:

```powershell
docker compose --env-file .env.microservices -f compose.microservices.yaml build product-service
docker compose --env-file .env.microservices -f compose.microservices.yaml up -d --no-deps product-service product-consumer product-publisher product-recovery
```

Veriyi koruyarak durdurma: docker compose ... stop. Yeniden açma: up -d --wait. down -v kalıcı veriyi siler ve normal kurulum adımı değildir.

DB izolasyonu kanıtını tekrar üretmek için her domain serviste aşağıdaki salt okunur kontrol çalıştırılır (user-service yerine product-service/order-service de kullanın):

```powershell
Get-Content -Raw scripts/check-database-isolation.php | docker compose --env-file .env.microservices -f compose.microservices.yaml exec -T user-service php
```

Sonuçlar docs/database-isolation-evidence.txt içindedir. Gateway kendi sağlık kontrolünü kullanır; açılış için tüm domain API’lerinin sağlıklı olmasını beklemez. Böylece bir domain arızalıyken diğerlerinin çalışması engellenmez. Compose --wait, seçilen tüm servislerin sonuçlarını yine raporlar.
