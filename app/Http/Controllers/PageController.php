<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function corporate()
    {
        // Hakkımızda sayfası
        return view('pages.corporate');
    }

    public function contact()
    {
        // İletişim sayfası
        return view('pages.contact');
    }

    public function privacy()
    {
        // Gizlilik Politikası
        return view('pages.privacy');
    }

    public function pricing()
    {
        // Paketleri statik olarak tanımlıyoruz (ileride veritabanına taşınabilir)
        $packages = [
            [
                'name' => 'Ücretsiz Paket',
                'price' => 0,
                'period' => 'Süresiz',
                'features' => ['1 İlan Hakkı', 'Temel Firma Bilgileri', 'Google Harita Entegrasyonu', 'Mobil Uyumlu Profil'],
                'popular' => false,
            ],
            [
                'name' => 'Premium Paket',
                'price' => 199,
                'period' => 'Aylık',
                'features' => ['Sınırsız İlan', 'Öncelikli Listeleme', 'Özel Logo & Banner', 'Detaylı İstatistikler', 'Sosyal Medya Entegrasyonu'],
                'popular' => true,
            ],
            [
                'name' => 'Kurumsal Paket',
                'price' => 499,
                'period' => 'Aylık',
                'features' => ['Premium Özellikler', 'Manşet Reklamı', 'VIP Destek', 'Özel Tasarım', 'Raporlama & Analiz'],
                'popular' => false,
            ],
        ];

        return view('pages.pricing', compact('packages'));
    }

    public function rules()
    {
        // İlan Verme Kuralları sayfası
        return view('pages.rules');
    }
}