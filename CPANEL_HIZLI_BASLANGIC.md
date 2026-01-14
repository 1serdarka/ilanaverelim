# ⚡ cPanel Hızlı Başlangıç - 5 Dakikada Kurulum

## 🎯 En Hızlı Yöntem (Alt Klasör)

### Adım 1: Veritabanı (2 dakika)

1. cPanel → **MySQL Databases**
2. Veritabanı oluştur: `ilanaverelim_db`
3. Kullanıcı oluştur: `ilanaverelim_user` + şifre
4. Kullanıcıyı veritabanına bağla + **ALL PRIVILEGES**
5. cPanel → **phpMyAdmin**
6. Veritabanını seç → **Import** → `ilanaverelim_complete.sql` yükle

### Adım 2: Dosyaları Yükle (2 dakika)

**FTP ile:**
```
Host: ftp.yourdomain.com
User: cpanel_username
Pass: cpanel_password
Port: 21

Yükleme yeri: public_html/ilanaverelim/
```

**Veya File Manager ile:**
1. cPanel → **File Manager**
2. `public_html` → Yeni klasör: `ilanaverelim`
3. **Upload** → Tüm Laravel dosyalarını seç

### Adım 3: .env Ayarları (1 dakika)

1. `public_html/ilanaverelim/.env.example` → `.env` olarak kopyala
2. `.env` dosyasını düzenle:

```env
APP_NAME="ilanaverelim.com"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com/ilanaverelim/public

DB_CONNECTION=mysql
DB_HOST=localhost
DB_DATABASE=cpaneluser_ilanaverelim_db
DB_USERNAME=cpaneluser_ilanaverelim_user
DB_PASSWORD=your_password_here
```

### Adım 4: SSH Komutları (Terminal veya cPanel Terminal)

```bash
cd public_html/ilanaverelim

# APP_KEY oluştur
php artisan key:generate

# Storage link
php artisan storage:link

# Cache temizle
php artisan config:clear
php artisan cache:clear

# Production optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Adım 5: Dosya İzinleri

```bash
chmod 600 .env
chmod -R 755 storage
chmod -R 755 bootstrap/cache
```

**File Manager ile:**
- `.env` → Permissions → 600
- `storage` → Permissions → 755
- `bootstrap/cache` → Permissions → 755

### Adım 6: Test

Tarayıcıda aç:
- `https://yourdomain.com/ilanaverelim/public`
- Admin: `https://yourdomain.com/ilanaverelim/public/admin`

---

## 🔧 Sorun Giderme

### "500 Error"
```bash
# Log'ları kontrol et
tail -f storage/logs/laravel.log

# Cache temizle
php artisan optimize:clear
```

### "Database Connection Error"
- `.env` dosyasındaki DB bilgilerini kontrol et
- cPanel'de veritabanı kullanıcısının izinlerini kontrol et

### "Storage yazılamıyor"
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

---

## ✅ Başarı Kontrolü

- [ ] Site açılıyor
- [ ] Admin paneli çalışıyor (`/admin`)
- [ ] Veritabanı bağlantısı OK
- [ ] Görseller yükleniyor
- [ ] İlanlar listeleniyor

---

**Hazır! 🎉**
