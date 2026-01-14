# 🏗️ İlanaverelim.com - Site Mimarisi ve Çalışma Şekli

## 📋 Genel Bakış

**ilanaverelim.com** bir **Laravel 12** tabanlı, **Filament 3** admin panelli, **Blade** template kullanan modern bir **firma rehberi / ilan portalı** sistemidir.

---

## 🛠️ Teknoloji Stack

### Backend
- **Laravel 12** (PHP 8.2+)
- **Filament 3** (Admin Panel)
- **Eloquent ORM** (Veritabanı)
- **MySQL/SQLite** (Veritabanı)

### Frontend
- **Blade Templates** (Server-side rendering)
- **Tailwind CSS** (CDN üzerinden)
- **Alpine.js** (JavaScript framework)
- **Inter Font** (Google Fonts)

### Özellikler
- **SEO Optimizasyonu** (Meta tags, Schema.org, Sitemap)
- **Google Analytics** entegrasyonu
- **Image Optimization** (ImageHelper)
- **Cache Sistemi** (Query & View cache)
- **Rate Limiting** (API koruması)

---

## 📁 Proje Yapısı

```
ilanaverelim/
├── app/
│   ├── Filament/              # Admin Panel (Filament)
│   │   ├── Resources/         # CRUD kaynakları
│   │   └── Widgets/           # Dashboard widget'ları
│   ├── Http/
│   │   └── Controllers/       # İş mantığı (Controllers)
│   ├── Models/                # Veritabanı modelleri
│   ├── Mail/                  # E-posta sınıfları
│   └── Helpers/               # Yardımcı fonksiyonlar
├── database/
│   ├── migrations/            # Veritabanı şemaları
│   └── seeders/               # Test verileri
├── resources/
│   └── views/                 # Blade template'leri
│       ├── layouts/           # Ana layout
│       ├── partials/          # Parçalı view'lar
│       └── pages/             # Sayfa view'ları
└── routes/
    └── web.php                # Web rotaları
```

---

## 🔄 Sistem Akışı

### 1. Kullanıcı Akışı

#### A) Ana Sayfa (`/`)
```
HomeController::index()
    ↓
- Vitrin ilanları çekilir (is_featured = 1)
- Kategoriler ve şehirler cache'den alınır
- Arama formu gösterilir
    ↓
home.blade.php render edilir
```

#### B) İlan Listeleme (`/ilanlar`)
```
HomeController::listings()
    ↓
- Filtreler uygulanır (kategori, şehir, arama)
- Pagination ile listelenir
    ↓
listings/index.blade.php render edilir
```

#### C) İlan Detay (`/ilan/{slug}`)
```
HomeController::show($slug)
    ↓
- Slug ile ilan bulunur
- İlişkiler eager loading ile yüklenir
- View count artırılır
- SEO meta tag'leri oluşturulur
    ↓
show.blade.php render edilir
```

### 2. İlan Oluşturma Akışı

```
Kullanıcı → Dashboard → İlan Ver
    ↓
DashboardController::createListing()
    ↓
Form gösterilir (kategoriler, şehirler)
    ↓
Kullanıcı formu doldurur ve gönderir
    ↓
DashboardController::storeListing()
    ↓
- Validasyon yapılır
- Görseller yüklenir (ImageHelper ile optimize edilir)
- Slug otomatik oluşturulur
- SEO alanları otomatik doldurulur
- status = 0 (Beklemede) olarak kaydedilir
    ↓
Admin onayı bekler
```

### 3. Admin Onay Süreci

```
Admin Panel → İlanlar → Bekleyen İlanlar
    ↓
ListingResource::table()
    ↓
Admin ilanı görüntüler/düzenler
    ↓
status = 1 (Onaylı) yapılır
    ↓
ListingApprovedMail gönderilir (isteğe bağlı)
    ↓
İlan yayına çıkar
```

---

## 🗄️ Veritabanı Yapısı

### Ana Tablolar

#### `listings` (İlanlar)
- `id`, `user_id`, `category_id`, `city_id`, `district_id`
- `title`, `slug`, `description`
- `logo`, `image`, `gallery` (JSON)
- `phone`, `email`, `website`, `address_text`
- `seo_title`, `seo_description`, `seo_keywords`
- `status` (0=Beklemede, 1=Onaylı, 2=Reddedildi)
- `is_featured` (Vitrin ilanı)
- `view_count`, `working_hours` (JSON)
- `payment_credit_card`, `payment_cash`
- `social_media` (instagram, facebook, twitter, linkedin, youtube)

#### `categories` (Kategoriler)
- `id`, `name`, `slug`, `parent_id`, `is_active`

#### `cities`, `districts`, `neighborhoods` (Konum)
- Hiyerarşik yapı: İl → İlçe → Mahalle

