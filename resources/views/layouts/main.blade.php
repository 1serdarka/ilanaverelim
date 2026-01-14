<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    @php
        $settings = \App\Models\Setting::first();
        $siteName = $settings->site_name ?? 'ilanaverelim.com';
        $logo = $settings->logo ? asset('storage/' . $settings->logo) : null;
        $favicon = $settings->favicon ? asset('storage/' . $settings->favicon) : null;
    @endphp
    
    {{-- Favicon --}}
    @if($favicon)
        <link rel="icon" type="image/png" href="{{ $favicon }}">
        <link rel="shortcut icon" type="image/png" href="{{ $favicon }}">
        <link rel="apple-touch-icon" href="{{ $favicon }}">
    @else
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @endif
    
    {{-- SEO Meta Tags --}}
    <title>@yield('title', $siteName . ' - Türkiye\'nin Firma Rehberi')</title>
    <meta name="description" content="@yield('description', 'Türkiye\'nin en kapsamlı firma rehberi. Aradığınız hizmet veya işletme bir tık uzağınızda.')">
    <meta name="keywords" content="@yield('keywords', 'firma rehberi, ilan, hizmet, işletme')">
    <meta name="author" content="{{ $siteName }}">
    <meta name="robots" content="index, follow">
    <meta name="language" content="Turkish">
    
    {{-- Open Graph Meta Tags --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="@yield('og:title', $siteName . ' - Türkiye\'nin Firma Rehberi')">
    <meta property="og:description" content="@yield('og:description', 'Türkiye\'nin en kapsamlı firma rehberi. Aradığınız hizmet veya işletme bir tık uzağınızda.')">
    <meta property="og:url" content="{{ url()->current() }}">
    @if($logo)
        <meta property="og:image" content="{{ $logo }}">
    @endif
    <meta property="og:locale" content="tr_TR">
    
    {{-- Twitter Card Meta Tags --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('twitter:title', $siteName . ' - Türkiye\'nin Firma Rehberi')">
    <meta name="twitter:description" content="@yield('twitter:description', 'Türkiye\'nin en kapsamlı firma rehberi.')">
    @if($logo)
        <meta name="twitter:image" content="{{ $logo }}">
    @endif
    
    @stack('head')
    
    {{-- Google Analytics & Tag Manager --}}
    @php
        $settings = \App\Models\Setting::first();
        $gaActive = $settings->google_analytics_active ?? true;
        $gaId = $settings->google_analytics_id ?? null;
        $gtmId = $settings->google_tag_manager_id ?? null;
        $gaAnonymizeIp = $settings->google_analytics_anonymize_ip ?? true;
    @endphp
    
    @if($gaActive && $gtmId)
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','{{ $gtmId }}');</script>
    <!-- End Google Tag Manager -->
    @elseif($gaActive && $gaId)
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaId }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '{{ $gaId }}', {
            @if($gaAnonymizeIp)
            'anonymize_ip': true,
            @endif
            'cookie_flags': 'SameSite=None;Secure'
        });
    </script>
    @endif
    
    @if($gaActive && $settings->google_analytics_custom_code ?? null)
    <!-- Özel Google Analytics Kodu -->
    {!! $settings->google_analytics_custom_code !!}
    @endif
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js" defer></script>
    <style>
        body { 
            font-family: 'Inter', sans-serif;
        }
        
        /* Smooth scroll */
        html {
            scroll-behavior: smooth;
        }
        
        /* Custom animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .animate-fadeInUp {
            animation: fadeInUp 0.6s ease-out;
        }
        
        .animate-fadeIn {
            animation: fadeIn 0.4s ease-out;
        }
        
        /* Gradient text */
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Card hover effects */
        .card-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        /* Glass morphism effect */
        .glass {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 5px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
        
        /* Loading skeleton */
        .skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s ease-in-out infinite;
        }
        
        @keyframes loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
    </style>
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">

    {{-- TEK VE GÜNCEL NAVBAR (Eski HTML kodları buradan silindi) --}}
    @include('partials.nav')

    {{-- SAYFA İÇERİĞİ --}}
    <main class="flex-grow">
        @yield('content')
    </main>

   {{-- VERİTABANINDAN AYARLARI ÇEKİYORUZ --}}
    @php
        $settings = \App\Models\SiteSetting::all()->pluck('value', 'key');
    @endphp

    <footer class="bg-gray-900 text-white pt-16 pb-8 mt-auto border-t border-gray-800">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                
                {{-- 1. Logo ve Hakkımızda --}}
                <div class="space-y-4">
                    <a href="/" class="flex items-center gap-3 group">
                        @php
                            $mainSettings = \App\Models\Setting::first();
                            $footerLogo = $mainSettings->logo ? asset('storage/' . $mainSettings->logo) : null;
                            $footerSiteName = $mainSettings->site_name ?? ($settings['site_title'] ?? 'ilanaverelim.com');
                        @endphp
                        @if($footerLogo)
                            <img src="{{ $footerLogo }}" alt="{{ $footerSiteName }}" class="h-10 w-auto object-contain opacity-90 group-hover:opacity-100 transition-opacity" loading="lazy">
                        @endif
                        <span class="block text-2xl font-black tracking-tighter text-white group-hover:text-blue-400 transition-colors">
                            {{ $footerSiteName }}
                        </span>
                    </a>
                    <p class="text-gray-400 text-sm leading-relaxed">
                        Türkiye'nin en kapsamlı firma rehberi. <br>
                        Aradığınız hizmet veya işletme bir tık uzağınızda.
                    </p>
                    <div class="flex gap-4 pt-2">
                        @if(!empty($settings['instagram']) && $settings['instagram'] != '#')
                            <a href="{{ $settings['instagram'] }}" target="_blank" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-gradient-to-r hover:from-purple-600 hover:to-pink-600 transition group" title="Instagram">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            </a>
                        @endif
                        @if(!empty($settings['facebook']) && $settings['facebook'] != '#')
                            <a href="{{ $settings['facebook'] }}" target="_blank" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-blue-600 transition" title="Facebook">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            </a>
                        @endif
                        @if(!empty($settings['twitter']) && $settings['twitter'] != '#')
                            <a href="{{ $settings['twitter'] }}" target="_blank" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-blue-400 transition" title="Twitter">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                            </a>
                        @endif
                        @if(!empty($settings['linkedin']) && $settings['linkedin'] != '#')
                            <a href="{{ $settings['linkedin'] }}" target="_blank" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-blue-700 transition" title="LinkedIn">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                            </a>
                        @endif
                        @if(!empty($settings['youtube']) && $settings['youtube'] != '#')
                            <a href="{{ $settings['youtube'] }}" target="_blank" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-red-600 transition" title="YouTube">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                            </a>
                        @endif
                    </div>
                </div>

                {{-- 2. Menü --}}
                <div>
                    <h4 class="font-bold text-lg mb-6 border-b border-gray-800 pb-2 inline-block">Kurumsal</h4>
                    <ul class="space-y-3 text-sm text-gray-400">
                        <li><a href="{{ route('corporate') }}" class="hover:text-white transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Hakkımızda
                        </a></li>
                        <li><a href="{{ route('rules') }}" class="hover:text-white transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            İlan Verme Kuralları
                        </a></li>
                        <li><a href="{{ route('privacy') }}" class="hover:text-white transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            Gizlilik Politikası
                        </a></li>
                    </ul>
                </div>

                {{-- 3. Kategoriler --}}
                <div>
                    <h4 class="font-bold text-lg mb-6 border-b border-gray-800 pb-2 inline-block">Hızlı Erişim</h4>
                    <ul class="space-y-3 text-sm text-gray-400">
                        <li><a href="{{ route('listings.index') }}" class="hover:text-white transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            Tüm İlanlar
                        </a></li>
                        <li><a href="{{ route('pricing') }}" class="hover:text-white transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Paketler & Fiyatlar
                        </a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            İletişim
                        </a></li>
                    </ul>
                </div>

                {{-- 4. Dinamik İletişim --}}
                <div>
                    <h4 class="font-bold text-lg mb-6 border-b border-gray-800 pb-2 inline-block">Bize Ulaşın</h4>
                    <ul class="space-y-4">
                        
                        {{-- Telefon --}}
                        @if(!empty($settings['phone']))
                        <li>
                            <a href="tel:{{ str_replace(' ', '', $settings['phone']) }}" class="group flex items-start gap-3 hover:text-red-500 transition">
                                <div class="w-8 h-8 bg-gray-800 rounded-lg flex items-center justify-center group-hover:bg-red-600 group-hover:text-white transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                </div>
                                <div>
                                    <span class="block text-xs text-gray-500 font-bold uppercase">Müşteri Hizmetleri</span>
                                    <span class="text-sm font-bold text-white group-hover:text-red-500">{{ $settings['phone'] }}</span>
                                </div>
                            </a>
                        </li>
                        @endif

                        {{-- WhatsApp --}}
                        @if(!empty($settings['whatsapp']))
                        <li>
                            <a href="https://wa.me/9{{ preg_replace('/[^0-9]/', '', $settings['whatsapp']) }}" target="_blank" class="group flex items-start gap-3 hover:text-green-500 transition">
                                <div class="w-8 h-8 bg-gray-800 rounded-lg flex items-center justify-center group-hover:bg-green-600 group-hover:text-white transition">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                                </div>
                                <div>
                                    <span class="block text-xs text-gray-500 font-bold uppercase">WhatsApp Destek</span>
                                    <span class="text-sm font-bold text-white group-hover:text-green-500">{{ $settings['whatsapp'] }}</span>
                                </div>
                            </a>
                        </li>
                        @endif

                        {{-- Email --}}
                        @if(!empty($settings['email']))
                        <li>
                            <a href="mailto:{{ $settings['email'] }}" class="group flex items-start gap-3 hover:text-blue-500 transition">
                                <div class="w-8 h-8 bg-gray-800 rounded-lg flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                </div>
                                <div>
                                    <span class="block text-xs text-gray-500 font-bold uppercase">E-Posta</span>
                                    <span class="text-sm font-bold text-white group-hover:text-blue-500">{{ $settings['email'] }}</span>
                                </div>
                            </a>
                        </li>
                        @endif

                    </ul>
                </div>

            </div>

            <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center text-xs text-gray-500">
                @php
                    $mainSettings = \App\Models\Setting::first();
                    $copyrightSiteName = $mainSettings->site_name ?? ($settings['site_title'] ?? 'ilanaverelim.com');
                @endphp
                <p>&copy; {{ date('Y') }} {{ $copyrightSiteName }} - Tüm Hakları Saklıdır.</p>
                <div class="flex gap-4 mt-4 md:mt-0">
                    {{-- ADRESİ DE DİNAMİK YAPTIK --}}
                    <span>{{ $settings['address'] ?? 'Türkiye' }}</span>
                </div>
            </div>
        </div>
    </footer>
    
    {{-- Google Analytics Event Tracking --}}
    @include('partials.ga-events')
</body>
</html>