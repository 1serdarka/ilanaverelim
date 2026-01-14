<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Post;
use App\Models\Category;
use App\Models\City;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index()
    {
        $sitemap = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $sitemap .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        
        // Ana sayfa
        $sitemap .= '  <url>' . "\n";
        $sitemap .= '    <loc>' . url('/') . '</loc>' . "\n";
        $sitemap .= '    <lastmod>' . now()->toAtomString() . '</lastmod>' . "\n";
        $sitemap .= '    <changefreq>daily</changefreq>' . "\n";
        $sitemap .= '    <priority>1.0</priority>' . "\n";
        $sitemap .= '  </url>' . "\n";
        
        // İlanlar listesi
        $sitemap .= '  <url>' . "\n";
        $sitemap .= '    <loc>' . route('listings.index') . '</loc>' . "\n";
        $sitemap .= '    <lastmod>' . now()->toAtomString() . '</lastmod>' . "\n";
        $sitemap .= '    <changefreq>daily</changefreq>' . "\n";
        $sitemap .= '    <priority>0.9</priority>' . "\n";
        $sitemap .= '  </url>' . "\n";
        
        // İlanlar
        $listings = Listing::where('status', 1)->latest()->get();
        foreach ($listings as $listing) {
            $sitemap .= '  <url>' . "\n";
            $sitemap .= '    <loc>' . $listing->seo_url . '</loc>' . "\n";
            $sitemap .= '    <lastmod>' . $listing->updated_at->toAtomString() . '</lastmod>' . "\n";
            $sitemap .= '    <changefreq>weekly</changefreq>' . "\n";
            $sitemap .= '    <priority>0.8</priority>' . "\n";
            $sitemap .= '  </url>' . "\n";
        }
        
        // Blog yazıları
        $posts = Post::where('status', 'published')->latest()->get();
        foreach ($posts as $post) {
            $sitemap .= '  <url>' . "\n";
            $sitemap .= '    <loc>' . route('blog.show', $post->slug) . '</loc>' . "\n";
            $sitemap .= '    <lastmod>' . $post->updated_at->toAtomString() . '</lastmod>' . "\n";
            $sitemap .= '    <changefreq>monthly</changefreq>' . "\n";
            $sitemap .= '    <priority>0.7</priority>' . "\n";
            $sitemap .= '  </url>' . "\n";
        }
        
        // Kategoriler
        $categories = Category::all();
        foreach ($categories as $category) {
            $sitemap .= '  <url>' . "\n";
            $sitemap .= '    <loc>' . route('listings.index', ['category_id' => $category->id]) . '</loc>' . "\n";
            $sitemap .= '    <lastmod>' . now()->toAtomString() . '</lastmod>' . "\n";
            $sitemap .= '    <changefreq>weekly</changefreq>' . "\n";
            $sitemap .= '    <priority>0.6</priority>' . "\n";
            $sitemap .= '  </url>' . "\n";
        }
        
        // Şehirler
        $cities = City::all();
        foreach ($cities as $city) {
            $sitemap .= '  <url>' . "\n";
            $sitemap .= '    <loc>' . route('listings.index', ['city_id' => $city->id]) . '</loc>' . "\n";
            $sitemap .= '    <lastmod>' . now()->toAtomString() . '</lastmod>' . "\n";
            $sitemap .= '    <changefreq>weekly</changefreq>' . "\n";
            $sitemap .= '    <priority>0.6</priority>' . "\n";
            $sitemap .= '  </url>' . "\n";
        }
        
        $sitemap .= '</urlset>';
        
        return response($sitemap, 200)
            ->header('Content-Type', 'application/xml');
    }
}