#### `users` (Kullanıcılar)
- Standart Laravel auth yapısı
- `name`, `email`, `password`, `phone`

#### `reviews` (Yorumlar)
- `listing_id`, `user_id`, `name`, `email`
- `rating` (1-5), `comment`, `is_approved`

#### `favorites` (Favoriler)
- `user_id`, `listing_id` (unique)

#### `settings` (Site Ayarları)
- `site_name`, `logo`, `favicon`
- `phone`, `email`, `address`
- `social_media` linkleri
- `google_analytics_id`, `google_tag_manager_id`

---

## 🎨 Frontend Yapısı

### Layout Sistemi

```
layouts/main.blade.php (Ana Layout)
    ├── @include('partials.nav')      # Navbar
    ├── @yield('content')              # Sayfa içeriği
    └── Footer
```

### Blade Template'leri

- `home.blade.php` - Ana sayfa
- `listings/index.blade.php` - İlan listesi
- `show.blade.php` - İlan detay
- `dashboard/*` - Kullanıcı paneli
- `pages/*` - Statik sayfalar (corporate, contact, privacy, rules)

### CSS/JS

- **Tailwind CSS**: CDN üzerinden (`cdn.tailwindcss.com`)
- **Alpine.js**: CDN üzerinden (`cdn.jsdelivr.net`)
- **Custom CSS**: `<style>` tag'leri içinde (animations, gradients)

---

## 🔐 Güvenlik ve Performans

### Güvenlik
- **CSRF Protection**: Tüm formlarda aktif
- **Rate Limiting**: API ve form gönderimlerinde
- **Input Validation**: Tüm formlarda
- **File Upload Security**: Sadece görsel dosyalar
- **SQL Injection**: Eloquent ORM ile korunuyor

### Performans
- **Query Caching**: Kategoriler, şehirler cache'leniyor
- **Eager Loading**: N+1 query problemi önleniyor
- **Image Optimization**: ImageHelper ile görseller optimize ediliyor
- **Lazy Loading**: Görsellerde `loading="lazy"` kullanılıyor

---

## 📧 E-posta Sistemi

### Mail Sınıfları
- `WelcomeMail` - Kullanıcı kaydı
- `ListingApprovedMail` - İlan onayı
- `ListingRejectedMail` - İlan reddi
- `ReviewApprovedMail` - Yorum onayı

### Mail Ayarları
- Admin panelden SMTP ayarları yapılabiliyor
- `MailSetting` modeli ile yönetiliyor

---

## 🔍 SEO Özellikleri

### Meta Tags
- Dynamic title, description, keywords
- Open Graph tags (Facebook, LinkedIn)
- Twitter Card tags
- Canonical URLs

### Schema.org
- LocalBusiness schema
- AggregateRating schema
- Review schema

### Sitemap
- `/sitemap.xml` - Otomatik oluşturuluyor
- Tüm ilanlar, kategoriler, şehirler dahil

### URL Yapısı
- SEO-friendly slugs: `/ilan/firma-adi`
- Hiyerarşik URL: `/{sehir}/{kategori}/{firma-adi}`

---

## 🎛️ Admin Panel (Filament)

### Özellikler
- **Modern Dashboard**: İstatistikler, grafikler, widget'lar
- **CRUD İşlemleri**: Tüm modeller için
- **File Upload**: Görsel yükleme ve düzenleme
- **Rich Editor**: WYSIWYG editör
- **Filters & Search**: Gelişmiş filtreleme
- **Bulk Actions**: Toplu işlemler

### Navigation Grupları
1. **İçerik Yönetimi**: İlanlar, Kategoriler, Yorumlar, Blog
2. **Konum Ayarları**: Şehirler, İlçeler, Mahalleler
3. **Blog Yönetimi**: Yazılar
4. **Reklam Yönetimi**: Bannerlar
5. **Muhasebe**: Gelirler, Giderler, Faturalar
6. **Sistem Ayarları**: Genel Ayarlar, Mail Ayarları, Paketler

---

## 🚀 Önemli Özellikler

### 1. Otomatik Slug Oluşturma
```php
// Listing model'inde boot() metodu
static::saving(function ($listing) {
    if ($listing->isDirty('title') && empty($listing->slug)) {
        $listing->slug = Str::slug($listing->title);
    }
});
```

### 2. SEO Alanları Otomatik Doldurma
```php
// SEO title ve description otomatik oluşturulur
if (empty($listing->seo_title)) {
    $listing->seo_title = $listing->title . ' - Türkiye Firma Rehberi';
}
```

### 3. Görsel Optimizasyonu
```php
// ImageHelper ile görseller optimize edilir
ImageHelper::resizeAndOptimize($file, $path, $width, $height);
```

