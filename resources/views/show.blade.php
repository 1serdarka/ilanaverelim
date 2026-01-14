@extends('layouts.main')

@section('content')

{{-- ================= SEO & OPEN GRAPH ================= --}}
@push('head')
<title>{{ $listing->seo_title ?? $listing->title }} | {{ config('app.name', 'ilanaverelim.com') }}</title>
<meta name="description" content="{{ $listing->seo_description ?? Str::limit(strip_tags($listing->description ?? ''), 160) }}">
@if($listing->seo_keywords)
<meta name="keywords" content="{{ $listing->seo_keywords }}">
@endif
<meta property="og:title" content="{{ $listing->seo_title ?? $listing->title }}">
<meta property="og:description" content="{{ $listing->seo_description ?? Str::limit(strip_tags($listing->description ?? ''), 160) }}">
<meta property="og:type" content="business.business">
<meta property="og:url" content="{{ url()->current() }}">
@if($listing->image)
<meta property="og:image" content="{{ asset('storage/' . $listing->image) }}">
@endif
@endpush


{{-- ================= BREADCRUMB ================= --}}
<div class="bg-gray-50 border-b py-6">
    <div class="container mx-auto px-4">
        <nav class="text-xs text-gray-500 mb-2" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-2">
                <li><a href="{{ route('home') }}" class="hover:text-blue-600 transition">Ana Sayfa</a></li>
                <li><span>/</span></li>
                @if($listing->category)
                <li>
                    <a href="{{ route('listings.index', ['category_id' => $listing->category_id]) }}" class="hover:text-blue-600 transition">
                        {{ $listing->category->name }}
                    </a>
                </li>
                <li><span>/</span></li>
                @endif
                @if($listing->city)
                <li>
                    <a href="{{ route('listings.index', ['city_id' => $listing->city_id]) }}" class="hover:text-blue-600 transition">
                        {{ $listing->city->name }}
                    </a>
                </li>
                <li><span>/</span></li>
                @endif
                <li><span class="font-semibold text-gray-700">{{ $listing->title }}</span></li>
            </ol>
        </nav>

        <h1 class="text-3xl font-black text-slate-800">{{ $listing->title }}</h1>

        <p class="text-sm text-gray-500 mt-1 flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-width="2" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
            </svg>
            {{ $listing->full_address }}
        </p>
    </div>
</div>

