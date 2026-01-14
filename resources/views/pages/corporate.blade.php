@extends('layouts.main')

@section('title', 'Hakkımızda - ' . config('app.name', 'ilanaverelim.com'))
@section('description', 'Türkiye\'nin en kapsamlı firma rehberi. İşletmeleri ve müşterileri güvenilir şekilde buluşturuyoruz.')

@section('content')
<div class="bg-gray-50 min-h-screen py-16">
    <div class="container mx-auto px-4">
        
        {{-- Hero Section --}}
        <div class="text-center mb-16 max-w-3xl mx-auto">
            <div class="inline-block bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-6 mb-6 shadow-lg">
                <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
            </div>
            <h1 class="text-5xl font-black text-gray-900 mb-4">Hakkımızda</h1>
            <p class="text-xl text-gray-600">Türkiye'nin en kapsamlı firma rehberi platformu</p>
        </div>

        <div class="max-w-4xl mx-auto space-y-12">
            
            {{-- Misyon --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8 md:p-12">
                <div class="flex items-start gap-6">
                    <div class="flex-shrink-0 bg-blue-100 rounded-xl p-4">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">Misyonumuz</h2>
                        <p class="text-gray-700 leading-relaxed mb-4">
                            Yerel işletmelerin dijital dünyada var olmalarını sağlamak ve potansiyel müşterilere en hızlı yoldan ulaşmalarına aracılık etmektir. Türkiye'nin her köşesindeki işletmeleri tek bir platformda buluşturarak, iş dünyasını daha erişilebilir hale getiriyoruz.
                        </p>
                        <p class="text-gray-700 leading-relaxed">
                            Müşterilerin ihtiyaç duydukları hizmet ve ürünlere kolayca ulaşmasını sağlayarak, hem işletmeler hem de tüketiciler için değer yaratıyoruz.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Vizyon --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8 md:p-12">
                <div class="flex items-start gap-6">
                    <div class="flex-shrink-0 bg-purple-100 rounded-xl p-4">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">Vizyonumuz</h2>
                        <p class="text-gray-700 leading-relaxed mb-4">
                            Türkiye'nin en güvenilir ve kapsamlı dijital işletme rehberi olmak. Her işletmenin dijital dönüşümüne katkı sağlayarak, ülke ekonomisine değer katan bir platform olmayı hedefliyoruz.
                        </p>
                        <p class="text-gray-700 leading-relaxed">
                            Teknolojinin gücüyle, geleneksel işletme kültürünü modern dijital çağa taşıyarak, sürdürülebilir bir ekosistem oluşturuyoruz.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Değerlerimiz --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8 md:p-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-8 text-center">Değerlerimiz</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="text-center">
                        <div class="bg-green-100 rounded-full p-4 w-16 h-16 mx-auto mb-4 flex items-center justify-center">
                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                        </div>
                        <h3 class="font-bold text-lg text-gray-900 mb-2">Güvenilirlik</h3>
                        <p class="text-gray-600 text-sm">Doğru ve güncel bilgiler sunarak güven kazanıyoruz</p>
                    </div>
                    <div class="text-center">
                        <div class="bg-blue-100 rounded-full p-4 w-16 h-16 mx-auto mb-4 flex items-center justify-center">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <h3 class="font-bold text-lg text-gray-900 mb-2">Hız</h3>
                        <p class="text-gray-600 text-sm">Hızlı ve kolay erişim ile zamandan tasarruf sağlıyoruz</p>
                    </div>
                    <div class="text-center">
                        <div class="bg-purple-100 rounded-full p-4 w-16 h-16 mx-auto mb-4 flex items-center justify-center">
                            <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                        <h3 class="font-bold text-lg text-gray-900 mb-2">Kapsayıcılık</h3>
                        <p class="text-gray-600 text-sm">Tüm işletmelere eşit fırsat sunuyoruz</p>
                    </div>
                </div>
            </div>

            {{-- İstatistikler --}}
            <div class="bg-gradient-to-br from-blue-600 to-blue-700 rounded-2xl shadow-xl p-8 md:p-12 text-white">
                <h2 class="text-2xl font-bold mb-8 text-center">Rakamlarla Biz</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                    <div>
                        <div class="text-4xl font-black mb-2">10K+</div>
                        <div class="text-blue-100 text-sm">Kayıtlı Firma</div>
                    </div>
                    <div>
                        <div class="text-4xl font-black mb-2">50+</div>
                        <div class="text-blue-100 text-sm">Kategori</div>
                    </div>
                    <div>
                        <div class="text-4xl font-black mb-2">81</div>
                        <div class="text-blue-100 text-sm">İl Kapsamı</div>
                    </div>
                    <div>
                        <div class="text-4xl font-black mb-2">100K+</div>
                        <div class="text-blue-100 text-sm">Aylık Ziyaretçi</div>
                    </div>
                </div>
            </div>

            {{-- CTA --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8 text-center">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Bizimle İletişime Geçin</h2>
                <p class="text-gray-600 mb-6">Sorularınız, önerileriniz veya iş birliği teklifleriniz için bizimle iletişime geçebilirsiniz.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('contact') }}" class="inline-block bg-blue-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-blue-700 transition">
                        İletişime Geç
                    </a>
                    <a href="{{ route('dashboard.create') }}" class="inline-block bg-gray-100 text-gray-700 px-8 py-3 rounded-xl font-bold hover:bg-gray-200 transition">
                        İlan Ver
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
