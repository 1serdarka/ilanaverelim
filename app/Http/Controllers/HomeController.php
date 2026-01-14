<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Models\Listing;
use App\Models\Category;
use App\Models\City;
use App\Models\Favorite;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // 1. MANŞET (SLIDER) SORGUSU
        // Önce "Manşet Olsun" denenleri ara.
        $sliderListings = Listing::where('status', 1)
                                 ->where('is_featured', 1) // 1 = True
                                 ->latest()
                                 ->take(5)
                                 ->get();

        // EĞER HİÇ MANŞET YOKSA? (Site boş görünmesin diye önlem)
        if ($sliderListings->isEmpty()) {
            // Rastgele veya en son eklenen 5 ilanı manşete koy
            $sliderListings = Listing::where('status', 1)
                                     ->latest()
                                     ->take(5)
                                     ->get();
        }

        // 2. VİTRİN (GENEL LİSTE) SORGUSU
        $query = Listing::where('status', 1);

        // --- ARAMA FİLTRELERİ ---
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%')
                  ->orWhereHas('category', function($cat) use ($search) {
                      $cat->where('name', 'like', '%' . $search . '%');
                  })
                  ->orWhereHas('city', function($city) use ($search) {
                      $city->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('city_id')) {
            $query->where('city_id', $request->city_id);
        }

        // Sonuçları Getir
        $listings = $query->latest()->get();

        // 3. SEÇENEKLER (Dropdownlar için) - Cache ile
        $categories = Cache::remember('categories_all', 3600, function () {
            return Category::all();
        });
        $cities = Cache::remember('cities_all', 3600, function () {
            return City::all();
        });

        return view('home', compact('listings', 'sliderListings', 'categories', 'cities'));
    }

    public function show($slug)
    {
        // Eager loading ile ilişkileri yükle
        $listing = Listing::with(['category', 'city', 'district', 'neighborhood', 'user', 'approvedReviews.user'])
                         ->where('slug', $slug)
                         ->where('status', 1)
                         ->firstOrFail();
        
        // Görüntülenme sayısını artır
        $listing->increment('view_count');
        
        // Detay sayfasında "Benzer İlanlar" - eager loading ile
        $relatedListings = Listing::with(['category', 'city', 'district'])
                                  ->where('category_id', $listing->category_id)
                                  ->where('id', '!=', $listing->id)
                                  ->where('status', 1)
                                  ->take(4)
                                  ->get();

        $isFavorite = false;
        if (auth()->check()) {
            $isFavorite = Favorite::where('user_id', auth()->id())
                                 ->where('listing_id', $listing->id)
                                 ->exists();
        }

        return view('show', compact('listing', 'relatedListings', 'isFavorite'));
    }

    public function showBySlug($city_slug, $category_slug, $listing_slug)
    {
        // SEO dostu URL: /sehir/kategori/firma-adi
        $listing = Listing::with(['category', 'city', 'district', 'neighborhood', 'user', 'approvedReviews.user'])
                         ->whereHas('city', function($q) use ($city_slug) {
                             $q->where('slug', $city_slug);
                         })
                         ->whereHas('category', function($q) use ($category_slug) {
                             $q->where('slug', $category_slug);
                         })
                         ->where('slug', $listing_slug)
                         ->where('status', 1)
                         ->firstOrFail();
        
        // Görüntülenme sayısını artır
        $listing->increment('view_count');
        
        // Detay sayfasında "Benzer İlanlar" - eager loading ile
        $relatedListings = Listing::with(['category', 'city', 'district'])
                                  ->where('category_id', $listing->category_id)
                                  ->where('id', '!=', $listing->id)
                                  ->where('status', 1)
                                  ->take(4)
                                  ->get();

        // Favori durumu kontrolü
        $isFavorite = false;
        if (auth()->check()) {
            $isFavorite = \App\Models\Favorite::where('user_id', auth()->id())
                                             ->where('listing_id', $listing->id)
                                             ->exists();
        }

        return view('show', compact('listing', 'relatedListings', 'isFavorite'));
    }
    public function listings(Request $request)
    {
        // Eager loading ile performans optimizasyonu
        $query = Listing::with(['category', 'city', 'district', 'neighborhood', 'approvedReviews'])
                       ->where('status', 1);

        // 1. Arama Filtresi (Başlık, açıklama, kategori ve şehirde ara)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%')
                  ->orWhereHas('category', function($cat) use ($search) {
                      $cat->where('name', 'like', '%' . $search . '%');
                  })
                  ->orWhereHas('city', function($city) use ($search) {
                      $city->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        // 2. Kategori Filtresi
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // 3. Şehir Filtresi
        if ($request->filled('city_id')) {
            $query->where('city_id', $request->city_id);
        }

        // 4. İlçe Filtresi
        if ($request->filled('district_id')) {
            $query->where('district_id', $request->district_id);
        }

        // 5. Sıralama
        $sortBy = $request->get('sort', 'latest');
        switch($sortBy) {
            case 'rating':
                $query->withAvg('approvedReviews', 'rating')
                      ->orderBy('approved_reviews_avg_rating', 'desc')
                      ->orderBy('view_count', 'desc');
                break;
            case 'views':
                $query->orderBy('view_count', 'desc');
                break;
            case 'name':
                $query->orderBy('title', 'asc');
                break;
            case 'featured':
                $query->orderBy('is_featured', 'desc')->orderBy('created_at', 'desc');
                break;
            default: // latest
                $query->latest();
                break;
        }

        // Sonuçları Sayfala (Her sayfada 12 ilan)
        $listings = $query->paginate(12)->withQueryString();

        // Filtreler için verileri çek (Cache ile)
        $categories = Cache::remember('categories_all', 3600, function () {
            return Category::orderBy('name')->get();
        });
        $cities = Cache::remember('cities_all', 3600, function () {
            return City::orderBy('name')->get();
        });
        
        // Seçilen şehre göre ilçeleri getir (Eğer şehir seçiliyse) - Cache ile
        $districts = [];
        if ($request->filled('city_id')) {
            $districts = Cache::remember('districts_city_' . $request->city_id, 3600, function () use ($request) {
                return \App\Models\District::where('city_id', $request->city_id)->orderBy('name')->get();
            });
        }

        return view('listings.index', compact('listings', 'categories', 'cities', 'districts'));
    }
}