### 4. Cache Sistemi
```php
// Kategoriler ve şehirler cache'leniyor
$categories = Cache::remember('categories_all', 3600, function () {
    return Category::all();
});
```

### 5. Favori Sistemi (AJAX)
```javascript
// AJAX ile favori ekleme/çıkarma
fetch('/ilan/{id}/favori', { method: 'POST' })
```

---

## 📊 İstatistikler ve Raporlama

### Admin Dashboard Widget'ları
- **StatsOverview**: Toplam ilan, kullanıcı, yorum sayıları
- **RecentListingsWidget**: Son eklenen ilanlar
- **PendingReviewsWidget**: Bekleyen yorumlar
- **MonthlyRevenueChart**: Aylık gelir grafiği

### Kullanıcı Dashboard
- Aktif ilan sayısı
- Bekleyen ilan sayısı
- Toplam görüntülenme
- Favori sayısı
- Yorum sayısı

---

## 🔄 İş Akışı Özeti

```
1. Kullanıcı Kaydı
   → WelcomeMail gönderilir
   → Dashboard'a yönlendirilir

2. İlan Oluşturma
   → Form doldurulur
   → Görseller yüklenir
   → status = 0 (Beklemede)
   → Admin onayı bekler

3. Admin Onayı
   → Admin panelden kontrol edilir
   → status = 1 (Onaylı) yapılır
   → ListingApprovedMail gönderilir
   → İlan yayına çıkar

4. İlan Görüntüleme
   → Ana sayfada veya listelerde görünür
   → Detay sayfasında tüm bilgiler gösterilir
   → Yorumlar ve puanlar gösterilir

5. Yorum Sistemi
   → Kullanıcılar yorum yapabilir
   → Admin onayı bekler
   → Onaylandıktan sonra yayınlanır
```

---

## 🎯 Önemli Dosyalar

### Controllers
- `HomeController.php` - Ana sayfa, listeleme, detay
- `DashboardController.php` - Kullanıcı paneli, ilan yönetimi
- `AuthController.php` - Giriş, kayıt, şifre sıfırlama
- `ReviewController.php` - Yorum yönetimi
- `FavoriteController.php` - Favori yönetimi

### Models
- `Listing.php` - İlan modeli (en önemli)
- `Category.php` - Kategori modeli
- `City.php`, `District.php`, `Neighborhood.php` - Konum modelleri
- `User.php` - Kullanıcı modeli
- `Review.php` - Yorum modeli
- `Setting.php` - Site ayarları

### Resources (Filament)
- `ListingResource.php` - İlan yönetimi
- `SettingResource.php` - Site ayarları
- `ReviewResource.php` - Yorum yönetimi

---

## 🛡️ Güvenlik Önlemleri

1. **CSRF Token**: Tüm formlarda
2. **Rate Limiting**: API ve form gönderimlerinde
3. **Input Validation**: Tüm girişlerde
4. **File Upload**: Sadece görsel dosyalar, boyut limiti
5. **SQL Injection**: Eloquent ORM ile korunuyor
6. **XSS Protection**: Blade template'ler otomatik escape ediyor

---

## 📈 Performans Optimizasyonları

1. **Query Caching**: Sık kullanılan sorgular cache'leniyor
2. **Eager Loading**: N+1 query problemi önleniyor
3. **Image Optimization**: Görseller optimize ediliyor
4. **Lazy Loading**: Görseller lazy load ediliyor
5. **Pagination**: Büyük listeler sayfalanıyor

---

## 🔧 Özelleştirme

### Logo ve Favicon
- Admin panelden yüklenebilir
- `settings` tablosunda saklanır
- Tüm sayfalarda dinamik gösterilir

### Site Ayarları
- Site adı, iletişim bilgileri
- Sosyal medya linkleri
- Google Analytics ayarları
- Mail ayarları

---

## 📝 Notlar

- **Laravel 12** kullanılıyor (en yeni versiyon)
- **Filament 3** admin panel (modern ve güçlü)
- **Tailwind CSS** CDN üzerinden (hızlı yükleme)
- **Alpine.js** minimal JavaScript framework
- **SEO Optimized**: Tüm sayfalar SEO uyumlu
- **Mobile Responsive**: Tüm sayfalar mobil uyumlu

---

## 🚀 Geliştirme Notları

### Yeni Özellik Ekleme
1. Migration oluştur (gerekirse)
2. Model oluştur/güncelle
3. Controller oluştur/güncelle
4. Route ekle (`routes/web.php`)
5. View oluştur (`resources/views/`)
6. Filament Resource ekle (admin panel için)

### Cache Temizleme
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

---

**Son Güncelleme**: 2026-01-17
**Versiyon**: 1.0.0
**Durum**: Production Ready ✅
