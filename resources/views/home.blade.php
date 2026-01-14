@extends('layouts.main')

@section('content')

{{-- 1. HERO ALANI (MODERN VE GÖRSEL ÇEKİCİ) --}}
<div class="relative bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 pt-24 pb-32 border-b border-gray-100 overflow-hidden">
    {{-- Background decoration --}}
    <div class="absolute inset-0 opacity-5">
        <div class="absolute top-0 left-0 w-96 h-96 bg-blue-600 rounded-full mix-blend-multiply filter blur-3xl"></div>
        <div class="absolute top-0 right-0 w-96 h-96 bg-purple-600 rounded-full mix-blend-multiply filter blur-3xl"></div>
        <div class="absolute bottom-0 left-1/2 w-96 h-96 bg-indigo-600 rounded-full mix-blend-multiply filter blur-3xl"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        
        {{-- Başlık --}}
        <div class="text-center max-w-4xl mx-auto mb-12 animate-fadeInUp">
            <h1 class="text-5xl md:text-6xl lg:text-7xl font-black text-slate-900 tracking-tight mb-6 leading-tight">
                Şehrin <span class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 bg-clip-text text-transparent">En İyilerini</span> Keşfet
            </h1>
            <p class="text-xl md:text-2xl text-slate-600 font-medium mb-2">
                Aradığınız usta, hizmet veya firma...
            </p>
            <p class="text-lg text-slate-500 font-medium">
                Binlerce seçenek tek adreste
            </p>
        </div>

        {{-- ARAMA KUTUSU (MODERN VE PREMIUM) --}}
        <div class="max-w-6xl mx-auto animate-fadeIn">
            <form action="{{ route('listings.index') }}" method="GET" class="glass p-3 rounded-3xl shadow-2xl shadow-blue-500/10 border border-white/50 flex flex-col md:flex-row items-center gap-2 md:divide-x divide-gray-200/50">
                
                {{-- 1. Kelime Ara --}}
                <div class="w-full md:w-2/5 relative p-2">
                    <div class="absolute inset-y-0 left-5 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" name="search" placeholder="Ne arıyorsunuz? (Örn: Çiçekçi, Nakliyat)" 
                           class="w-full h-16 pl-14 pr-4 bg-transparent outline-none text-slate-800 placeholder-gray-400 font-medium text-lg focus:ring-2 focus:ring-blue-500/20 rounded-xl transition">
                </div>

                {{-- 2. Kategori Seç --}}
                <div class="w-full md:w-1/4 relative p-2">
                    <div class="absolute inset-y-0 left-5 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </div>
                    <select name="category_id" class="w-full h-16 pl-14 pr-10 bg-transparent outline-none text-slate-800 cursor-pointer appearance-none font-medium text-lg focus:ring-2 focus:ring-blue-500/20 rounded-xl transition">
                        <option value="">Kategori Seçin</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    <svg class="w-5 h-5 text-gray-400 absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </div>

                {{-- 3. Şehir Seç --}}
                <div class="w-full md:w-1/4 relative p-2">
                    <div class="absolute inset-y-0 left-5 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <select name="city_id" class="w-full h-16 pl-14 pr-10 bg-transparent outline-none text-slate-800 cursor-pointer appearance-none font-medium text-lg focus:ring-2 focus:ring-blue-500/20 rounded-xl transition">
                        <option value="">Tüm Türkiye</option>
                        @foreach($cities as $city)
                            <option value="{{ $city->id }}">{{ $city->name }}</option>
                        @endforeach
                    </select>
                    <svg class="w-5 h-5 text-gray-400 absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </div>

                {{-- Buton (PREMIUM GRADIENT) --}}
                <div class="w-full md:w-auto p-2">
                    <button type="submit" class="w-full bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 hover:from-blue-700 hover:via-purple-700 hover:to-pink-700 text-white font-black h-16 px-10 rounded-2xl transition-all duration-300 shadow-xl shadow-blue-500/30 hover:shadow-2xl hover:shadow-blue-500/40 flex items-center justify-center gap-2 whitespace-nowrap transform hover:scale-105 active:scale-95">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        ARA
                    </button>
                </div>
            </form>

            {{-- Hızlı Linkler (MODERN PILLS) --}}
            <div class="flex flex-wrap justify-center gap-3 mt-10 animate-fadeIn">
                @foreach($categories->take(6) as $cat)
                    <a href="{{ route('listings.index', ['category_id' => $cat->id]) }}" 
                       class="glass border border-white/30 text-slate-700 px-6 py-3 rounded-full text-sm font-bold hover:bg-gradient-to-r hover:from-blue-600 hover:to-purple-600 hover:text-white hover:border-transparent transition-all duration-300 shadow-md hover:shadow-lg transform hover:scale-105">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- 2. VİTRİN İLANLARI (MODERN SECTION) --}}
