# Servise Dayalı Yazılım Tasarımı - Proje Durum Analizi

**Proje:** IkuToys
**Tarih:** 2 Ekim 2026

## 📌 Genel Değerlendirme (Kritik Durum)
Şu anki proje (**IkuToys**), Livewire ve Blade kullanılarak geliştirilmiş, son kullanıcı için harika çalışan, Docker altyapısı (Sail) kurulu ancak **"Monolitik" (Tek Parça)** bir e-ticaret (oyuncak/bilet) sistemidir.

Proje yönergesinde sistemin **Mikroservis (Microservices)** mimarisinde olması istenmektedir. Yani uygulamanın tek parça halinde değil; API Gateway, Mesaj Kuyrukları (RabbitMQ/Kafka) ve ayrı veritabanlarına sahip bağımsız servisler şeklinde tasarlanması gerekmektedir. Şu an arayüz (frontend) ve Docker kısımları istenenleri büyük ölçüde karşılıyor olsa da, mimari (backend) yönergenin ana hedefi olan yapıda değildir.

---

## 📊 İstenen Özellikler ve Projedeki Mevcut Durum

| Bölüm & Madde | Yönergede İstenen | Senin Projende Olan / Ne Yaptın? | Durum / Puan |
| :--- | :--- | :--- | :--- |
| **I. Analiz ve Servis Ayrıştırma** | | | |
| Proje Tanımı ve Kapsamı | Problemin bağlamı, aktörleri ve kısıtları açıklanmalı. | Projenin genel işleyişi `README` ve dokümanlarda belli ama Word formatında yazılı bir raporun yok. | ❌ %0 (Rapora yazılmalı) |
| Kullanım Durumları (Use Case) | En az 5 Use Case diyagramı ve metin açıklaması. | Projede veya dokümanlarda çizilmiş bir Use Case diyagramı bulunmuyor. | ❌ %0 (Çizilecek) |
| Durum Diyagramı (State Diagram) | Sipariş vb. bir ana varlığın durum geçiş diyagramı. | Böyle bir diyagram mevcut değil. | ❌ %0 (Çizilecek) |
| **Servis Ayrıştırma (KRİTİK)** | Sistem **en az 3 bağımsız servise** ayrılmalı ve her servisin **kendi veritabanı** olmalı. | Sistem tek parça (monolit) bir Laravel projesi. 3 ayrı servis ve 3 ayrı veritabanı yok. Sadece 1 adet ortak MySQL var. | ❌ %0 (Mimarinin değişmesi lazım) |
| Etkileşim Kararları | Servisler arası senkron/asenkron iletişim kararları. | Servisler ayrılmadığı için aralarındaki iletişim kurguları da yok. | ❌ %0 |
| **II. API Tasarımı ve Güvenlik** | | | |
| API-First Tasarım | Servisler kodlanmadan önce OpenAPI (Swagger) tasarlanmalı. | Swagger/OpenAPI dokümantasyonu projede yok. | ❌ %0 |
| REST Uygunluğu | HTTP metotları ve API standartlarının tutarlı kullanımı. | Arayüz direkt Laravel Web Route'ları üzerinden çalışıyor. Bir API katmanı (REST) kullanılmamış. | ❌ %0 |
| Güvenlik (JWT & Rol) | JWT ile kimlik doğrulama ve en az 2 rol ile yetkilendirme. | Admin ve müşteri rollerin var ancak JWT yerine Laravel'in klasik Session (Oturum) yapısı kullanılmış. | ⚠️ %30 (Rol var, JWT yok) |
| Versiyonlama | En az bir uç noktada (endpoint) API v1 ve v2 sürümleri olmalı. | Projede herhangi bir API versiyonlaması yok. | ❌ %0 |
| **III. Mimari ve Uygulama** | | | |
| Mimari Diyagram | Tüm servisleri ve gateway'i gösteren genel diyagram. | Mimari çizim raporu yok. | ❌ %0 |
| API Gateway | İsteklerin tek bir API Gateway üzerinden geçmesi. | Bir Gateway kullanılmamış, arayüz direkt monolitik yapıya bağlı. | ❌ %0 |
| Asenkron İletişim | RabbitMQ veya Kafka ile asenkron mesaj kuyruğu. | Projede RabbitMQ veya Kafka bulunmuyor. | ❌ %0 |
| Saga Pattern | Hata anında geri alma (telafi) mekanizması. | Dağıtık bir sistem olmadığı için Saga deseni uygulanmamış. | ❌ %0 |
| Serverless | En az bir Serverless (Sunucusuz) fonksiyon işlevi. | Projede serverless bir fonksiyon (AWS Lambda vb.) yok. | ❌ %0 |
| **Dağıtım (Docker Compose)** | Sistemin Docker Compose ile tek komutta çalışması. | `compose.yaml` dosyan (Laravel Sail) mevcut ve `docker compose up -d` ile sorunsuz ayağa kalkıyor! | ✅ **%100 (Harika!)** |
| **IV. Test ve Operasyon** | | | |
| Postman Testleri | Uç noktalar için Postman test koleksiyonu hazırlanması. | Postman koleksiyon dosyası bulunmuyor. | ❌ %0 |
| Sürekli Entegrasyon (CI/CD) | Testlerin GitHub Actions üzerinde otomatik çalışması. | Projende `.github/workflows` klasörü ve eylemleri yok. | ❌ %0 |
| Test Vakaları (En az 5) | Kritik iş akışı için en az 5 test vakasının raporda tablolanması. | Kod içinde çok güzel yazılmış testlerin (`CartFlowTest`, `CheckoutFeatureTest`) var. Sadece Word raporunda tabloya dökmen gerekiyor. | ⚠️ %50 (Rapora eklenecek) |
| Loglama | Merkezi loglama ve istek takibi için "Korelasyon ID"si. | Sadece varsayılan Laravel logları var, korelasyon ID'si içeren merkezi bir sistem yok. | ❌ %0 |
| **V. Web / Mobil Portal** | | | |
| Arayüz Geliştirme | Basit bir web/mobil arayüz geliştirilmeli (Teknoloji serbest). | Blade ve Livewire ile geliştirilmiş mükemmel, interaktif bir arayüz var! | ✅ **%100** |
| API Gateway Erişim | Arayüz doğrudan değil, Gateway üzerinden erişmeli. | Monolitik olduğu için doğrudan kod üzerinden haberleşiyor. | ❌ %0 |
| İstenen Ekranlar | Giriş/Kayıt, Listeleme, Ana Akış, Yönetim Ekranı. | İstenen tüm ekranlar mevcut (Admin paneli, Sepet akışı, Kullanıcı Girişi vb.). | ✅ **%100** |
| Hata / Telafi Gösterimi | İşlem başarısız olursa geri alındığının arayüzde gösterimi. | Sepet iptal, ödeme başarısızlıkları ve stok geri alma senaryoların projede (İyzico altyapısıyla) var. | ✅ **%100** |