{{-- ================= CONTENT ================= --}}
<div class="bg-white py-10">
    <div class="container mx-auto px-4 grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- ========== LEFT COLUMN ========== --}}
        <div class="lg:col-span-2 space-y-8">

            {{-- ===== GALERİ ===== --}}
            <div class="border rounded-2xl overflow-hidden shadow-sm">
                <div class="h-[420px] bg-gray-100 relative">
                    @if($listing->image)
                        <img id="mainImage"
                             src="{{ asset('storage/' . $listing->image) }}"
                             loading="lazy"
                             alt="{{ $listing->title }}"
                             class="w-full h-full object-cover transition">
                    @else
                        <div class="flex h-full items-center justify-center text-gray-300 font-bold">
                            Görsel Yok
                        </div>
                    @endif

                    @if($listing->category)
                    <span class="absolute top-4 left-4 bg-blue-600 text-white text-xs font-bold px-3 py-1 rounded">
                        {{ $listing->category->name }}
                    </span>
                    @endif
                </div>

                {{-- Thumbnails --}}
                @if($listing->gallery && is_array($listing->gallery) && count($listing->gallery))
                <div class="flex gap-2 p-3 overflow-x-auto bg-white">
                    @if($listing->image)
                        <img onclick="changeImage('{{ asset('storage/' . $listing->image) }}')"
                             src="{{ asset('storage/' . $listing->image) }}"
                             loading="lazy"
                             alt="Kapak"
                             class="w-20 h-20 object-cover rounded cursor-pointer ring-2 ring-blue-500">
                    @endif

                    @foreach($listing->gallery as $photo)
                        <img onclick="changeImage('{{ asset('storage/' . $photo) }}')"
                             src="{{ asset('storage/' . $photo) }}"
                             alt="Galeri"
                             class="w-20 h-20 object-cover rounded cursor-pointer hover:opacity-80"
                             loading="lazy">
                    @endforeach
                </div>
                @endif
            </div>

            {{-- ===== AÇIKLAMA ===== --}}
            <div class="border rounded-2xl p-8 shadow-sm">
                <h2 class="text-xl font-bold mb-4">Hakkımızda</h2>
                <div class="prose max-w-none text-slate-600">
                    {!! $listing->description !!}
                </div>
            </div>

            {{-- ===== ÇALIŞMA SAATLERİ ===== --}}
            @if($listing->working_hours && count($listing->working_hours))
            <div class="border rounded-2xl p-8 shadow-sm">
                <h2 class="text-xl font-bold mb-4">Çalışma Saatleri</h2>
                <div class="space-y-2">
                    @foreach($listing->working_hours as $hours)
                        @if(!($hours['closed'] ?? false))
                            <div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">
                                <span class="font-medium text-gray-700">{{ $hours['day'] ?? '' }}</span>
                                <span class="text-gray-600">{{ $hours['open'] ?? '' }} - {{ $hours['close'] ?? '' }}</span>
                            </div>
                        @else
                            <div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">
                                <span class="font-medium text-gray-700">{{ $hours['day'] ?? '' }}</span>
                                <span class="text-red-500">Kapalı</span>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
            @endif

            {{-- ===== ÖDEME YÖNTEMLERİ ===== --}}
            @if(($listing->payment_cash ?? false) || ($listing->payment_credit_card ?? false))
            <div class="border rounded-2xl p-8 shadow-sm">
                <h2 class="text-xl font-bold mb-4">Ödeme Yöntemleri</h2>
                <div class="flex flex-wrap gap-3">
                    @if($listing->payment_cash ?? false)
                    <div class="flex items-center gap-2 bg-green-50 text-green-700 px-4 py-2 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <span class="font-medium">Nakit</span>
                    </div>
                    @endif
                    @if($listing->payment_credit_card ?? false)
                    <div class="flex items-center gap-2 bg-blue-50 text-blue-700 px-4 py-2 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                        </svg>
                        <span class="font-medium">Kredi Kartı</span>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            {{-- ===== HİZMETLER ===== --}}
            @if($listing->services && count($listing->services))
            <div class="border rounded-2xl p-8 shadow-sm">
                <h2 class="text-xl font-bold mb-4">Hizmetler</h2>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach($listing->services as $service)
                        <div class="flex items-center gap-2 text-sm">
                            <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            {{ $service }}
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- ===== HARİTA ===== --}}
            @if($listing->map_code)
            <div class="border rounded-2xl p-8 shadow-sm">
                <h2 class="text-xl font-bold mb-4">Konum</h2>
                <div class="aspect-video overflow-hidden rounded">
                    {!! $listing->map_code !!}
                </div>
            </div>
            @endif

            {{-- ===== YORUMLAR VE PUANLAMA ===== --}}
            <div class="border rounded-2xl p-8 shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-xl font-bold mb-2">Müşteri Yorumları</h2>
                        <div class="flex items-center gap-2">
                            @php
                                $averageRating = $listing->average_rating ?? 0;
                                $reviewsCount = $listing->reviews_count ?? 0;
                            @endphp
                            <div class="flex items-center gap-1">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-5 h-5 {{ $i <= $averageRating ? 'text-yellow-400 fill-current' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>
                            <span class="text-sm font-bold text-gray-700">{{ number_format($averageRating, 1) }}</span>
                            <span class="text-sm text-gray-500">({{ $reviewsCount }} yorum)</span>
                        </div>
                    </div>
                </div>

                {{-- Yorum Formu --}}
                <div class="bg-gray-50 rounded-xl p-6 mb-8">
                    <h3 class="text-lg font-bold mb-4">Yorum Yap</h3>
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif
                    <form action="{{ route('review.store', $listing->slug) }}" method="POST">
                        @csrf
                        <div class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">İsim *</label>
                                    <input type="text" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">E-posta</label>
                                    <input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Puan *</label>
                                <div class="flex gap-2" id="rating-input">
                                    @for($i = 5; $i >= 1; $i--)
                                        <input type="radio" name="rating" value="{{ $i }}" id="rating{{ $i }}" {{ old('rating') == $i ? 'checked' : ($i == 5 ? 'checked' : '') }} class="hidden">
                                        <label for="rating{{ $i }}" class="cursor-pointer">
                                            <svg class="w-8 h-8 text-gray-300 hover:text-yellow-400 rating-star" data-rating="{{ $i }}" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                        </label>
                                    @endfor
                                </div>
                                @error('rating') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Yorumunuz *</label>
                                <textarea name="comment" rows="4" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('comment') }}</textarea>
                                @error('comment') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <button type="submit" class="bg-blue-600 text-white font-bold px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                                Yorumu Gönder
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Yorumlar Listesi --}}
                <div class="space-y-6">
                    @forelse($listing->approvedReviews->sortByDesc('created_at') as $review)
                        <div class="border-b border-gray-200 pb-6 last:border-0 last:pb-0">
                            <div class="flex items-start justify-between mb-2">
                                <div>
                                    <h4 class="font-bold text-gray-900">{{ $review->name }}</h4>
                                    <p class="text-xs text-gray-500">{{ $review->created_at->format('d.m.Y') }}</p>
                                </div>
                                <div class="flex gap-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-yellow-400 fill-current' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    @endfor
                                </div>
                            </div>
                            <p class="text-gray-700">{{ $review->comment }}</p>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-8">Henüz yorum yapılmamış. İlk yorumu siz yapın!</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- ========== RIGHT COLUMN ========== --}}
        <div class="lg:col-span-1">
            <div class="sticky top-24 space-y-6">

                {{-- ===== PROFİL ===== --}}
                <div class="border rounded-2xl p-6 shadow text-center">
                    <div class="w-24 h-24 mx-auto mb-4 flex items-center justify-center border rounded-xl bg-white">
                        @if($listing->logo)
                            <img src="{{ asset('storage/' . $listing->logo) }}" alt="{{ $listing->title }}" class="w-full h-full object-contain p-2" loading="lazy">
                        @else
                            <span class="text-xs text-gray-400 font-bold">LOGO</span>
                        @endif
                    </div>

                    <h3 class="font-bold text-lg">{{ $listing->title }}</h3>
                    <p class="text-xs text-gray-400 mt-1">Üyelik: {{ $listing->created_at->format('Y') }}</p>

                    {{-- Telefon --}}
                    @if($listing->phone)
                    <a href="tel:{{ $listing->phone }}"
                       class="mt-5 block bg-blue-600 text-white font-bold py-3 rounded-xl">
                        {{ $listing->phone }}
                    </a>
                    @endif

                    {{-- WhatsApp --}}
                    @if($listing->whatsapp)
                        @php
                        $phone = preg_replace('/\D/','',$listing->whatsapp);
                        $phone = preg_replace('/^90/','',$phone);
                        $phone = ltrim($phone,'0');
                        @endphp
                        <a href="https://wa.me/90{{ $phone }}"
                           target="_blank"
                           class="mt-3 block bg-green-500 text-white font-bold py-3 rounded-xl hover:bg-green-600 transition">
                            WhatsApp
                        </a>
                    @endif

                    {{-- Favori Butonu --}}
                    @auth
                    <button onclick="toggleFavorite({{ $listing->id }})" 
                            id="favorite-btn-{{ $listing->id }}"
                            class="mt-3 w-full flex items-center justify-center gap-2 {{ $isFavorite ?? false ? 'bg-red-500 hover:bg-red-600' : 'bg-gray-200 hover:bg-gray-300 text-gray-700' }} text-white font-bold py-3 rounded-xl transition">
                        <svg class="w-5 h-5 {{ $isFavorite ?? false ? 'fill-current' : '' }}" fill="{{ $isFavorite ?? false ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/>
                        </svg>
                        <span>{{ $isFavorite ?? false ? 'Favorilerden Çıkar' : 'Favorilere Ekle' }}</span>
                    </button>
                    @else
                    <a href="{{ route('login') }}" 
                       class="mt-3 block bg-gray-200 text-gray-700 font-bold py-3 rounded-xl hover:bg-gray-300 transition text-center">
                        Favorilere Ekle
                    </a>
                    @endauth

                    {{-- Sosyal Medya --}}
                    @if($listing->instagram || $listing->facebook || $listing->twitter || $listing->linkedin || $listing->youtube)
                    <div class="mt-4 pt-4 border-t border-gray-200">
                        <p class="text-xs text-gray-500 mb-3 font-bold uppercase">Bizi Takip Edin</p>
                        <div class="flex justify-center gap-2">
                            @if($listing->instagram)
                            <a href="{{ $listing->instagram }}" target="_blank" class="w-9 h-9 bg-gradient-to-r from-purple-600 to-pink-600 rounded-full flex items-center justify-center hover:scale-110 transition" title="Instagram">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            </a>
                            @endif
                            @if($listing->facebook)
                            <a href="{{ $listing->facebook }}" target="_blank" class="w-9 h-9 bg-blue-600 rounded-full flex items-center justify-center hover:bg-blue-700 hover:scale-110 transition" title="Facebook">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            </a>
                            @endif
                            @if($listing->twitter)
                            <a href="{{ $listing->twitter }}" target="_blank" class="w-9 h-9 bg-blue-400 rounded-full flex items-center justify-center hover:bg-blue-500 hover:scale-110 transition" title="Twitter">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                            </a>
                            @endif
                            @if($listing->linkedin)
                            <a href="{{ $listing->linkedin }}" target="_blank" class="w-9 h-9 bg-blue-700 rounded-full flex items-center justify-center hover:bg-blue-800 hover:scale-110 transition" title="LinkedIn">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                            </a>
                            @endif
                            @if($listing->youtube)
                            <a href="{{ $listing->youtube }}" target="_blank" class="w-9 h-9 bg-red-600 rounded-full flex items-center justify-center hover:bg-red-700 hover:scale-110 transition" title="YouTube">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                            </a>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>

                {{-- ===== SOSYAL MEDYA PAYLAŞIM ===== --}}
                <div class="border rounded-2xl p-6 shadow-sm">
                    <h3 class="text-lg font-bold mb-4">Paylaş</h3>
                    <div class="flex flex-wrap gap-3">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" 
                           target="_blank"
                           class="flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition text-sm font-bold">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            Facebook
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($listing->title) }}" 
                           target="_blank"
                           class="flex items-center gap-2 bg-blue-400 text-white px-4 py-2 rounded-lg hover:bg-blue-500 transition text-sm font-bold">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                            Twitter
                        </a>
                        <a href="https://wa.me/?text={{ urlencode($listing->title . ' ' . url()->current()) }}" 
                           target="_blank"
                           class="flex items-center gap-2 bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition text-sm font-bold">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                            WhatsApp
                        </a>
                        <button onclick="copyToClipboard('{{ url()->current() }}')" 
                                class="flex items-center gap-2 bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition text-sm font-bold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                            Kopyala
                        </button>
                    </div>
                </div>

                {{-- ===== GÜVENLİK ===== --}}
                <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 text-xs text-blue-800">
                    Hizmet almadan önce detaylı bilgi almayı unutmayın.
                </div>

            </div>
        </div>
    </div>
