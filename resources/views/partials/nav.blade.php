@php
    // Ayarı veritabanından çek, yoksa varsayılan olarak '1' (Açık) kabul et
    $loginSetting = \App\Models\SiteSetting::where('key', 'login_enabled')->first();
    $isLoginOpen = $loginSetting ? $loginSetting->value : '1';
    
    // Site ayarlarından logo ve site adını çek
    $settings = \App\Models\Setting::first();
    $siteName = $settings->site_name ?? 'ilanaverelim.com';
    $logo = $settings->logo ? asset('storage/' . $settings->logo) : null;
@endphp

<nav class="bg-white/95 backdrop-blur-md border-b border-gray-200/50 sticky top-0 z-50 shadow-sm">
    <div class="container mx-auto px-4 h-24 md:h-28 flex items-center justify-between">
        
        <a href="{{ route('home') }}" class="flex items-center gap-4 group">
            @if($logo)
                <img src="{{ $logo }}" alt="{{ $siteName }}" class="h-20 md:h-28 w-auto object-contain group-hover:opacity-80 transition-opacity duration-300 max-w-[300px] md:max-w-[400px]" loading="eager" style="max-height: 80px;">
            @else
                <div class="w-12 h-12 md:w-14 md:h-14 bg-gradient-to-br from-blue-600 to-purple-600 rounded-xl flex items-center justify-center shadow-lg group-hover:shadow-xl transition-all duration-300 group-hover:scale-110">
                    <span class="text-white font-black text-xl md:text-2xl">İ</span>
                </div>
            @endif
            <span class="text-2xl md:text-3xl font-black tracking-tighter bg-gradient-to-r from-gray-900 to-gray-700 bg-clip-text text-transparent group-hover:from-blue-600 group-hover:to-purple-600 transition-all duration-300 hidden md:block">
                {{ $siteName }}
            </span>
        </a>

        <div class="hidden md:flex items-center gap-2">
            <a href="{{ route('home') }}" class="font-bold text-gray-700 hover:text-blue-600 px-4 py-2 rounded-xl transition-all duration-300 hover:bg-blue-50">Ana Sayfa</a>
            <a href="{{ route('listings.index') }}" class="font-bold text-gray-700 hover:text-blue-600 px-4 py-2 rounded-xl transition-all duration-300 hover:bg-blue-50">İlanlar</a>
            <a href="{{ route('corporate') }}" class="font-bold text-gray-700 hover:text-blue-600 px-4 py-2 rounded-xl transition-all duration-300 hover:bg-blue-50">Kurumsal</a>
        </div>

        <div class="flex items-center gap-4">
            
            @auth
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center gap-2 font-bold text-gray-700 hover:text-red-600 transition">
                        <span>{{ Auth::user()->name }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-gray-100 py-2">
                        <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Mağaza Paneli</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-50 font-bold">Çıkış Yap</button>
                        </form>
                    </div>
                </div>

                <a href="{{ route('dashboard.create') }}" class="hidden md:flex items-center gap-2 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-6 py-3 rounded-xl font-black text-sm shadow-lg shadow-blue-200 transition-all duration-300 transform hover:-translate-y-0.5 hover:shadow-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span>Ücretsiz İlan Ver</span>
                </a>
            @else
                @if($isLoginOpen == '1') 
                    <div class="hidden md:flex items-center gap-4">
                        <a href="{{ route('login') }}" class="font-bold text-gray-600 hover:text-red-600 transition">Giriş Yap</a>
                        <a href="{{ route('register') }}" class="bg-gradient-to-r from-gray-900 to-black hover:from-gray-800 hover:to-gray-900 text-white px-6 py-3 rounded-xl font-black text-sm transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
                            Mağaza Aç
                        </a>
                    </div>
                @else
                    <span class="text-xs font-bold text-amber-600 border border-amber-200 bg-amber-50 px-3 py-1 rounded-full flex items-center gap-1">
                        🔒 Üyelik Kapalı
                    </span>
                @endif

                @if($isLoginOpen == '1')
                <a href="{{ route('dashboard.create') }}" class="md:hidden bg-red-600 text-white px-4 py-2 rounded-lg font-bold text-sm">
                    + İlan Ver
                </a>
                @endif

            @endauth

        </div>
    </div>
</nav>