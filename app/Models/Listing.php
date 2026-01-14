<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Listing extends Model
{
    use HasFactory, SoftDeletes;

    // Korumalı alan yok, her şeyi doldurabiliriz
    protected $guarded = [];

    // Veri Dönüşümleri (JSON ve Boolean ayarları)
    protected $casts = [
        'payment_methods' => 'array',
        'working_hours' => 'array',
        'gallery' => 'array',
        'services' => 'array',
    ];

    /**
     * SİHİRLİ KISIM: Boot Metodu
     * İlan oluşturulurken veya güncellenirken otomatik çalışır.
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($listing) {
            // 1. Başlık değiştiyse veya yeni kayıt ise Slug oluştur
            if ($listing->isDirty('title') && empty($listing->slug)) {
                $listing->slug = self::generateUniqueSlug($listing->title);
            }
            
            // 2. SEO Başlığı boşsa, Firma Adını ata
            if (empty($listing->seo_title)) {
                $listing->seo_title = $listing->title . ' - Türkiye Firma Rehberi';
            }

            // 3. SEO Açıklaması boşsa, normal açıklamanın ilk 160 karakterini al
            if (empty($listing->seo_description) && !empty($listing->description)) {
                $listing->seo_description = Str::limit(strip_tags($listing->description), 160);
            }
        });
    }

    /**
     * Benzersiz URL (Slug) Oluşturucu
     * Örn: "merkez-medya", "merkez-medya-1", "merkez-medya-2"
     */
    public static function generateUniqueSlug($title)
    {
        $slug = Str::slug($title);
        $originalSlug = $slug;
        $count = 1;

        // Aynı slug var mı kontrol et (Silinenler hariç)
        while (static::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-{$count}";
            $count++;
        }

        return $slug;
    }

    // --- İLİŞKİLER ---

    public function user() { return $this->belongsTo(User::class); }
    public function category() { return $this->belongsTo(Category::class); }
    public function city() { return $this->belongsTo(City::class); }
    public function district() { return $this->belongsTo(District::class); }
    public function neighborhood() { return $this->belongsTo(Neighborhood::class); }
    public function reviews() { return $this->hasMany(Review::class); }
    public function approvedReviews() { return $this->hasMany(Review::class)->where('is_approved', true); }
    public function favorites() { return $this->hasMany(Favorite::class); }

    // --- ACCESSOR'LAR ---

    /**
     * Tam adres string'i oluştur
     */
    public function getFullAddressAttribute()
    {
        $parts = [];
        if ($this->neighborhood) $parts[] = $this->neighborhood->name;
        if ($this->district) $parts[] = $this->district->name;
        if ($this->city) $parts[] = $this->city->name;
        if ($this->address_text) $parts[] = $this->address_text;
        
        return implode(', ', $parts);
    }

    /**
     * Ortalama puan hesapla
     */
    public function getAverageRatingAttribute()
    {
        $approvedReviews = $this->approvedReviews;
        if ($approvedReviews->count() == 0) {
            return 0;
        }
        return round($approvedReviews->avg('rating'), 1);
    }

    /**
     * Toplam yorum sayısı
     */
    public function getReviewsCountAttribute()
    {
        return $this->approvedReviews->count();
    }

    /**
     * SEO dostu URL oluştur
     */
    public function getSeoUrlAttribute()
    {
        if ($this->city && $this->category && $this->city->slug && $this->category->slug) {
            return route('listing.show.slug', [
                'city_slug' => $this->city->slug,
                'category_slug' => $this->category->slug,
                'listing_slug' => $this->slug
            ]);
        }
        return route('listing.show', $this->slug);
    }

}