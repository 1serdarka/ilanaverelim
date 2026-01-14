@extends('layouts.main')

@section('title', 'İlanlar - ' . config('app.name', 'ilanaverelim.com'))
@section('description', 'Aradığınız kriterlere uygun firmalar ve işletmeler. Binlerce seçenek tek adreste.')
@section('keywords', 'ilan, firma, işletme, hizmet')

@section('content')

<div class="bg-gray-900 text-white py-10">
    <div class="container mx-auto px-4">
        <nav class="text-xs text-gray-400 mb-4" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-2">
                <li><a href="{{ route('home') }}" class="hover:text-white transition">Ana Sayfa</a></li>
                <li><span>/</span></li>
                <li><span class="text-white font-semibold">İlanlar</span></li>
            </ol>
        </nav>
        <h1 class="text-3xl font-black mb-2">Firmalar & Fırsatlar</h1>
        <p class="text-gray-400 text-sm">
            Aradığınız kriterlere uygun {{ $listings->total() }} sonuç listeleniyor.
        </p>
    </div>
</div>

<div class="container mx-auto px-4 py-8" x-data="{ mobileFilterOpen: false }">

    <button @click="mobileFilterOpen = !mobileFilterOpen"
        class="md:hidden w-full bg-white border border-gray-200 p-3 rounded-lg mb-4 flex justify-between items-center font-bold text-gray-700 shadow-sm">
        <span>📂 Filtrele</span>
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M19 9l-7 7-7-7"></path>
        </svg>
    </button>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">

        {{-- FİLTRE --}}
        <div class="md:col-span-1" :class="{'hidden': !mobileFilterOpen, 'block': mobileFilterOpen}" x-show="mobileFilterOpen || window.innerWidth >= 768">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sticky top-24">
                <form method="GET" action="{{ route('listings.index') }}">

                    {{-- Arama --}}
                    <div class="mb-5">
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Kelime Ara</label>
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Firma adı, hizmet..."
                               class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    {{-- Kategori --}}
                    <div class="mb-5">
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Kategori</label>
                        <select name="category_id" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Tümü</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Şehir --}}
                    <div class="mb-5">
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Şehir</label>
                        <select name="city_id" id="city-select" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Tümü</option>
                            @foreach($cities as $city)
                                <option value="{{ $city->id }}" @selected(request('city_id') == $city->id)>
                                    {{ $city->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- İlçe (SADECE şehir seçilince) --}}
                    @if(!empty($districts) || request('city_id'))
                        <div class="mb-5">
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">İlçe</label>
                            <select name="district_id" id="district-select" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Tümü</option>
                                @if(!empty($districts))
                                    @foreach($districts as $district)
                                        <option value="{{ $district->id }}" @selected(request('district_id') == $district->id)>
                                            {{ $district->name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    @endif

                    <button type="submit"
                        class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-lg text-sm transition shadow-sm">
                        Filtrele
                    </button>

                    @if(request()->anyFilled(['search','category_id','city_id','district_id']))
                        <a href="{{ route('listings.index') }}"
                           class="block text-center mt-3 text-xs text-gray-500 underline hover:text-gray-700">
                            Filtreleri Temizle
                        </a>
                    @endif

                </form>
            </div>
        </div>

        {{-- LİSTE --}}
        <div class="md:col-span-3">
            {{-- Sıralama Seçeneği --}}
            <div class="mb-6 flex items-center justify-between flex-wrap gap-4">
                <div class="text-sm text-gray-600">
                    <span class="font-bold">{{ $listings->total() }}</span> firma bulundu
                </div>
                <div class="flex items-center gap-3">
                    <label class="text-sm font-bold text-gray-700">Sırala:</label>
                    <select id="sort-select" onchange="window.location.href=this.value" class="border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="{{ route('listings.index', array_merge(request()->all(), ['sort' => 'latest'])) }}" {{ request('sort', 'latest') == 'latest' ? 'selected' : '' }}>En Yeni</option>
                        <option value="{{ route('listings.index', array_merge(request()->all(), ['sort' => 'rating'])) }}" {{ request('sort') == 'rating' ? 'selected' : '' }}>En Yüksek Puan</option>
                        <option value="{{ route('listings.index', array_merge(request()->all(), ['sort' => 'views'])) }}" {{ request('sort') == 'views' ? 'selected' : '' }}>En Çok Görüntülenen</option>
                        <option value="{{ route('listings.index', array_merge(request()->all(), ['sort' => 'name'])) }}" {{ request('sort') == 'name' ? 'selected' : '' }}>İsme Göre (A-Z)</option>
                        <option value="{{ route('listings.index', array_merge(request()->all(), ['sort' => 'featured'])) }}" {{ request('sort') == 'featured' ? 'selected' : '' }}>Öne Çıkanlar</option>
                    </select>
                </div>
            </div>

            @if($listings->count())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($listings as $ilan)
                        <a href="{{ route('listing.show', $ilan->slug) }}"
                           class="bg-white rounded-xl border border-gray-200 hover:shadow-xl hover:-translate-y-1 transition duration-300 flex flex-col overflow-hidden group">
                            
                            {{-- Resim --}}
                            <div class="relative h-48 bg-gray-100 overflow-hidden">
                                @if($ilan->image)
                                    <img src="{{ asset('storage/' . $ilan->image) }}" 
                                         alt="{{ $ilan->title }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                         loading="lazy">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-300">
                                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                @endif
                                @if($ilan->category)
                                <span class="absolute top-3 left-3 bg-white/95 backdrop-blur text-slate-800 text-[10px] font-bold px-2 py-1 rounded shadow-sm">
                                    {{ $ilan->category->name }}
                                </span>
                                @endif
                            </div>

                            {{-- İçerik --}}
                            <div class="p-4 flex flex-col flex-1">
                                <div class="flex items-start gap-3 mb-2">
                                    <div class="flex-1">
                                        <h3 class="font-bold text-slate-800 text-lg leading-snug mb-1 line-clamp-2">
                                            {{ $ilan->title }}
                                        </h3>
                                        <p class="text-xs text-slate-500 flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                            </svg>
                                            @if($ilan->district){{ $ilan->district->name }}, @endif{{ $ilan->city->name ?? '' }}
                                        </p>
                                    </div>
                                    @if($ilan->logo)
                                    <div class="w-12 h-12 flex-shrink-0 bg-white border border-gray-100 rounded-lg p-1 flex items-center justify-center">
                                        <img src="{{ asset('storage/' . $ilan->logo) }}" alt="Logo" class="w-full h-full object-contain" loading="lazy">
                                    </div>
                                    @endif
                                </div>
                                
                                @if($ilan->description)
                                <p class="text-xs text-gray-600 line-clamp-2 mt-2">
                                    {{ Str::limit(strip_tags($ilan->description), 80) }}
                                </p>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>

                <div class="mt-10">{{ $listings->links() }}</div>
            @else
                <div class="bg-white p-12 rounded-xl text-center border border-gray-200">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <h3 class="font-bold text-xl text-gray-700 mb-2">Sonuç bulunamadı</h3>
                    <p class="text-gray-500 text-sm mb-4">Farklı filtreler deneyerek arama yapabilirsiniz.</p>
                    <a href="{{ route('listings.index') }}" class="inline-block bg-blue-600 text-white px-6 py-2 rounded-lg text-sm font-bold hover:bg-blue-700 transition">
                        Filtreleri Temizle
                    </a>
                </div>
            @endif
        </div>

    </div>
</div>

{{-- AJAX ile dinamik ilçe yükleme --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const citySelect = document.getElementById('city-select');
    const districtSelect = document.getElementById('district-select');
    
    if (citySelect && districtSelect) {
        citySelect.addEventListener('change', function() {
            const cityId = this.value;
            if (cityId) {
                fetch(`/get-districts/${cityId}`)
                    .then(response => response.json())
                    .then(data => {
                        districtSelect.innerHTML = '<option value="">Tümü</option>';
                        data.forEach(district => {
                            districtSelect.innerHTML += `<option value="${district.id}">${district.name}</option>`;
                        });
                    })
                    .catch(err => console.error('İlçeler yüklenemedi', err));
            } else {
                districtSelect.innerHTML = '<option value="">Tümü</option>';
            }
        });
    }
});
</script>

@endsection
