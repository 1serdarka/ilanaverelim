@extends('layouts.main')

@section('title', 'Blog & Rehber - ' . config('app.name', 'ilanaverelim.com'))
@section('description', 'Firmalar, hizmetler ve sektör rehberleri hakkında güncel blog yazıları ve rehber içerikleri.')
@section('keywords', 'blog, rehber, firma, hizmet, sektör')

@section('content')

<div class="bg-gray-900 text-white py-10">
    <div class="container mx-auto px-4">
        <nav class="text-xs text-gray-400 mb-4" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-2">
                <li><a href="{{ route('home') }}" class="hover:text-white transition">Ana Sayfa</a></li>
                <li><span>/</span></li>
                <li><span class="text-white font-semibold">Blog & Rehber</span></li>
            </ol>
        </nav>
        <h1 class="text-3xl font-black mb-2">Blog & Rehber</h1>
        <p class="text-gray-400 text-sm">
            Sektör rehberleri, ipuçları ve güncel içerikler
        </p>
    </div>
</div>

<div class="container mx-auto px-4 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        
        {{-- SİDEBAR (Kategoriler & Arama) --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sticky top-24">
                <h3 class="font-bold text-lg mb-4">Kategoriler</h3>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('blog.index') }}" class="text-sm text-gray-700 hover:text-blue-600 font-bold transition">
                            Tümü
                        </a>
                    </li>
                    @foreach($categories as $category)
                        <li>
                            <a href="{{ route('blog.index', ['category_id' => $category->id]) }}" 
                               class="text-sm text-gray-700 hover:text-blue-600 font-bold transition {{ request('category_id') == $category->id ? 'text-blue-600' : '' }}">
                                {{ $category->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
                
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <h3 class="font-bold text-lg mb-4">Ara</h3>
                    <form action="{{ route('blog.index') }}" method="GET">
                        <input type="text" name="search" value="{{ request('search') }}" 
                               placeholder="Yazı ara..." 
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        @if(request('category_id'))
                            <input type="hidden" name="category_id" value="{{ request('category_id') }}">
                        @endif
                        <button type="submit" class="mt-2 w-full bg-blue-600 text-white font-bold py-2 rounded-lg hover:bg-blue-700 transition text-sm">
                            Ara
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- BLOG LİSTESİ --}}
        <div class="lg:col-span-3">
            @if($posts->count())
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($posts as $post)
                        <article class="bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-xl transition duration-300 flex flex-col group">
                            {{-- Görsel --}}
                            @if($post->featured_image)
                                <a href="{{ route('blog.show', $post->slug) }}" class="block h-48 bg-gray-100 overflow-hidden">
                                    <img src="{{ asset('storage/' . $post->featured_image) }}" 
                                         alt="{{ $post->title }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                </a>
                            @else
                                <a href="{{ route('blog.show', $post->slug) }}" class="block h-48 bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center">
                                    <svg class="w-16 h-16 text-white opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                                    </svg>
                                </a>
                            @endif

                            {{-- İçerik --}}
                            <div class="p-6 flex flex-col flex-1">
                                {{-- Kategori --}}
                                @if($post->category)
                                    <a href="{{ route('blog.index', ['category_id' => $post->category_id]) }}" 
                                       class="inline-block text-xs font-bold text-blue-600 bg-blue-50 px-3 py-1 rounded-full mb-3 w-fit">
                                        {{ $post->category->name }}
                                    </a>
                                @endif

                                {{-- Başlık --}}
                                <h2 class="text-xl font-bold text-gray-900 mb-2 line-clamp-2 group-hover:text-blue-600 transition">
                                    <a href="{{ route('blog.show', $post->slug) }}">
                                        {{ $post->title }}
                                    </a>
                                </h2>

                                {{-- Özet --}}
                                @if($post->excerpt)
                                    <p class="text-sm text-gray-600 mb-4 line-clamp-3">
                                        {{ $post->excerpt }}
                                    </p>
                                @else
                                    <p class="text-sm text-gray-600 mb-4 line-clamp-3">
                                        {{ Str::limit(strip_tags($post->content), 120) }}
                                    </p>
                                @endif

                                {{-- Meta Bilgiler --}}
                                <div class="mt-auto flex items-center justify-between text-xs text-gray-500 pt-4 border-t border-gray-100">
                                    <div class="flex items-center gap-3">
                                        @if($post->user)
                                            <span>{{ $post->user->name }}</span>
                                        @endif
                                        <span>•</span>
                                        <time datetime="{{ $post->published_at?->format('Y-m-d') }}">
                                            {{ $post->published_at?->format('d.m.Y') }}
                                        </time>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                        <span>{{ $post->view_count ?? 0 }}</span>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-8">{{ $posts->links() }}</div>
            @else
                <div class="bg-white rounded-xl border border-gray-200 p-12 text-center">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                    </svg>
                    <h3 class="text-xl font-bold text-gray-700 mb-2">Henüz blog yazısı yok</h3>
                    <p class="text-gray-500">Yakında burada güncel içerikler yayınlanacak.</p>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection
