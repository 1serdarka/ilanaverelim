# 📦 cPanel'e Yükleme Rehberi - ilanaverelim.com

## 🎯 Adım Adım Kurulum

### 1. VERİTABANI OLUŞTURMA VE SQL YÜKLEME

#### A) cPanel'de Veritabanı Oluşturma

1. **cPanel'e Giriş Yapın**
   - `https://yourdomain.com/cpanel` veya `https://yourdomain.com:2083`
   - Kullanıcı adı ve şifrenizle giriş yapın

2. **MySQL Veritabanları Bölümüne Gidin**
   - cPanel ana sayfasında **"MySQL Databases"** veya **"MySQL Veritabanları"** bulun
   - Tıklayın

3. **Yeni Veritabanı Oluşturun**
   - **"Create New Database"** bölümünde
   - Veritabanı adı girin (örn: `ilanaverelim_db`)
   - **"Create Database"** butonuna tıklayın
   - **ÖNEMLİ:** Veritabanı adı otomatik olarak `cpaneluser_ilanaverelim_db` şeklinde oluşturulur

4. **MySQL Kullanıcısı Oluşturun**
   - **"Add New User"** bölümünde
   - Kullanıcı adı girin (örn: `ilanaverelim_user`)
   - Güçlü bir şifre oluşturun (şifreyi kaydedin!)
   - **"Create User"** butonuna tıklayın

5. **Kullanıcıyı Veritabanına Bağlayın**
   - **"Add User To Database"** bölümünde
   - Kullanıcıyı ve veritabanını seçin
   - **"Add"** butonuna tıklayın
   - **"ALL PRIVILEGES"** seçeneğini işaretleyin
   - **"Make Changes"** butonuna tıklayın

#### B) SQL Dosyasını Yükleme

**Yöntem 1: phpMyAdmin ile (Önerilen)**

1. **phpMyAdmin'e Gidin**
   - cPanel ana sayfasında **"phpMyAdmin"** bulun
   - Tıklayın

2. **Veritabanını Seçin**
   - Sol menüden oluşturduğunuz veritabanını seçin
   - (örn: `cpaneluser_ilanaverelim_db`)

3. **SQL Dosyasını İçe Aktarın**
   - Üst menüden **"Import"** sekmesine tıklayın
   - **"Choose File"** butonuna tıklayın
   - `ilanaverelim_complete.sql` dosyasını seçin
   - **"Go"** veya **"Import"** butonuna tıklayın
   - İşlem tamamlanana kadar bekleyin (birkaç saniye sürebilir)

**Yöntem 2: Terminal/SSH ile**

```bash
# SSH ile sunucuya bağlanın
ssh username@yourdomain.com

# Veritabanına bağlanın
mysql -u cpaneluser_ilanaverelim_user -p cpaneluser_ilanaverelim_db

# Şifreyi girin, sonra SQL dosyasını çalıştırın
source /home/cpaneluser/public_html/ilanaverelim/database/ilanaverelim_complete.sql

# Veya direkt import edin
mysql -u cpaneluser_ilanaverelim_user -p cpaneluser_ilanaverelim_db < /home/cpaneluser/public_html/ilanaverelim/database/ilanaverelim_complete.sql
```

**Yöntem 3: cPanel File Manager ile**

1. **File Manager'a Gidin**
   - cPanel'de **"File Manager"** bulun
   - `public_html` klasörüne gidin

2. **SQL Dosyasını Yükleyin**
   - `ilanaverelim_complete.sql` dosyasını yükleyin
   - phpMyAdmin'den **"Import"** ile bu dosyayı seçin

---

### 2. LARAVEL PROJESİNİ YÜKLEME

#### A) Dosyaları Yükleme

**Yöntem 1: cPanel File Manager ile**

1. **File Manager'a Gidin**
   - cPanel'de **"File Manager"** bulun
   - `public_html` klasörüne gidin

