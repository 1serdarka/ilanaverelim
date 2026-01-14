<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController; // Bu satır Garsonu çağırır
use App\Http\Controllers\AuthController; // Bunu en tepeye eklemeyi unutma


	// GİRİŞ VE KAYIT ROTALARI (Sadece misafirler görebilir)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    
    // --- YENİ EKLENENLER (Şifre Sıfırlama) ---
    // 1. Şifremi Unuttum Formu Göster
    Route::get('/sifremi-unuttum', [AuthController::class, 'showForgotPassword'])->name('password.request');
    
    // 2. Sıfırlama Linki Gönder (Email)
    Route::post('/sifremi-unuttum', [AuthController::class, 'sendResetLink'])->name('password.email');
    
    // 3. Yeni Şifre Belirleme Ekranı (Maile gelen link)
    Route::get('/sifre-sifirla/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    
    // 4. Yeni Şifreyi Kaydet
    Route::post('/sifre-sifirla', [AuthController::class, 'resetPassword'])->name('password.update');

});

// ÇIKIŞ ROTASI (Sadece giriş yapanlar)
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
// Ana Sayfa Rotası
Route::get('/', [HomeController::class, 'index'])->name('home');

// Detay Sayfası Rotası (SEO dostu: /sehir/kategori/firma-adi veya /ilan/slug)
Route::get('/ilan/{slug}', [HomeController::class, 'show'])->name('listing.show');
Route::get('/{city_slug}/{category_slug}/{listing_slug}', [HomeController::class, 'showBySlug'])->name('listing.show.slug');
Route::post('/ilan/{slug}/yorum', [App\Http\Controllers\ReviewController::class, 'store'])
    ->middleware('throttle:review-submission')
    ->name('review.store');

// Favori Toggle (AJAX - auth gerekli)
Route::post('/ilan/{id}/favori', [App\Http\Controllers\FavoriteController::class, 'toggle'])->name('favorite.toggle')->middleware('auth');

// İlanlar Listesi
Route::get('/ilanlar', [App\Http\Controllers\HomeController::class, 'listings'])->name('listings.index');

// Sitemap
Route::get('/sitemap.xml', [App\Http\Controllers\SitemapController::class, 'index'])->name('sitemap');

// Blog
Route::get('/blog', [App\Http\Controllers\BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [App\Http\Controllers\BlogController::class, 'show'])->name('blog.show');

// Kurumsal Sayfalar
Route::get('/hakkimizda', [App\Http\Controllers\PageController::class, 'corporate'])->name('corporate');
Route::get('/iletisim', [App\Http\Controllers\PageController::class, 'contact'])->name('contact');
Route::get('/gizlilik-politikasi', [App\Http\Controllers\PageController::class, 'privacy'])->name('privacy');
Route::get('/ilan-verme-kurallari', [App\Http\Controllers\PageController::class, 'rules'])->name('rules');
Route::get('/paketler', [App\Http\Controllers\PageController::class, 'pricing'])->name('pricing');

// Konum AJAX Rotaları
Route::get('/get-districts/{city_id}', [App\Http\Controllers\LocationController::class, 'getDistricts'])->name('get.districts');
Route::get('/get-neighborhoods/{district_id}', [App\Http\Controllers\LocationController::class, 'getNeighborhoods'])->name('get.neighborhoods');

// KULLANICI PANELİ (Sadece giriş yapanlar girebilir)
Route::middleware(['auth'])->group(function () {
    // Panel Ana Sayfa
    Route::get('/panel', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    
    // İlanlarım
    Route::get('/panel/ilanlarim', [App\Http\Controllers\DashboardController::class, 'myListings'])->name('dashboard.listings');
    
    // İlan Ekleme
    Route::get('/panel/ilan-ekle', [App\Http\Controllers\DashboardController::class, 'createListing'])->name('dashboard.create');
    Route::post('/panel/ilan-ekle', [App\Http\Controllers\DashboardController::class, 'storeListing'])->name('dashboard.store');
    
        // İlan Düzenleme
        Route::get('/panel/ilan-duzenle/{id}', [App\Http\Controllers\DashboardController::class, 'editListing'])->name('dashboard.edit');
        Route::put('/panel/ilan-duzenle/{id}', [App\Http\Controllers\DashboardController::class, 'updateListing'])
            ->middleware('throttle:form-submission')
            ->name('dashboard.update');
        
        // Favoriler
        Route::get('/panel/favorilerim', [App\Http\Controllers\FavoriteController::class, 'index'])->name('dashboard.favorites');
});