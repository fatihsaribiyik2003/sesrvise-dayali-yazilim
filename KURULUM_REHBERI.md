# 🛠️ Sıfırdan Ortam ve Sistem Kurulum Kılavuzu (Windows)

Bu doküman, projeyi sıfır bir Windows bilgisayarda çalıştırmak için gereken tüm araçların (**Docker, PHP, Composer, Node.js, Git**) adım adım kurulum tanımlamalarını ve komutlarını içerir.

---

## ⚡ Hızlı Kurulum: Windows Terminal (Winget ile Tek Seferde)

Windows 10/11 kullanıyorsanız, PowerShell'i **Yönetici olarak açıp** aşağıdaki komutla tüm gereksinimleri otomatik olarak kurabilirsiniz:

```powershell
winget install -e --id Docker.DockerDesktop
winget install -e --id OpenJS.NodeJS.LTS
winget install -e --id Git.Git
winget install -e --id Composer.Composer
```

---

## 📖 Adım Adım Manuel Kurulum Tanımlamaları

### 1. Docker Desktop Kurulumu (Veritabanı İçin Şart)
Projedeki MySQL veritabanı Docker konteyneri olarak çalışır.

1. **İndirme:** [Docker Desktop Resmi Sayfası](https://www.docker.com/products/docker-desktop/)'ndan indirin.
2. **Kurulum:** İndirilen `.exe` dosyasını çalıştırın. Kurulum sırasında **"Use WSL 2 instead of Hyper-V"** seçeneğini işaretleyin.
3. **Bilgisayarı Yeniden Başlatın:** Kurulum bitince bilgisayarı yeniden başlatın.
4. **WSL 2 Güncellemesi (Gerekirse):** PowerShell'de şu komutu çalıştırın:
   ```powershell
   wsl --update
   ```
5. **Docker'ı Başlatma:** Başlat menüsünden Docker Desktop'ı açın. Sağ altta yeşil simge yandığında Docker hazırdır.

---

### 2. PHP (8.2 veya 8.3) Kurulumu ve Yapılandırması
Laravel'i Windows hostunda çalıştırmak için PHP gereklidir.

1. **İndirme:** [windows.php.net/download](https://windows.php.net/download/)'tan **VS16 x64 Non Thread Safe** veya **Thread Safe** Zip dosyasını indirin.
2. **Klasöre Çıkarma:** İndirdiğiniz zip içeriğini `C:\php` klasörüne çıkartın.
3. **php.ini Ayarı:**
   * `C:\php\php.ini-development` dosyasının adını `php.ini` olarak değiştirin.
   * `php.ini` dosyasını Not Defteri ile açın.
   * Aşağıdaki satırların başındaki noktalı virgülü (`;`) kaldırarak aktif edin:
     ```ini
     extension_dir = "ext"
     extension=curl
     extension=fileinfo
     extension=gd
     extension=mbstring
     extension=openssl
     extension=pdo_mysql
     ```
4. **Ortam Değişkenlerine (PATH) Ekleme:**
   * Başlat menüsüne "Ortam Değişkenleri" (Environment Variables) yazın.
   * "Sistem Değişkenleri" altındaki `Path` seçeneğini düzenleyin ve `C:\php` yolunu ekleyin.

---

### 3. Composer (PHP Paket Yöneticisi) Kurulumu
Laravel bağımlılıklarını (`vendor` klasörü) yönetmek için gereklidir.

1. **İndirme:** [getcomposer.org](https://getcomposer.org/Composer-Setup.exe) adresinden `Composer-Setup.exe` dosyasını indirin.
2. **Kurulum:** Kurulum sihirbazında `C:\php\php.exe` yolunu göstererek kurulumu tamamlayın.
3. Kurulum tamamlandığında Composer otomatik olarak PATH'e eklenir.

---

### 4. Node.js & npm (Frontend ve Vite İçin) Kurulumu
Tailwind CSS ve Livewire frontend derlemeleri için gereklidir.

1. **İndirme:** [nodejs.org](https://nodejs.org/)'dan **LTS (Uzun Vadeli Destek)** sürümünü indirin.
2. **Kurulum:** İndirilen `.msi` dosyasını varsayılan seçeneklerle kurun.
3. Kurulum ile beraber `node` ve `npm` komutları otomatik hazır gelir.

---

### 5. Git Kurulumu
1. **İndirme:** [git-scm.com](https://git-scm.com/download/win)'dan Git for Windows indirin.
2. Varsayılan ayarlarıyla kurun.

---

## 🔍 Kurulumların Doğrulanması (Test)

Yeni bir PowerShell penceresi açıp sırasıyla şu komutları yazın:

```powershell
docker --version      # Çıktı örneği: Docker version 27.x.x
php -v                # Çıktı örneği: PHP 8.2.x veya 8.3.x
composer --version    # Çıktı örneği: Composer version 2.7.x
node -v               # Çıktı örneği: v20.x.x
npm -v                # Çıktı örneği: 10.x.x
git --version         # Çıktı örneği: git version 2.x.x
```
Hepsinin sürüm numarası görünüyorsa sisteminiz tamamen hazırdır!

---

## 🏗️ Proje İçi İlk Kurulum Adımları (Adım Adım)

Tüm araçlar kurulu olduğunda, bu projeyi ilk defa çalıştırırken yapmanız gereken adımlar:

### 1. Depo Dizinine Girin:
```powershell
cd C:\Users\fatih\Downloads\GitHub\servise-dayali-yazilim-learning
```

### 2. Bağımlılıkları Yükleyin (Gerekirse):
*(Proje klasörünüzde bu dosyalar zaten kopyalanmıştır, ancak ileride eksilirse)*
```powershell
composer install
npm install
```

### 3. Ortam Dosyası Kontrolü:
Proje kökündeki `.env` dosyasında veritabanı portunun **3308** olduğundan emin olun:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3308
FORWARD_DB_PORT=3308
DB_DATABASE=laravel
DB_USERNAME=sail
DB_PASSWORD=password
```

### 4. Depolama (Storage) Bağlantısı:
Ürün ve kullanıcı resimlerinin web arayüzünde görünmesi için:
```powershell
php artisan storage:link
```

### 5. Veritabanını Başlatma ve SQL Yedeğini İçine Aktarma:
```powershell
# 1. MySQL konteynerini başlatın:
docker compose up -d mysql

# 2. SQL yedeğini konteynere kopyalayın ve içe aktarın:
docker cp database/laravel_backup.sql servise-dayali-yazilim-learning-mysql-1:/tmp/laravel_backup.sql
docker exec servise-dayali-yazilim-learning-mysql-1 mysql -u sail -ppassword laravel -e "source /tmp/laravel_backup.sql"
```

---

## 🎬 Projeyi Yayına Alma (Her Seferinde Yapılacaklar)

Kurulumlar tamamlandıktan sonra projeyi başlatmak için:

1. **Terminal 1:** `docker compose up -d mysql`
2. **Terminal 2:** `npm run dev`
3. **Terminal 3:** `php artisan serve`

* **Web Sitesi:** [http://localhost:8000](http://localhost:8000)
* **Admin Paneli:** [http://localhost:8000/admin](http://localhost:8000/admin) (`admin@example.com` / `password`)