2. **Klasör Oluşturun**
   - Yeni klasör oluşturun: `ilanaverelim` (veya istediğiniz isim)
   - İçine girin

3. **Dosyaları Yükleyin**
   - **"Upload"** butonuna tıklayın
   - Tüm Laravel dosyalarını seçin ve yükleyin
   - **ÖNEMLİ:** `.env` dosyasını düzenlemeniz gerekecek

**Yöntem 2: FTP ile (Önerilen)**

1. **FTP Bilgilerini Alın**
   - cPanel'de **"FTP Accounts"** bölümünden FTP bilgilerinizi alın
   - FTP programı kullanın (FileZilla, WinSCP vb.)

2. **Bağlanın ve Yükleyin**
   - Host: `ftp.yourdomain.com` veya IP adresi
   - Username: cPanel kullanıcı adınız
   - Password: cPanel şifreniz
   - Port: 21

3. **Dosyaları Yükleyin**
   - `public_html/ilanaverelim` klasörüne tüm dosyaları yükleyin
   - **ÖNEMLİ:** `.env` dosyasını düzenlemeniz gerekecek

**Yöntem 3: Git ile (En İyi Yöntem)**

```bash
# SSH ile sunucuya bağlanın
ssh username@yourdomain.com

# Proje klasörüne gidin
cd public_html

# Git repository'yi clone edin (eğer Git kullanıyorsanız)
git clone https://github.com/yourusername/ilanaverelim.git

# Veya dosyaları manuel yükleyin
```

#### B) .env Dosyasını Yapılandırma

1. **.env Dosyasını Oluşturun**
   - `.env.example` dosyasını kopyalayın ve `.env` olarak kaydedin
   - Veya File Manager'da yeni dosya oluşturun: `.env`

2. **.env Dosyasını Düzenleyin**

```env
APP_NAME="ilanaverelim.com"
APP_ENV=production
APP_KEY=base64:YOUR_APP_KEY_HERE
APP_DEBUG=false
APP_URL=https://yourdomain.com

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=cpaneluser_ilanaverelim_db
DB_USERNAME=cpaneluser_ilanaverelim_user
DB_PASSWORD=your_database_password

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

MEMCACHED_HOST=127.0.0.1

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=smtp
MAIL_HOST=mailhog
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="${APP_NAME}"

AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=
AWS_USE_PATH_STYLE_ENDPOINT=false

VITE_APP_NAME="${APP_NAME}"
```

