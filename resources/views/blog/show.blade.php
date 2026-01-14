@extends('layouts.main')

@push('head')
<title>{{ $post->meta_title ?? $post->title }} | {{ config('app.name', 'ilanaverelim.com') }}</title>
<meta name="description" content="{{ $post->meta_description ?? $post->excerpt ?? Str::limit(strip_tags($post->content), 160) }}">
@if($post->meta_keywords)
<meta name="keywords" content="{{ $post->meta_keywords }}">
@endif
<meta property="og:title" content="{{ $post->meta_title ?? $post->title }}">
<meta property="og:description" content="{{ $post->meta_description ?? $post->excerpt ?? Str::limit(strip_tags($post->content), 160) }}">
<meta property="og:type" content="article">
<meta property="og:url" content="{{ url()->current() }}">
@if($post->featured_image)
<meta property="og:image" content="{{ asset('storage/' . $post->featured_image) }}">
@endif
<meta property="article:published_time" content="{{ $post->published_at?->toIso8601String() }}">
<meta property="article:author" content="{{ $post->user->name ?? 'Admin' }}">
@endpush

@section('content')

<div class="bg-gray-900 text-white py-10">
    <div class="container mx-auto px-4">
        <nav class="text-xs text-gray-400 mb-4" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-2">
                <li><a href="{{ route('home') }}" class="hover:text-white transition">Ana Sayfa</a></li>
                <li><span>/</span></li>
                <li><a href="{{ route('blog.index') }}" class="hover:text-white transition">Blog</a></li>
                <li><span>/</span></li>
                <li><span class="text-white font-semibold">{{ Str::limit($post->title, 30) }}</span></li>
            </ol>
        </nav>
    </div>
</div>

<div class="container mx-auto px-4 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        
        {{-- İÇERİK --}}
        <article class="lg:col-span-3">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                
                {{-- Görsel --}}
                @if($post->featured_image)
                    <div class="h-96 bg-gray-100 overflow-hidden">
                        <img src="{{ asset('storage/' . $post->featured_image) }}" 
                             alt="{{ $post->title }}"
                             class="w-full h-full object-cover">
                    </div>
                @endif

                {{-- İçerik --}}
                <div class="p-8">
                    {{-- Kategori --}}
                    @if($post->category)
                        <a href="{{ route('blog.index', ['category_id' => $post->category_id]) }}" 
                           class="inline-block text-xs font-bold text-blue-600 bg-blue-50 px-3 py-1 rounded-full mb-4">
                            {{ $post->category->name }}
                        </a>
                    @endif

                    {{-- Başlık --}}
                    <h1 class="text-3xl font-black text-gray-900 mb-4">{{ $post->title }}</h1>

                    {{-- Meta Bilgiler --}}
                    <div class="flex items-center gap-4 text-sm text-gray-500 mb-6 pb-6 border-b border-gray-200">
                        @if($post->user)
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                <span>{{ $post->user->name }}</span>
                            </div>
                        @endif
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <time datetime="{{ $post->published_at?->format('Y-m-d') }}">
                                {{ $post->published_at?->format('d F Y') }}
                            </time>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            <span>{{ $post->view_count ?? 0 }} görüntülenme</span>
                        </div>
                    </div>

                    {{-- Özet --}}
                    @if($post->excerpt)
                        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6 rounded-r-lg">
                            <p class="text-gray-700 font-bold">{{ $post->excerpt }}</p>
                        </div>
                    @endif

                    {{-- İçerik --}}
                    <div class="text-gray-700 leading-relaxed space-y-4">
                        {!! $post->content !!}
                    </div>

                    {{-- Paylaşım Butonları --}}
                    <div class="mt-8 pt-8 border-t border-gray-200">
                        <h3 class="font-bold text-lg mb-4">Paylaş</h3>
                        <div class="flex gap-3">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" 
                               target="_blank"
                               class="flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition text-sm font-bold">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                Facebook
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($post->title) }}" 
                               target="_blank"
                               class="flex items-center gap-2 bg-blue-400 text-white px-4 py-2 rounded-lg hover:bg-blue-500 transition text-sm font-bold">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                                Twitter
                            </a>
                            <a href="https://wa.me/?text={{ urlencode($post->title . ' ' . url()->current()) }}" 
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
                </div>
            </div>

            {{-- İlgili Yazılar --}}
            @if($relatedPosts->count())
                <div class="mt-8">
                    <h2 class="text-2xl font-black text-gray-900 mb-6">İlgili Yazılar</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($relatedPosts as $relatedPost)
                            <article class="bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-lg transition">
                                @if($relatedPost->featured_image)
                                    <a href="{{ route('blog.show', $relatedPost->slug) }}" class="block h-40 bg-gray-100 overflow-hidden">
                                        <img src="{{ asset('storage/' . $relatedPost->featured_image) }}" 
                                             alt="{{ $relatedPost->title }}"
                                             class="w-full h-full object-cover">
                                    </a>
                                @endif
                                <div class="p-4">
                                    <h3 class="font-bold text-lg mb-2 line-clamp-2">
                                        <a href="{{ route('blog.show', $relatedPost->slug) }}" class="hover:text-blue-600 transition">
                                            {{ $relatedPost->title }}
                                        </a>
                                    </h3>
                                    <p class="text-xs text-gray-500">
                                        {{ $relatedPost->published_at?->format('d.m.Y') }}
                                    </p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif
        </article>

        {{-- SİDEBAR --}}
        <aside class="lg:col-span-1">
            <div class="space-y-6">
                {{-- Son Yazılar --}}
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h3 class="font-bold text-lg mb-4">Son Yazılar</h3>
                    <ul class="space-y-4">
                        @php
                            $latestPosts = \App\Models\Post::published()->latest('published_at')->take(5)->get();
                        @endphp
                        @foreach($latestPosts as $latestPost)
                            <li>
                                <a href="{{ route('blog.show', $latestPost->slug) }}" class="block group">
                                    <h4 class="text-sm font-bold text-gray-900 group-hover:text-blue-600 transition line-clamp-2">
                                        {{ $latestPost->title }}
                                    </h4>
                                    <time class="text-xs text-gray-500">{{ $latestPost->published_at?->format('d.m.Y') }}</time>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Kategoriler --}}
                @if($categories->count())
                    <div class="bg-white rounded-xl border border-gray-200 p-6">
                        <h3 class="font-bold text-lg mb-4">Kategoriler</h3>
                        <ul class="space-y-2">
                            @foreach($categories as $category)
                                <li>
                                    <a href="{{ route('blog.index', ['category_id' => $category->id]) }}" 
                                       class="text-sm text-gray-700 hover:text-blue-600 font-bold transition">
                                        <span>{{ $category->name }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </aside>
    </div>
</div>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        alert('Link kopyalandı!');
    }, function(err) {
        const textArea = document.createElement('textarea');
        textArea.value = text;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
        alert('Link kopyalandı!');
    });
}
</script>

@endsection