<div class="bg-gradient-to-b from-white via-gray-50 to-white py-24">
    <div class="container mx-auto px-4">
        
        <div class="flex items-center justify-between mb-12">
            <div>
                <span class="inline-block bg-gradient-to-r from-blue-600 to-purple-600 text-white text-xs font-black px-4 py-1 rounded-full mb-3">ÖNE ÇIKANLAR</span>
                <h2 class="text-3xl md:text-4xl font-black text-slate-900 mb-2">Vitrin İlanları</h2>
                <p class="text-slate-600 text-base font-medium">Öne çıkan en güvenilir firmalar</p>
            </div>
            <a href="{{ route('listings.index') }}" class="hidden md:flex items-center gap-2 text-base font-bold text-white bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 px-6 py-3 rounded-xl transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
                Tümünü Gör
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
            </a>
        </div>

        @if($sliderListings->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($sliderListings as $index => $ilan)
                    {{-- İLAN KARTI (MODERN VE PREMIUM) --}}
                    <div class="bg-white rounded-3xl border border-gray-100 shadow-lg hover:shadow-2xl card-hover group flex flex-col h-full overflow-hidden animate-fadeInUp" style="animation-delay: {{ $index * 0.1 }}s">
                        
                        {{-- 1. RESİM ALANI (MODERN OVERLAY) --}}
                        <div class="relative h-64 bg-gradient-to-br from-gray-100 to-gray-200 overflow-hidden">
                            <a href="{{ route('listing.show', $ilan->slug) }}" class="block w-full h-full">
                                @if($ilan->image)
                                    <img src="{{ asset('storage/' . $ilan->image) }}" alt="{{ $ilan->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-all duration-700" loading="lazy">
                                @else
                                    <div class="flex h-full items-center justify-center text-gray-300 bg-gradient-to-br from-gray-100 to-gray-200">
                                        <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                @endif
                                
                                {{-- Gradient overlay on hover --}}
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            </a>
                            
                            {{-- Badge (Öne Çıkan) --}}
                            @if($ilan->is_featured)
                                <span class="absolute top-4 right-4 bg-gradient-to-r from-yellow-400 to-orange-500 text-white text-xs font-black px-4 py-1.5 rounded-full shadow-xl backdrop-blur-sm border border-white/20 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                    Öne Çıkan
                                </span>
                            @endif
                            
                            {{-- Category badge --}}
                            @if($ilan->category)
                                <span class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm text-gray-800 text-xs font-bold px-3 py-1.5 rounded-full shadow-lg">
                                    {{ $ilan->category->name }}
                                </span>
                            @endif
                        </div>

                        {{-- 2. İÇERİK ALANI (MODERN TYPOGRAPHY) --}}
                        <div class="p-6 flex flex-col flex-1">
                            
                            {{-- Başlık ve Logo Satırı --}}
                            <div class="flex justify-between items-start gap-3 mb-3">
                                <div class="flex-1">
                                    <h3 class="font-black text-slate-900 text-lg leading-tight mb-2 line-clamp-2 group-hover:text-blue-600 transition-colors">
                                        <a href="{{ route('listing.show', $ilan->slug) }}">
                                            {{ $ilan->title }}
                                        </a>
                                    </h3>
                                    {{-- Konum --}}
                                    <p class="text-sm text-slate-500 flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                        <span>{{ $ilan->district->name ?? 'Merkez' }} / {{ $ilan->city->name ?? '' }}</span>
                                    </p>
                                </div>
                                
                                {{-- LOGO (MODERN BADGE STYLE) --}}
                                <div class="w-14 h-14 flex-shrink-0 bg-gradient-to-br from-gray-50 to-gray-100 border-2 border-gray-200 rounded-xl p-1 flex items-center justify-center shadow-md group-hover:border-blue-300 transition-colors">
                                    @if($ilan->logo)
                                        <img src="{{ asset('storage/' . $ilan->logo) }}" alt="{{ $ilan->title }}" class="w-full h-full object-contain rounded-lg" loading="lazy">
                                    @else
                                        <div class="text-[9px] font-black text-gray-400 text-center leading-tight">LOGO</div>
                                    @endif
                                </div>
                            </div>

                            {{-- Alt Bilgi (MODERN BOTTOM BAR) --}}
                            <div class="mt-auto pt-5 border-t border-gray-100 flex items-center justify-between">
                                {{-- Yıldızlar --}}
                                <div class="flex items-center gap-1">
                                    <div class="flex text-yellow-400 text-sm">★★★★★</div>
                                    <span class="text-xs text-gray-400 ml-1">({{ $ilan->reviews_count ?? 0 }})</span>
                                </div>
                                <a href="{{ route('listing.show', $ilan->slug) }}" class="text-sm font-bold text-white bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 px-5 py-2 rounded-xl transition-all duration-300 shadow-md hover:shadow-lg transform hover:scale-105">
                                    İncele →
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-gray-50 rounded-xl border border-gray-200 p-12 text-center">
                <p class="text-gray-500 font-medium">Şu an vitrinde ilan bulunmuyor.</p>
            </div>
        @endif
    </div>
</div>

@endsection