**ÖNEMLİ AYARLAR:**
- `APP_ENV=production` (güvenlik için)
- `APP_DEBUG=false` (production'da kapalı olmalı)
- `APP_URL` - Tam domain adresiniz
- `DB_DATABASE` - cPanel'de oluşturduğunuz veritabanı adı (tam adı)
- `DB_USERNAME` - cPanel'de oluşturduğunuz kullanıcı adı (tam adı)
- `DB_PASSWORD` - Veritabanı şifresi

3. **APP_KEY Oluşturun**
   - SSH ile bağlanın veya cPanel Terminal kullanın:
   ```bash
   cd public_html/ilanaverelim
   php artisan key:generate
   ```

#### C) Dosya İzinlerini Ayarlama

1. **Storage ve Cache Klasörlerini Oluşturun**
   ```bash
   cd public_html/ilanaverelim
   mkdir -p storage/framework/{sessions,views,cache}
   mkdir -p storage/logs
   mkdir -p bootstrap/cache
   ```

2. **İzinleri Ayarlayın**
   ```bash
   chmod -R 755 storage
   chmod -R 755 bootstrap/cache
   chmod -R 755 public
   ```

   **cPanel File Manager ile:**
   - Klasörlere sağ tıklayın → **"Change Permissions"**
   - `storage` ve `bootstrap/cache` klasörleri için: **755**
   - Dosyalar için: **644**

#### D) Public Klasörünü Ayarlama

**ÖNEMLİ:** Laravel'de `public` klasörü web root olmalıdır.

**Yöntem 1: public_html'i Laravel'in public klasörüne yönlendirme**

1. **File Manager'da**
   - `public_html` klasöründeki tüm dosyaları silin (önceden yedek alın!)
   - `public_html` klasörüne gidin
   - `.htaccess` dosyası oluşturun:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ /ilanaverelim/public/$1 [L]
</IfModule>
```

**Yöntem 2: public_html'i Laravel projesi olarak ayarlama (Önerilen)**

1. **Dosya Yapısı:**
   ```
   public_html/
   ├── index.php (Laravel'in public/index.php)
   ├── .htaccess
   ├── assets/ (CSS, JS, images)
   └── (diğer Laravel public dosyaları)
   ```

2. **public_html/.htaccess:**
```apache
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Redirect Trailing Slashes If Not A Folder...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Send Requests To Front Controller...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
```

3. **public_html/index.php:**
```php
<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
(require_once __DIR__.'/../bootstrap/app.php')
    ->handleRequest(Request::capture());
```

**Yöntem 3: Alt Klasörde Çalıştırma (En Kolay)**

1. **Dosya Yapısı:**
   ```
   public_html/
   └── ilanaverelim/
       ├── app/
       ├── bootstrap/
       ├── config/
       ├── database/
       ├── public/
       │   ├── index.php
       │   └── .htaccess
       ├── resources/
       ├── routes/
       ├── storage/
       └── .env
   ```

2. **public_html/ilanaverelim/public/.htaccess:**
```apache
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Redirect Trailing Slashes If Not A Folder...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Send Requests To Front Controller...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
```

3. **Domain Ayarları:**
   - cPanel'de **"Subdomains"** veya **"Addon Domains"** kullanın
   - `ilanaverelim.yourdomain.com` şeklinde alt domain oluşturun
   - Document Root'u `public_html/ilanaverelim/public` olarak ayarlayın

---

### 3. COMPOSER VE BAĞIMLILIKLAR

#### A) Composer Kurulumu (cPanel'de genelde yüklüdür)

```bash
# SSH ile kontrol edin
composer --version

# Eğer yoksa cPanel'de "Select PHP Version" bölümünden Composer'ı aktif edin
```

#### B) Bağımlılıkları Yükleme

```bash
cd public_html/ilanaverelim
composer install --optimize-autoloader --no-dev
```

**ÖNEMLİ:** Production için `--no-dev` flag'i kullanın.

---

### 4. LARAVEL AYARLARI

#### A) Cache ve Optimizasyon

```bash
cd public_html/ilanaverelim

# Config cache
php artisan config:cache

# Route cache
php artisan route:cache

# View cache
php artisan view:cache

# Optimize
php artisan optimize
```

#### B) Storage Link

```bash
php artisan storage:link
```

Bu komut `public/storage` klasörünü `storage/app/public` klasörüne bağlar.

---

### 5. PHP AYARLARI

cPanel'de **"Select PHP Version"** bölümünden:

- **PHP Version:** 8.2 veya üzeri seçin
- **Extensions:** Şunlar aktif olmalı:
  - `mysqli` veya `pdo_mysql`
  - `mbstring`
  - `openssl`
  - `fileinfo`
  - `gd` veya `imagick` (görsel işleme için)
  - `zip`
  - `json`
  - `curl`

---

### 6. SSL SERTİFİKASI

1. **cPanel'de SSL/TLS Bölümüne Gidin**
2. **"Let's Encrypt SSL"** seçeneğini kullanın
3. Domain'inizi seçin ve **"Run AutoSSL"** yapın

---

### 7. CRON JOB AYARLARI

Laravel'in scheduler'ı için:

1. **cPanel'de "Cron Jobs" Bölümüne Gidin**
2. **"Add New Cron Job"** seçin
3. Ayarlar:
   ```
   Minute: * (her dakika)
   Hour: * (her saat)
   Day: * (her gün)
   Month: * (her ay)
   Weekday: * (her gün)
   ```
4. Komut:
   ```bash
   /usr/bin/php /home/cpaneluser/public_html/ilanaverelim/artisan schedule:run >> /dev/null 2>&1
   ```

---

### 8. TEST ETME

1. **Tarayıcıda Açın:**
   - `https://yourdomain.com` veya
   - `https://yourdomain.com/ilanaverelim/public`

2. **Kontrol Edin:**
   - Ana sayfa açılıyor mu?
   - Veritabanı bağlantısı çalışıyor mu?
   - Admin paneli çalışıyor mu? (`/admin`)

---

### 9. GÜVENLİK AYARLARI

1. **.env Dosyası:**
   - `APP_DEBUG=false` (production'da kapalı)
   - `.env` dosyasının izinleri: **600** (sadece owner okuyabilir)

2. **Dosya İzinleri:**
   ```bash
   chmod 600 .env
   chmod -R 755 storage
   chmod -R 755 bootstrap/cache
   ```

3. **.htaccess ile Korumalar:**
   - `.env` dosyasına erişimi engelleyin
   - `storage` ve `bootstrap` klasörlerine erişimi engelleyin

---

### 10. SORUN GİDERME

#### Hata: "500 Internal Server Error"
- `.env` dosyasını kontrol edin
- `APP_KEY` oluşturulmuş mu?
- Dosya izinleri doğru mu?
- PHP versiyonu 8.2+ mi?

#### Hata: "Database Connection Error"
- Veritabanı bilgilerini kontrol edin
- cPanel'de veritabanı kullanıcısının izinleri var mı?
- `DB_HOST=localhost` doğru mu?

#### Hata: "Storage klasörü yazılamıyor"
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

#### Hata: "Class not found" veya "Composer autoload"
```bash
composer dump-autoload
php artisan optimize:clear
php artisan config:cache
```

---

### 11. YEDEKLEME

**Veritabanı Yedeği:**
- cPanel'de **"Backup"** bölümünden
- **"Download a MySQL Database Backup"** seçin
- Veritabanınızı seçin ve indirin

**Dosya Yedeği:**
- cPanel'de **"Backup"** bölümünden
- **"Download a Home Directory Backup"** seçin
- Tüm dosyaları yedekleyin

---

### 12. PERFORMANS OPTİMİZASYONU

1. **OPcache Aktif Edin** (cPanel'de Select PHP Version'dan)
2. **Redis Kullanın** (eğer mevcut ise)
3. **CDN Kullanın** (Cloudflare vb.)
4. **Görselleri Optimize Edin**

---

## ✅ KURULUM KONTROL LİSTESİ

- [ ] Veritabanı oluşturuldu
- [ ] Veritabanı kullanıcısı oluşturuldu ve bağlandı
- [ ] SQL dosyası yüklendi
- [ ] Laravel dosyaları yüklendi
- [ ] `.env` dosyası oluşturuldu ve yapılandırıldı
- [ ] `APP_KEY` oluşturuldu
- [ ] Dosya izinleri ayarlandı
- [ ] Storage link oluşturuldu
- [ ] Composer bağımlılıkları yüklendi
- [ ] Cache'ler oluşturuldu
- [ ] PHP versiyonu 8.2+ ve gerekli extension'lar aktif
- [ ] SSL sertifikası kuruldu
- [ ] Cron job ayarlandı
- [ ] Site test edildi
- [ ] Admin paneli çalışıyor
- [ ] Yedekleme yapıldı

---

## 📞 DESTEK

Sorun yaşarsanız:
1. cPanel error log'larını kontrol edin
2. Laravel log'larını kontrol edin: `storage/logs/laravel.log`
3. PHP error log'larını kontrol edin

---

**Son Güncelleme:** 2026-01-17
**Versiyon:** 1.0.0
