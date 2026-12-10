# IkuToys — Servis Tabanlı E-Ticaret Mimarisi (BSM 514)

**Geliştirici:** Mehmet Fatih Sarıbıyık  
**Proje Deposu:** [https://github.com/fatihsaribiyik2003/sesrvise-dayali-yazilim](https://github.com/fatihsaribiyik2003/sesrvise-dayali-yazilim)  
**Proje Raporu:** [Word (.docx)](output/report/ikutoys-proje-raporu.docx) · [PDF (.pdf)](output/report/ikutoys-proje-raporu.pdf)

---

## 1. Mimari Özet

IkuToys, çevrimiçi bir peluş oyuncak mağazasının kimlik yönetimi, ürün kataloğu, sepet, idempotent sipariş oluşturma, **iyzico 3D Secure** ödeme doğrulama, **RabbitMQ + Transactional Outbox + Koreografi Saga** stok tutarlılığı ve **AWS Lambda (Python 3.12 RIE)** serverless bildirim süreçlerini yürüten mikroservis tabanlı bir sistemdir.

| Bileşen | Teknoloji | Veritabanı / Kuyruk Sahipliği | Açıklama |
|---|---|---|---|
| **API Gateway** | Nginx 1.28 | — | Tek giriş noktası (`:8088`), `auth_request`, `30r/s` hız sınırı, `X-Correlation-ID` |
| **Web Portalı (SPA)** | HTML5 / CSS3 / Vanilla JS | — | Yalnızca API Gateway (`/api/v1`) ile konuşan mağaza ve `/admin` yönetim paneli |
| **`user-service`** | PHP 8.3 / Laravel 12 | `user_db` (`user_svc`) + `user-cache` | JWT kimlik doğrulama, `customer` / `admin` / `superAdmin` RBAC, son admin koruması |
| **`product-service`** | PHP 8.3 / Laravel 12 | `product_db` (`product_svc`) + `product-cache` | Katalog (`v1`/`v2`), iç toplu fiyat API'si, satır kilitli (`FOR UPDATE`) stok rezervasyonu/telafisi |
| **`order-service`** | PHP 8.3 / Laravel 12 | `order_db` (`order_svc`) + `order-cache` | Sepet, `X-Idempotency-Key` checkout, fiyat snapshot, iyzico 3DS, Saga geçişleri ve kargo |
| **Olay Omurgası** | RabbitMQ 3.13 | `ikutoys.events` (topic) + `ikutoys.dead` | Transactional Outbox (publisher confirm), 10 sn TTL 5 deneme retry ve servis bazlı DLQ |
| **Serverless Bildirim** | AWS Lambda Python 3.12 | SQLite (`notifications.sqlite`) + Mailpit | `order.completed` olayında mükerrer korumalı sipariş onay e-postası gönderimi |
| **Merkezi Loglama** | Grafana Alloy + Loki + Grafana | `loki-data` (`observability` profili) | Konteyner loglarının toplanması ve `X-Correlation-ID` ile uçtan uca çağrı izleme |

---

## 2. Tek Komutla Kurulum ve Çalıştırma

### Ön Koşullar
* **Docker Desktop** (Linux konteynerleri ve Docker Compose v2 aktif)
* **Python 3.10+** (yalnızca ilk kurulumda yerel gizli anahtar dosyasını üretmek ve entegrasyon betiğini çalıştırmak için)

### Adım 1: Ortam Anahtarlarını Oluşturun (İlk Kurulumda Bir Kez)
```powershell
python scripts/init-microservices-env.py --port 8088
```
> Bu komut yerel `.env.microservices` dosyasını kriptografik rastgele parolalarla üretir (mevcut dosya varsa üzerine yazmaz). Yönetici giriş parolası (`ADMIN_PASSWORD`) yerel `.env.microservices` dosyasından okunabilir (`ADMIN_EMAIL=admin@example.com`).

### Adım 2: Tüm Sistemi Tek Komutla Ayağa Kaldırın
```powershell
docker compose --env-file .env.microservices -f compose.microservices.yaml up -d --build --wait --wait-timeout 240
```
Merkezi loglama bileşenlerini (**Grafana Alloy + Loki + Grafana**) de aynı tek komutla birlikte başlatmak için `--profile observability` parametresini ekleyebilirsiniz:
```powershell
docker compose --env-file .env.microservices -f compose.microservices.yaml --profile observability up -d --build --wait --wait-timeout 240
```
Tüm veritabanı şema kurulumları (`*-migrate`), başlangıç verileri (`db:seed`) ve RabbitMQ kullanıcı/izin tanımları (`broker-init`) sağlık kontrolleri eşliğinde otomatik tamamlanır.

---

## 3. Erişim Adresleri ve Canlı OpenAPI Sözleşmeleri

Domain mikroservisleri, MySQL veritabanları, Redis önbellekleri ve AWS Lambda çalışma zamanı dış ağa kapalıdır; tüm uygulama trafiği API Gateway üzerinden geçer:

* **Web Portalı (Müşteri Vitrini):** http://localhost:8088/
* **Yönetim Paneli (`admin` / `superAdmin`):** http://localhost:8088/admin
* **Gateway Sağlık Kontrolü:** http://localhost:8088/health
* **OpenAPI 3.0.3 Sözleşmeleri (Canlı JSON):**
  * User Service: http://localhost:8088/api/docs/user
  * Product Service: http://localhost:8088/api/docs/product
  * Order Service: http://localhost:8088/api/docs/order
* **Yerel Gözlem / Doğrulama Arayüzleri (`127.0.0.1` ile sınırlı):**
  * Mailpit (Lambda onay e-postaları): http://localhost:8025
  * RabbitMQ Management: http://localhost:15672
  * Grafana (`--profile observability` açıkken): http://localhost:3000

### iyzico 3D Secure Sandbox Yapılandırması (İsteğe Bağlı Canlı Ödeme)
Canlı 3DS ödeme adımı için `.env.microservices` dosyasında `IYZICO_API_KEY`, `IYZICO_SECRET_KEY` ve dış erişime açık HTTPS `IYZICO_CALLBACK_URL` (`https://<adres>/api/payment/callback`) alanlarını doldurup `order-service` konteynerini yenilemeniz yeterlidir.

---

## 4. Otomatik Testler ve Doğrulama

| Katman | Kapsam | Komut / Kanıt |
|---|---|---|
| **PHPUnit Birim & Özellik Testleri** | 3 servis, **43 test / 210 assertion** | [docs/test-results/](docs/test-results) |
| **Veritabanı İzolasyon Testi** | 3 sahip erişimi + 6 çapraz erişim reddi (**9/9**) | `scripts/check-database-isolation.php` |
| **Sistem & Saga Entegrasyon Testi** | RabbitMQ, Outbox, kesinti, son stok yarışı, DLQ (**13 kontrol**) | `python scripts/integration-test.py` |
| **Postman Sözleşme & Demo Testleri** | **71 istek / 207 assertion** + **42 istek / 45 assertion** | `docs/postman-collection.json`, `docs/postman-demo-collection.json` |

### Testleri Yerelde Çalıştırma

**1. Veritabanı izolasyon kontrolü (her 3 servis için):**
```powershell
foreach ($svc in 'user-service','product-service','order-service') {
    Get-Content -Raw scripts/check-database-isolation.php | docker compose --env-file .env.microservices -f compose.microservices.yaml exec -T $svc php
}
```

**2. Gerçek MySQL + RabbitMQ + Saga + Outbox + DLQ entegrasyon testi:**
```powershell
python scripts/integration-test.py
```

**3. Newman / Postman API sözleşme koleksiyonu (71 istek / 207 assertion):**
```powershell
docker run --rm --network ikutoys-microservices_services -v "${PWD}/docs:/etc/newman:ro" postman/newman:alpine run /etc/newman/postman-collection.json --env-var baseUrl=http://gateway --delay-request 150
```

**4. Servis bazlı PHPUnit testleri (Docker üzerinde PHP 8.3 ile):**
```powershell
foreach ($svc in 'user-service','product-service','order-service') {
    docker build --target test --build-arg SERVICE_PATH=services/$svc -f infra/php/Dockerfile -t ikutoys-$svc-test .
    docker run --rm ikutoys-$svc-test php artisan test
}
```

---

## 5. Ek Teknik Dokümantasyon

* [Detaylı Kurulum ve Operasyon Notları](docs/microservices-setup.md)
* [Mimari ve Sekans Diyagramları](docs/architecture.md)
* [Yönerge Uyumluluk Matrisi](docs/compliance.md)
* [Doğrulama ve Test Kanıtları](docs/verification.md)
* [Canlı Savunma / Demo Adımları](docs/demo.md)
* [GitHub Actions CI İş Akışı](.github/workflows/microservices.yml)

### Sistemi Durdurma
```powershell
docker compose --env-file .env.microservices -f compose.microservices.yaml --profile observability stop
```
*(Verileri koruyarak konteynerleri durdurur; tamamen kaldırmak için `down`, kalıcı veritabanı hacimleriyle birlikte sıfırlamak için `down -v` kullanılır.)*
