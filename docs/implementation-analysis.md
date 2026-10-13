# IkuToys dönüşüm analizi ve uygulama kaydı

Kaynak: `C:\Users\fatih\Downloads\implementation_plan.md`. Bu belge teknik kapsam olarak incelendi; uygulama yetkisi kullanıcının planı sırayla uygulama talebinden gelir.

## İnceleme

- Ana uygulama Laravel 10, Livewire, Fortify, Filament ve Spatie Permission kullanıyor. Sipariş ve stok aynı veritabanında; modeller arasında doğrudan ilişkiler var.
- Üç bağımsız Laravel iskeleti zaten mevcut. Kullanıcı servisinde JWT denetleyicileri yazılmış, fakat rotalar, guard, rol tabloları ve profil alanları eksik. Laravel 10 için model cast tanımları da düzeltilmeli.
- Mevcut `compose.yaml` Sail ve mağazanın MySQL veritabanını çalıştırıyor. Yeni altyapı `compose.microservices.yaml` ile ayrı proje adı ve volume'larla kurulmalı. Ana `.env` değiştirilmeyecek.
- Nginx açık kaynak sürümü JWT'yi kendiliğinden doğrulamaz. Gateway `auth_request` ile kullanıcı servisine doğrulatacak; servisler de erişim ve rol kontrolü yapacak.
- Blade/Livewire bir SPA değildir. Ön yüz geçişi, mevcut mağaza ve Filament davranışları incelenerek yapılmalı; yalnızca API adresini değiştirmek yeterli değil.
- Saga'da `payment.failed` ardından hemen `compensated` yazmak hatalıdır. Stok servisi iadenin tamamlandığını bildirmeden kompanzasyon tamamlanmış sayılmamalı. Stok yetersizliği, zaman aşımı ve yinelenen/gecikmiş olaylar ayrıca ele alınmalı.
- Para tutarları istemciden güvenilir kabul edilmemeli. Ürün fiyatı sunucuda alınmalı, sipariş kaleminde snapshot tutulmalı. Servisler arası foreign key olmayacak.
- Iyzico callback sonucu sağlayıcıdan doğrulanmalı. Demo ödeme akışı gerçek ödeme olarak raporlanmamalı.
- Outbox ve tüketici deduplikasyonu veritabanı transaction'ları içinde tutulmalı. Publisher confirm, retry ve DLQ başarısızlıkları için test gerekli.
- Veri aktarımı ve geri dönüş planı kaynak belgede eksik. Yeni servislerin kurulması mevcut kullanıcıları, katalogu ve siparişleri otomatik taşımaz.

## Sıra ve doğrulama

1. Ayrı Compose, servis Dockerfile'ları, MySQL ve RabbitMQ, gateway; config ve sağlık kontrolü.
2. Kullanıcı servisi: JWT, v1/v2, roller, profil, migrations, seeder, korelasyon, OpenAPI ve erişim testleri.
3. Katalog ve stok servisi; CRUD, sayfalama, stok rezervasyonu, outbox.
4. Sipariş servisi; sepet, fiyat snapshot, idempotency, ödeme ve kalıcı Saga.
5. Gateway yetkilendirme ve CORS/rate limit testleri.
6. Olay sözleşmeleri, broker tüketicileri, retry/DLQ ve başarı/kompanzasyon testleri.
7. Olayla tetiklenen e-posta fonksiyonu.
8. Ön yüz ve yönetim ekranları, veri geçişi.
9. Merkezi log toplama ve dashboard.
10. Servis ve uçtan uca testler, Postman ve CI.
11. Diyagramlar, kurulum, rapor ve teslim kontrolü.

Tamamlanma yalnızca çalışan kod ve doğrulama sonucu ile işaretlenir. Altyapı iskeleti tüm dönüşümün tamamlandığı anlamına gelmez.

## Uygulama durumu

| Aşama | Durum | Kanıt / kalan iş |
|---|---|---|
| 1 Altyapı | Uygulandı | Üç servis/DB, RabbitMQ, gateway, bağımsız frontend Docker imajları ve Compose |
| 2 Kullanıcı | Uygulandı | JWT, v1/v2, profil ve rol API'leri, migration/seed, OpenAPI; 10 test |
| 3 Ürün | Uygulandı | CRUD, kategori, görsel URL'leri, stok Saga/outbox; 7 test |
| 4 Sipariş | Uygulandı; sağlayıcı testi bekliyor | Sepet, checkout, idempotency, Saga, iyzico adaptörü; 10 test |
| 5 Gateway | Uygulandı | Nginx auth_request, CORS, rate limit, korelasyon; config ve HTTP doğrulaması |
| 6 Mesajlaşma | Uygulandı | AMQP, publisher confirm, dedup, retry/DLQ; broker başarı/kompanzasyon smoke testi |
| 7 Fonksiyon | Uygulandı | Python/Docker runtime ve SMTP; yerel Mailpit e-postası |
| 8 Ön yüz | Kısmen uygulandı | Paralel servis mağazası, müşteri ve temel admin akışları; eski Filament'in tüm işlevleri taşınmadı |
| 9 Loglama | Uygulandı | JSON, Promtail/Loki/Grafana; Loki'den gerçek kayıt okundu |
| 10 Test/CI | Uygulandı; uzak CI çalıştırılmadı | 27 test/108 assertion, Postman ve GitHub Actions |
| 11 Rapor | Uygulandı | Mimari/kullanım/durum/sequence diyagramları, README, I-V PDF, teslim ve doğrulama kaydı |

Eski veri aktarımı, gerçek iyzico sandbox testi (anahtar/HTTPS callback), eksiksiz admin ekranı geçişi ve ödeme/stok süre aşımı mutabakat otomasyonu tamamlanmadı. Bu kayıt tam üretim dönüşümünün tamamlandığını iddia etmez.