</div>

{{-- ================= JS ================= --}}
<script>
function changeImage(src){
    document.getElementById('mainImage').src = src;
}

function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        alert('Link kopyalandı!');
    }, function(err) {
        // Fallback for older browsers
        const textArea = document.createElement('textarea');
        textArea.value = text;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
        alert('Link kopyalandı!');
    });
}

// Favori Toggle
async function toggleFavorite(listingId) {
    try {
        const response = await fetch(`/ilan/${listingId}/favori`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        });

        const data = await response.json();
        
        if (data.success) {
            const btn = document.getElementById(`favorite-btn-${listingId}`);
            if (btn) {
                if (data.is_favorited) {
                    btn.classList.remove('bg-gray-200', 'hover:bg-gray-300', 'text-gray-700');
                    btn.classList.add('bg-red-500', 'hover:bg-red-600', 'text-white');
                    if (btn.querySelector('span')) {
                        btn.querySelector('span').textContent = 'Favorilerden Çıkar';
                    }
                    const svg = btn.querySelector('svg');
                    if (svg) {
                        svg.classList.add('fill-current');
                        svg.setAttribute('fill', 'currentColor');
                    }
                } else {
                    btn.classList.remove('bg-red-500', 'hover:bg-red-600', 'text-white');
                    btn.classList.add('bg-gray-200', 'hover:bg-gray-300', 'text-gray-700');
                    if (btn.querySelector('span')) {
                        btn.querySelector('span').textContent = 'Favorilere Ekle';
                    }
                    const svg = btn.querySelector('svg');
                    if (svg) {
                        svg.classList.remove('fill-current');
                        svg.setAttribute('fill', 'none');
                    }
                }
            }
        } else {
            if (response.status === 401) {
                window.location.href = '{{ route('login') }}';
            } else {
                alert(data.message || 'Bir hata oluştu.');
            }
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Bir hata oluştu. Lütfen tekrar deneyin.');
    }
}

