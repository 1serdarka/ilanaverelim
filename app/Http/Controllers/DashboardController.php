<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Listing;
use App\Models\Category;
use App\Models\City;
use App\Models\District;
use App\Helpers\ImageHelper;

class DashboardController extends Controller
{
    public function index()
    {
        $activeListings = Listing::where('user_id', Auth::id())->where('status', 1)->count();
        $pendingListings = Listing::where('user_id', Auth::id())->where('status', 0)->count();
        $totalViews = Listing::where('user_id', Auth::id())->sum('view_count') ?? 0;
        $favoritesCount = \App\Models\Favorite::where('user_id', Auth::id())->count();
        $reviewsCount = \App\Models\Review::whereHas('listing', function($q) {
            $q->where('user_id', Auth::id());
        })->where('is_approved', true)->count();

        return view('dashboard.index', compact('activeListings', 'pendingListings', 'totalViews', 'favoritesCount', 'reviewsCount'));
    }

    public function myListings()
    {
        $listings = Listing::where('user_id', Auth::id())->latest()->paginate(10);
        return view('dashboard.my-listings', compact('listings'));
    }

    public function createListing()
    {
        $categories = Cache::remember('categories_all', 3600, function () {
            return Category::all();
        });
        $cities = Cache::remember('cities_all', 3600, function () {
            return City::orderBy('name', 'asc')->get();
        });
        return view('dashboard.create', compact('categories', 'cities'));
    }

    public function storeListing(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'city_id' => 'required|exists:cities,id',
            'district_id' => 'required|exists:districts,id',
            'neighborhood_id' => 'nullable|exists:neighborhoods,id',
            'description' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'address_text' => 'nullable|string',
            'map_code' => 'nullable|string',
            'logo' => 'nullable|image|max:2048',
            'image' => 'nullable|image|max:4096',
            'gallery.*' => 'nullable|image|max:4096',
        ]);

        // Logo yükleme (optimize edilmiş)
        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = ImageHelper::storeLogo($request->file('logo'));
            // Thumbnail oluştur
            ImageHelper::storeThumbnail($request->file('logo'), 'listings/logos/thumbnails');
        }

        // Kapak fotoğrafı yükleme (optimize edilmiş)
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = ImageHelper::storeCover($request->file('image'));
            // Thumbnail oluştur
            ImageHelper::storeThumbnail($request->file('image'), 'listings/covers/thumbnails');
        }

        // Galeri yükleme (optimize edilmiş)
        $galleryPaths = [];
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $photo) {
                $galleryPaths[] = ImageHelper::storeGallery($photo);
                // Thumbnail oluştur
                ImageHelper::storeThumbnail($photo, 'listings/gallery/thumbnails');
            }
        }

        // İlanı oluştur (Model otomatik slug oluşturacak)
        Listing::create([
            'user_id' => Auth::id(),
            'category_id' => $validated['category_id'],
            'city_id' => $validated['city_id'],
            'district_id' => $validated['district_id'],
            'neighborhood_id' => $validated['neighborhood_id'] ?? null,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'whatsapp' => $validated['whatsapp'] ?? null,
            'address_text' => $validated['address_text'] ?? null,
            'map_code' => $validated['map_code'] ?? null,
            'logo' => $logoPath,
            'image' => $imagePath,
            'gallery' => !empty($galleryPaths) ? json_encode($galleryPaths) : null,
            'status' => 0, // Onay bekliyor
        ]);

        return redirect()->route('dashboard.listings')->with('success', 'İlanınız başarıyla eklendi, onay bekliyor.');
    }

    public function editListing($id)
    {
        $listing = Listing::where('id', $id)
                         ->where('user_id', Auth::id())
                         ->firstOrFail();
        
        $categories = Cache::remember('categories_all', 3600, function () {
            return Category::all();
        });
        $cities = Cache::remember('cities_all', 3600, function () {
            return City::orderBy('name', 'asc')->get();
        });
        $districts = Cache::remember('districts_city_' . $listing->city_id, 3600, function () use ($listing) {
            return District::where('city_id', $listing->city_id)->orderBy('name', 'asc')->get();
        });
        
        return view('dashboard.edit', compact('listing', 'categories', 'cities', 'districts'));
    }

    public function updateListing(Request $request, $id)
    {
        $listing = Listing::where('id', $id)
                         ->where('user_id', Auth::id())
                         ->firstOrFail();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'city_id' => 'required|exists:cities,id',
            'district_id' => 'required|exists:districts,id',
            'neighborhood_id' => 'nullable|exists:neighborhoods,id',
            'description' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'address_text' => 'nullable|string',
            'map_code' => 'nullable|string',
            'logo' => 'nullable|image|max:2048',
            'image' => 'nullable|image|max:4096',
            'gallery.*' => 'nullable|image|max:4096',
        ]);

        // Logo yükleme (optimize edilmiş)
        if ($request->hasFile('logo')) {
            // Eski logoyu sil
            ImageHelper::deleteImage($listing->logo);
            $logoPath = ImageHelper::storeLogo($request->file('logo'));
            // Thumbnail oluştur
            ImageHelper::storeThumbnail($request->file('logo'), 'listings/logos/thumbnails');
            $validated['logo'] = $logoPath;
        }

        // Kapak fotoğrafı yükleme (optimize edilmiş)
        if ($request->hasFile('image')) {
            // Eski resmi sil
            ImageHelper::deleteImage($listing->image);
            $imagePath = ImageHelper::storeCover($request->file('image'));
            // Thumbnail oluştur
            ImageHelper::storeThumbnail($request->file('image'), 'listings/covers/thumbnails');
            $validated['image'] = $imagePath;
        }

        // Galeri yükleme (optimize edilmiş)
        if ($request->hasFile('gallery')) {
            $galleryPaths = [];
            foreach ($request->file('gallery') as $photo) {
                $galleryPaths[] = ImageHelper::storeGallery($photo);
                // Thumbnail oluştur
                ImageHelper::storeThumbnail($photo, 'listings/gallery/thumbnails');
            }
            $validated['gallery'] = json_encode($galleryPaths);
        }

        // Status'u 0 (onay bekliyor) yap
        $validated['status'] = 0;

        $listing->update($validated);

        return redirect()->route('dashboard.listings')->with('success', 'İlanınız başarıyla güncellendi. Değişiklikleriniz admin onayından sonra yayınlanacaktır.');
    }
}