---

## 🚀 Acil Eylem Planı (Yapılması Gerekenler)

Geçer not alabilmek ve sistemi yönergedeki "Servise Dayalı (Microservices)" formata getirmek için şu adımları uygulamalısın:

1. **Projeyi 3 Servise Parçalamak:** 
   Monolitik yapıyı mantıksal ve fiziksel olarak bölmen lazım. Örneğin;
   - `User/Auth Servisi` (Üyeler ve Kimlik Doğrulama)
   - `Product/Inventory Servisi` (Oyuncaklar ve Stok)
   - `Order/Payment Servisi` (Sipariş ve İyzico Ödeme)
   *(Her birinin kendi veritabanı olmalıdır.)*

2. **Mesaj Kuyruğu (RabbitMQ / Kafka) Entegrasyonu:** 
   Sipariş oluşturulduğunda diğer servise stok düşme bilgisini iletmek gibi senaryolar için RabbitMQ kullanılmalı.

3. **API Gateway ve JWT:** 
   Livewire (Arayüz) sistemi isteklerini direkt yapmak yerine JWT token ile bir API Gateway üzerinden ilgili backend servisine yönlendirmeli.

4. **Raporlama (Word Dokümanı):** 
   Hocanın verdiği `SDYT_Proje_Rapor_Sablonu.docx` taslağına projenin mimari diyagramlarını (UML, Use Case, State Diagram) ve test tablolarını eklemelisin.
