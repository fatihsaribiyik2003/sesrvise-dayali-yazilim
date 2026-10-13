# Gereksinim ve kanıt tablosu — 13 Ekim 2026

Bu tablo kullanıcının paylaştığı 16 maddelik istek ve implementation_plan.md içindir. Ödev PDF’si mevcut eklerde bulunamadığından öğretmenin özgün belgesine birebir uygunluk **Not verified** olarak kalır. “Satisfied” yerel uygulama ve belirtilen test kapsamını ifade eder; üretim sertifikası değildir.

| Gereksinim | Durum | Uygulama ve doğrulama kanıtı | Eksik / düzeltme veya sonraki doğrulama |
|---|---|---|---|
| Resmî kaynak araştırması | Satisfied | architecture.md ve rapordaki Microsoft, AWS, Microservices.io kaynakları; kod ve runtime karşılaştırması | PDF’ye özgü hükümler ayrıca kontrol edilmeli |
| En az 5 kullanım senaryosu ve diyagram | Satisfied | architecture.md: kayıt, katalog, sepet, checkout, ödeme, takip, ürün/rol yönetimi; Mermaid aktör diyagramı | Ödeme sağlayıcısı davranışı aşağıdaki kapsamla sınırlı |
| Ana varlık durum diyagramı | Satisfied | architecture.md sipariş durumları; gerçek completed/compensated/rejected akışları integration-test.py | Belirsiz ödeme manuel mutabakat gerektirir |
| En az 3 bağımsız servis | Satisfied | Her services/*-service kendi Composer lock, bootstrap, migration ve iş modeline sahip; ayrı Docker build ve product restart doğrulandı | Ortak Compose geliştirme kolaylığıdır; her işlevin hiçbir bağımlılığı olmayacağı anlamına gelmez |
| Ayrı DB, kullanıcı ve migration | Satisfied | compose.microservices.yaml: user_db/user_svc, product_db/product_svc, order_db/order_svc; ayrı kalıcı hacimler; migration init işleri başarılı | Eski CMS yalnız kendi eski DB’sini kullanır; yeni servis DB’lerine erişmez |
| Tek gateway / frontend API adresi | Satisfied | Yalnız gateway uygulama portu yayınlar; frontend fetch('/api/v1'); Postman 71 gerçek gateway isteği | Mailpit/RabbitMQ/Grafana yerel yönetim arayüzleri uygulama API’si değildir |
| HTTP / async seçim gerekçesi | Satisfied | architecture.md; fiyat/JWT HTTP, stok/sipariş RabbitMQ; broker kesintisinde outbox saklandı ve geri oynatıldı | Korunan işlemler user-service bağımlılığı nedeniyle kesintide 503 |
| OpenAPI ve tutarlı REST hataları | Satisfied | Üç openapi.json; /api/docs/* 200; Newman JSON ve kesin durum kodu kontrolleri geçti | Koleksiyon negatif sözleşme kontrollerini, integration-test.py pozitif iş akışlarını kapsar |
| JWT ve en az 2 rol | Satisfied | admin/customer; 401/403, token refresh/logout ve son admin koruması testleri; admin UI ve müşteri UI farklı | CMS eski oturumları içerik yönetimi için ayrı tutulur |
| v1 ve v2 | Satisfied | Ürün v2 api_version/meta; v1 standart sayfalama; iki sürüm Newman ve entegrasyon kontrolü | Sürümlerin her uç noktada farklı işlev sunması gerekmiyor |
| Mimari ve başarı/hata sequence diyagramı | Satisfied | architecture.md üç Mermaid diyagramı; gerçek Saga olayları ve geçişler | iyzico akış çizimi tasarım sözleşmesidir, sandbox ödeme kanıtı değildir |
| Gerçek RabbitMQ ve Saga telafisi | Satisfied | runtime-evidence.json; success/failure, iptal, yetersiz stok ve MySQL son stok yarışı; gerçek DB değişimleri | Ödeme sonucu yalnız local CLI test aracında simüle edildi |
| Outbox / ack / tekrar / DLQ / dedup | Satisfied | claim kilidi, publisher confirm, processed_events; gerçek event replay stok değiştirmedi; malformed doğrudan DLQ, transient 5 deneme sonra DLQ | Test DLQ kayıtları saklanır; düzeltmeden rastgele replay yapılmaz |
| Gerçek serverless işlev | Partially satisfied | AWS Lambda Python 3.12 resmî runtime/RIE; handler.lambda_handler; RabbitMQ consumer tetikledi ve Mailpit’e gönderdi | Yerel emülasyon AWS’nin yönetilen FaaS dağıtımı değildir; bulut hesabı, kalıcı receipt store ve gerçek SMTP ile dağıtım henüz doğrulanmadı |
| Tek komut Compose açılışı | Satisfied | up -d --build --wait; DB/cache readiness, migrate init ve broker-init otomatik; mevcut veriler korunarak başarıyla çalıştı | İlk kullanımda özel .env oluşturulmalı; sıfırdan boş-volume senaryosu ayrıca CI’de çalıştırılacak |
| Postman her dış uç noktada test | Satisfied | docs/postman-collection.json: 71 istek, 207 assertion, 0 hata; register/login invalid, protected 401, public 200, callback 404 | Gerçek sağlayıcı başarısı ayrı sandbox kontrolü gerektirir |
| GitHub Actions | Not verified | .github/workflows/microservices.yml: PHP 8.3 matrix, Compose entegrasyon, Newman ve artefaktlar | Bu sohbette uzak GitHub çalıştırması yapılmadı; aynı yerel kontroller geçti |
| En az 5 kritik workflow testi | Satisfied | 43 PHPUnit testi/210 assertion; 13 entegrasyon kontrolü; invalid/unauthorized/compensation/concurrency/outage | SQLite testleri MySQL yarış testinin yerine kullanılmadı |
| Merkezi log ve correlation | Satisfied | Gateway, iç HTTP, olay, tüketici ve Lambda kimliği; Alloy → Loki; smoke korelasyonuyla sorgu HTTP 200 ve 1 stream | Üretim log saklama süresi ve erişim politikası dağıtımda seçilmeli |
| UI kayıt/giriş/listeler/iş akışı/admin | Satisfied | Tarayıcıdan kayıt, sepet, sipariş, iptal ve compensated geçişleri görüldü; admin API CRUD ve admin ekranı | Eski mağazanın tüm görsel tasarımı birebir kopyalanmadı; CMS sayfaları content profiliyle korunur |
| Başarı/hata/telafi görünür | Satisfied | Sipariş listesinde completed/rejected/compensated ve Akış detayları; gerçek tarayıcı telafi kaydı | Sağlayıcı yapılandırılmadıysa ödeme başlatma açık 503 verir |
| Eski verilerin korunması | Satisfied | Salt okunur export; 9 kullanıcı, 5 kategori, 17 ürün, 15 tarihsel sipariş import; eski DB değiştirilmedi | Tarihsel pending siparişler legacy_pending: otomatik ücret/iade yok; ayrıca mutabakat gerekir |
| Dokümantasyon ve AI bildirimi | Satisfied | README, setup, architecture, verification, rapor, demo ve kaynaklar güncellendi | PDF’ye göre son değerlendirme PDF geldikten sonra yapılmalı |
| Gerçek iyzico sandbox işlemi | Not verified | Sağlayıcı initialize/retrieve, tutar/kimlik doğrulama kodu ve sahte yanıt testleri mevcut | Sandbox anahtarları ve dış HTTPS callback sağlanınca gerçek işlem denenmeli |