// Yıldız rating sistemi
document.addEventListener('DOMContentLoaded', function() {
    const stars = document.querySelectorAll('.rating-star');
    const inputs = document.querySelectorAll('input[name="rating"]');
    
    stars.forEach(star => {
        star.addEventListener('click', function() {
            const rating = this.dataset.rating;
            document.getElementById('rating' + rating).checked = true;
            updateStarDisplay(rating);
        });
        
        star.addEventListener('mouseenter', function() {
            const rating = this.dataset.rating;
            updateStarDisplay(rating);
        });
    });
    
    document.getElementById('rating-input').addEventListener('mouseleave', function() {
        const checked = document.querySelector('input[name="rating"]:checked');
        if(checked) {
            updateStarDisplay(checked.value);
        }
    });
    
    function updateStarDisplay(rating) {
        stars.forEach((star, index) => {
            if((5 - index) <= rating) {
                star.classList.remove('text-gray-300');
                star.classList.add('text-yellow-400', 'fill-current');
            } else {
                star.classList.remove('text-yellow-400', 'fill-current');
                star.classList.add('text-gray-300');
            }
        });
    }
    
    // İlk yüklemede varsayılan değeri göster
    const checked = document.querySelector('input[name="rating"]:checked');
    if(checked) {
        updateStarDisplay(checked.value);
    }
});
</script>

