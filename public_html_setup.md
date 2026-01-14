# 🚀 cPanel için public_html Kurulumu

## Hızlı Kurulum (Alt Klasörde)

Eğer sitenizi `yourdomain.com/ilanaverelim` şeklinde çalıştıracaksanız:

### 1. Dosya Yapısı

```
public_html/
└── ilanaverelim/
    ├── app/
    ├── bootstrap/
    ├── config/
    ├── database/
    ├── public/
    │   ├── index.php
    │   ├── .htaccess
    │   └── (diğer public dosyaları)
    ├── resources/
    ├── routes/
    ├── storage/
    ├── vendor/
    ├── .env
    └── (diğer Laravel dosyaları)
```

### 2. public/.htaccess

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

### 3. public/index.php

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

### 4. Erişim URL'i

Site şu adresten erişilebilir olacak:
- `https://yourdomain.com/ilanaverelim/public`

---

## Ana Domain Kurulumu (public_html Root)

Eğer sitenizi `yourdomain.com` olarak çalıştıracaksanız:

### 1. Dosya Yapısı

```
public_html/
├── app/
├── bootstrap/
├── config/
├── database/
├── public/ (bu klasörün içeriği public_html'e taşınacak)
├── resources/
├── routes/
├── storage/
├── vendor/
├── index.php (public/index.php'den kopyalanacak)
├── .htaccess (public/.htaccess'ten kopyalanacak)
└── .env
```

### 2. public_html/index.php

```php
<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/vendor/autoload.php';

// Bootstrap Laravel and handle the request...
(require_once __DIR__.'/bootstrap/app.php')
    ->handleRequest(Request::capture());
```

### 3. public_html/.htaccess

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

### 4. Güvenlik için .htaccess Eklemeleri

`public_html/.htaccess` dosyasının en üstüne ekleyin:

```apache
# .env dosyasını koru
<Files .env>
    Order allow,deny
    Deny from all
</Files>

# Storage ve bootstrap klasörlerini koru
RedirectMatch 403 ^/storage/.*$
RedirectMatch 403 ^/bootstrap/.*$
```

---

## 📝 ÖNEMLİ NOTLAR

1. **Dosya İzinleri:**
   - Klasörler: 755
   - Dosyalar: 644
   - `.env`: 600

2. **Storage Link:**
   ```bash
   php artisan storage:link
   ```

3. **Cache Temizleme:**
   ```bash
   php artisan config:clear
   php artisan cache:clear
   php artisan view:clear
   ```

4. **Production Optimizasyonu:**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   php artisan optimize
   ```
