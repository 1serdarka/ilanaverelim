@extends('layouts.main')

@section('content')

<div class="bg-gray-900 text-white py-10">
    <div class="container mx-auto px-4">
        <nav class="text-xs text-gray-400 mb-4" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-2">
                <li><a href="{{ route('home') }}" class="hover:text-white transition">Ana Sayfa</a></li>
                <li><span>/</span></li>
                <li><a href="{{ route('dashboard.listings') }}" class="hover:text-white transition">Panel</a></li>
                <li><span>/</span></li>
                <li><span class="text-white font-semibold">Favorilerim</span></li>
            </ol>
        </nav>
        <h1 class="text-3xl font-black mb-2">Favorilerim</h1>
        <p class="text-gray-400 text-sm">Kaydettiğiniz ilanlar</p>
    </div>
</div>

<div class="container mx-auto px-4 py-8">
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            {{ session('success') }}
        </div>
    @endif

    @if($favorites->count())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($favorites as $favorite)
                @php $listing = $favorite->listing; @endphp
                <article class="bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-xl transition duration-300">
                    {{-- Görsel --}}
                    <a href="{{ route('listing.show', $listing->slug) }}" class="block h-48 bg-gray-100 overflow-hidden">
                        @if($listing->image)
                            <img src="{{ asset('storage/' . $listing->image) }}" 
                                 alt="{{ $listing->title }}"
                                 class="w-full h-full object-cover hover:scale-105 transition duration-500"
                                 loading="lazy">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center">
                                <svg class="w-16 h-16 text-white opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                            </div>
                        @endif
                    </a>

                    {{-- İçerik --}}
                    <div class="p-6">
                        {{-- Kategori --}}
                        @if($listing->category)
                            <a href="{{ route('listings.index', ['category_id' => $listing->category_id]) }}" 
                               class="inline-block text-xs font-bold text-blue-600 bg-blue-50 px-3 py-1 rounded-full mb-3">
                                {{ $listing->category->name }}
                            </a>
                        @endif

                        {{-- Başlık --}}
                        <h3 class="text-xl font-bold text-gray-900 mb-2 line-clamp-2 hover:text-blue-600 transition">
                            <a href="{{ route('listing.show', $listing->slug) }}">
                                {{ $listing->title }}
                            </a>
                        </h3>

                        {{-- Konum --}}
                        @if($listing->city || $listing->district)
                            <div class="flex items-center gap-2 text-sm text-gray-600 mb-3">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <span>
                                    @if($listing->district){{ $listing->district->name }}, @endif
                                    @if($listing->city){{ $listing->city->name }}@endif
                                </span>
                            </div>
                        @endif

                        {{-- Puan --}}
                        @if($listing->reviews_count > 0)
                            <div class="flex items-center gap-1 text-yellow-500 text-sm mb-3">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-4 h-4 {{ $i <= $listing->average_rating ? 'fill-current' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                                <span class="text-gray-600 text-xs ml-1">({{ $listing->reviews_count }})</span>
                            </div>
                        @endif

                        {{-- Butonlar --}}
                        <div class="flex gap-2 mt-4">
                            <a href="{{ route('listing.show', $listing->slug) }}" 
                               class="flex-1 bg-blue-600 text-white text-center font-bold py-2 px-4 rounded-lg hover:bg-blue-700 transition">
                                Detayları Gör
                            </a>
                            <button onclick="removeFavorite({{ $listing->id }}, {{ $favorite->id }})" 
                                    class="px-4 py-2 bg-red-50 text-red-600 border border-red-300 rounded-lg hover:bg-red-100 transition">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-8">{{ $favorites->links() }}</div>
    @else
        <div class="bg-white rounded-xl border border-gray-200 p-12 text-center">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="currentColor" viewBox="0 0 20 20">
                <path d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"/>
            </svg>
            <h3 class="text-xl font-bold text-gray-700 mb-2">Henüz favori ilanınız yok</h3>
            <p class="text-gray-500 mb-4">Beğendiğiniz ilanları favorilerinize ekleyebilirsiniz.</p>
            <a href="{{ route('listings.index') }}" class="inline-block bg-blue-600 text-white font-bold px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                İlanlara Göz At
            </a>
        </div>
    @endif
</div>

<script>
function removeFavorite(listingId, favoriteId) {
    if (!confirm('Bu ilanı favorilerinizden çıkarmak istediğinize emin misiniz?')) {
        return;
    }

    fetch(`/ilan/${listingId}/favori`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Bir hata oluştu: ' + (data.message || 'Bilinmeyen hata'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Bir hata oluştu. Lütfen tekrar deneyin.');
    });
}
</script>

@endsection