{{-- ================= SCHEMA ================= --}}
@php
$schema = [
    "@context" => "https://schema.org",
    "@type" => "LocalBusiness",
    "name" => $listing->title,
    "description" => $listing->seo_description ?? \Illuminate\Support\Str::limit(strip_tags($listing->description ?? ''), 160),
];

if($listing->phone) {
    $schema["telephone"] = $listing->phone;
}

if($listing->image) {
    $schema["image"] = asset('storage/' . $listing->image);
}

if($listing->website) {
    $schema["url"] = $listing->website;
}

// Puanlama ve Yorumlar
$avgRating = $listing->average_rating ?? 0;
$reviewCount = $listing->reviews_count ?? 0;

if($reviewCount > 0) {
    $schema["aggregateRating"] = [
        "@type" => "AggregateRating",
        "ratingValue" => number_format($avgRating, 1),
        "reviewCount" => $reviewCount,
        "bestRating" => "5",
        "worstRating" => "1"
    ];
    
    // Yorumlar
    $reviews = [];
    foreach($listing->approvedReviews->take(5) as $review) {
        $reviews[] = [
            "@type" => "Review",
            "author" => [
                "@type" => "Person",
                "name" => $review->name
            ],
            "datePublished" => $review->created_at->format('Y-m-d'),
            "reviewBody" => $review->comment,
            "reviewRating" => [
                "@type" => "Rating",
                "ratingValue" => $review->rating,
                "bestRating" => "5",
                "worstRating" => "1"
            ]
        ];
    }
    
    if(count($reviews) > 0) {
        $schema["review"] = $reviews;
    }
}

$address = ["@type" => "PostalAddress"];

if($listing->city) {
    $address["addressLocality"] = $listing->city->name;
}

if($listing->district) {
    $address["addressRegion"] = $listing->district->name;
}

if($listing->address_text) {
    $address["streetAddress"] = $listing->address_text;
}

$schema["address"] = $address;
@endphp
<script type="application/ld+json">
{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>

@endsection
