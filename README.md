# IkuToys — servis tabanlı mağaza

Proje deposu: [fatihsaribiyik2003/sesrvise-dayali-yazilim](https://github.com/fatihsaribiyik2003/sesrvise-dayali-yazilim).

Öğretim üyesinin şablonuna göre hazırlanmış Türkçe proje raporu: [Word](output/report/ikutoys-proje-raporu.docx) ve [PDF](output/report/ikutoys-proje-raporu.pdf). Kaydedilmiş yerel test çıktıları [docs/test-results](docs/test-results) dizinindedir.

Kişisel veri içeren eski SQL yedeği ve özel ortam dosyaları bu depoya dahil edilmez. Mikroservislerin yeni kurulumu kendi migration/seed işleriyle yapılır. Aşağıdaki eski CMS notlarındaki SQL yedeğini geri yükleme adımı, yalnız o yedeğe yerel olarak sahip olunan eski ortam için geçerlidir.

Aktif ticaret sistemi Laravel 12 / PHP 8.3 ile üç bağımsız serviste çalışır: User/Auth, Product ve Order. Her servis kendi DB, cache, migration ve Composer kilidine sahiptir. Tek uygulama girişi Nginx gateway’dir. Stok ve sipariş akışı RabbitMQ, transactional outbox ve Saga telafisi kullanır.

İlk kullanım: `python scripts/init-microservices-env.py --port 8088` özel secret dosyasını oluşturur; mevcut dosyayı değiştirmez. Ardından tek açılış komutu:

```powershell
docker compose --env-file .env.microservices -f compose.microservices.yaml up -d --build --wait --wait-timeout 240
```

Mağaza: http://localhost:8088/ — yönetici bilgileri özel .env.microservices içindedir. Domain API ve DB portları dışarı yayınlanmaz. İlk migration ve broker izin kurulumu otomatik yapılır.

[Kurulum/test komutları](docs/microservices-setup.md), [araştırmaya dayalı karar](docs/microservices-decision.md), [mimari ve sequence diyagramları](docs/architecture.md), [kanıtlı gereksinim tablosu](docs/compliance.md), [doğrulama sonuçları](docs/verification.md), [sunum adımları](docs/demo.md), [Postman koleksiyonu](docs/postman-collection.json), [rapor](docs/microservices-report.md) ve [PDF](output/pdf/ikutoys-microservices-report.pdf).

Yerel doğrulama: **43 PHPUnit testi / 210 assertion**, **13 gerçek entegrasyon kontrolü**, **71 Postman isteği / 207 assertion**. Saga ödeme sonucu testte yerel CLI aracından simüle edilir; iyzico sandbox ödeme işlemi doğrulanmadı. Lambda resmî AWS runtime’ında yerel RIE ile test edildi; AWS yönetilen FaaS dağıtımı yapılmadı. Uzak GitHub Actions çalışması ve eklenmemiş ödev PDF’sine birebir uygunluk doğrulanmadı.

Eski 9 kullanıcı, 5 kategori, 17 ürün ve 15 sipariş servislerin kendi import komutlarıyla eşlendi. Eski DB korunur. Tarihsel pending siparişler manuel mutabakat gerektirir. Eski CMS sayfaları content profiliyle gateway üzerinden sunulur; eski ticaret yazma yolları kapatıldı. Yeni mağazanın arayüzü tüm eski görsel tasarımı birebir kopyalamaz.

## Korunan eski uygulamanın kurulum notları

Aşağıdaki bölüm eski CMS/Sail ortamına aittir; aktif mikroservis kurulumunun yerine kullanılmaz. Host PHP 8.1 desteklenmez; konteyner veya PHP 8.3+ gerekir.

Bu proje, **IkuToys** e-ticaret projesinin bağımsız geliştirme, test ve servis tabanlı mimari pratikleri için yalıtılmış tam kopyasıdır.  
Müşteri projesine veya canlı veritabanına **hiçbir bağımlılığı yoktur**. Tüm veritabanı, portlar ve Git geçmişi bağımsız hale getirilmiştir.

> 💡 **Sıfırdan Bilgisayara Kurulum Yapıyorsanız:**  
> Docker Desktop, PHP 8.3+, Node.js, Composer ve Git'in indirilmesi, `php.ini` uzantılarının açılması ve ortam değişkenleri (PATH) ayarlarının adım adım anlatımı için: 👉 **[KURULUM_REHBERI.md](KURULUM_REHBERI.md)**

---

## 📋 1. Sistem Gereksinimleri (Prerequisites)

Projeyi sorunsuz çalıştırabilmeniz için bilgisayarınızda kurulu ve hazır olması gerekenler:

1. **Docker Desktop:**
   * Açık ve çalışır durumda olmalıdır (WSL 2 backend önerilir).
   * Veritabanı (MySQL 8.4) Docker üzerinde izole bir konteynerde çalışır.
2. **PHP (v8.3 veya üzeri):**
   * Gerekli PHP eklentileri: `pdo_mysql`, `mbstring`, `openssl`, `curl`, `fileinfo`, `gd`.
3. **Node.js (v18+ veya v20+) & npm:**
   * Tailwind CSS, Vite ve frontend bileşenleri için gereklidir.
4. **Composer:**
   * PHP paket yönetimi için.
5. **Git:**
   * Versiyon kontrolü ve GitHub bağlantısı için.

---

## 🗄️ 2. Veritabanı Mimarisi ve Docker Yapılandırması

Veritabanı müşteri projesinden tamamen yalıtılmıştır:

| Parametre | Değer | Açıklama |
|---|---|---|
| **Konteyner Adı** | `servise-dayali-yazilim-learning-mysql-1` | Docker MySQL servis konteyneri |
| **Docker Volume** | `servise-dayali-yazilim-learning_sail-mysql` | Kalıcı verilerin saklandığı alan |
| **Dış Port (Host)** | `3308` | Orijinal projenin `3307` portuyla çakışmaz! |
| **İç Port (Docker)**| `3306` | Konteyner içi MySQL standart portu |
| **Veritabanı Adı** | `laravel` | Veritabanı şema adı |
| **Kullanıcı** | `sail` | MySQL kullanıcısı |
| **Şifre** | `password` | MySQL şifresi |
| **Tam SQL Yedeği** | `database/laravel_backup.sql` | 29 tablo ve tüm mevcut verilerin yedeği |

### `.env` Dosyası Ayarları
Projenin `.env` dosyasında veritabanı bağlantısı şu şekildedir:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3308
FORWARD_DB_PORT=3308
DB_DATABASE=laravel
DB_USERNAME=sail
DB_PASSWORD=password
```

---

## 🚀 3. Günlük Çalıştırma Adımları (Daily Workflow)

Projeyi ayağa kaldırmak için sırasıyla 3 terminal sekmesi kullanın:

### ⚠️ Adım 0: Eski Node Süreçlerini Temizleyin (Önemli!)
Vite arka planda asılı kalmışsa CSS bozulabilir. Önce temizleyin:
```powershell
Stop-Process -Name "node" -Force -ErrorAction SilentlyContinue
```

---

### 1. Terminal: Veritabanını Başlatın (Docker)
Docker Desktop'ın açık olduğundan emin olun ve şu komutu çalıştırın:
```powershell
docker compose up -d mysql
```
* Doğrulama komutu: `docker ps` yazarak `servise-dayali-yazilim-learning-mysql-1` konteynerinin `healthy` olduğunu görebilirsiniz.

---

### 2. Terminal: Frontend & CSS Derleyicisini Başlatın (Vite)
```powershell
npm run dev
```
* Çıktıda `http://localhost:5173/` görünmelidir.
* Bu terminal sekmesi açık kalmalıdır (CSS ve JavaScript değişikliklerini anlık derler).

---

### 3. Terminal: Laravel Uygulama Sunucusunu Başlatın
```powershell
php artisan serve
```
* Uygulama **http://localhost:8000** üzerinde açılacaktır.

---

## 🔑 4. Giriş Bilgileri ve Hızlı Bağlantılar

* **Müşteri Arayüzü (Ana Sayfa):** [http://localhost:8000](http://localhost:8000)
* **Yönetim Paneli (Admin):** [http://localhost:8000/admin](http://localhost:8000/admin)
  * **E-posta:** `admin@example.com`
  * **Şifre:** `password`

---

## 📦 5. Sıfırdan Kurulum Gereksinimleri (Eğer Yeni Bir Makinede Açılırsa)

Eğer bu projeyi başka bir bilgisayara taşırsanız veya bağımlılıkları yeniden kurmak isterseniz:

```powershell
# 1. PHP Bağımlılıklarını Yükleyin
composer install

# 2. Node.js Bağımlılıklarını Yükleyin
npm install

# 3. .env Dosyasını Kontrol Edin (Gerekirse .env.example'dan türetin)
# APP_KEY eksikse:
php artisan key:generate

# 4. Storage Sembolik Bağlantısını Oluşturun (Ürün görselleri için)
php artisan storage:link

# 5. Docker Veritabanını Başlatın
docker compose up -d mysql

# 6. SQL Yedeğini Veritabanına Yükleyin
docker cp database/laravel_backup.sql servise-dayali-yazilim-learning-mysql-1:/tmp/laravel_backup.sql
docker exec servise-dayali-yazilim-learning-mysql-1 mysql -u sail -ppassword laravel -e "source /tmp/laravel_backup.sql"
```

---

## 🔄 6. Veritabanını Sıfırlama (İlk Temiz Haline Dönüş)

Geliştirme yaparken veritabanını bozar ya da ilk temiz müşteri verilerine dönmek isterseniz:

```powershell
docker cp database/laravel_backup.sql servise-dayali-yazilim-learning-mysql-1:/tmp/laravel_backup.sql
docker exec servise-dayali-yazilim-learning-mysql-1 mysql -u sail -ppassword laravel -e "source /tmp/laravel_backup.sql"
```

---

## 🐙 7. Kendi GitHub Deponuza Bağlama

Proje tamamen bağımsız bir Git reposu olarak başlatılmıştır. Yeni GitHub reponuza bağlamak için:

```powershell
# 1. Yeni reponuzu remote olarak tanımlayın:
git remote add origin https://github.com/KULLANICI_ADINIZ/YENI_REPO_ADINIZ.git

# 2. Projeyi GitHub'a push edin:
git push -u origin main
```

---

## 🛑 8. Projeyi Durdurma

Çalışmanız bittiğinde:
1. `npm run dev` ve `php artisan serve` terminallerinde `CTRL + C` yapın.
2. Docker veritabanını kapatmak için:
```powershell
docker compose down
```
*(Verileriniz Docker volume'unda güvenle saklanır, silinmez).*

---

## 💡 9. Sık Karşılaşılan Sorunlar ve Çözümleri

| Sorun | Neden | Çözüm |
|---|---|---|
| **Veritabanına bağlanılamadı (Connection Refused)** | Docker Desktop kapalı veya konteyner çalışmıyor | Docker Desktop'ı açın ve `docker compose up -d mysql` çalıştırın. |
| **Port 3308 is already allocated** | 3308 portunu başka bir servis kullanıyor | PowerShell'de `Get-Process -Id (Get-NetTCPConnection -LocalPort 3308).OwningProcess` ile kontrol edin. |
| **CSS bozuk / Tasarım yüklenmiyor** | Vite eski bir portta (5174 vb.) çalışıyor | `Stop-Process -Name "node" -Force` çalıştırıp `npm run dev` komutunu yeniden başlatın. |
| **Ürün resimleri yüklenmiyor** | Storage symlink bağlı değil | `php artisan storage:link` komutunu çalıştırın. |
| **Cache hatası / Eski ayarlar kalıyor** | Laravel config/route önbelleği | `php artisan optimize:clear` komutunu çalıştırın. |
