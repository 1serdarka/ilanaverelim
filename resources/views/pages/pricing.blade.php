@extends('layouts.main')

@section('content')
<div class="bg-gray-50 min-h-screen py-16">
    <div class="container mx-auto px-4">
        
        {{-- Başlık --}}
        <div class="text-center mb-16">
            <h1 class="text-5xl font-black text-gray-900 mb-4">Fiyatlandırma & Paketler</h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">Firmanız için en uygun paketi seçin ve dijital dünyada öne çıkın.</p>
        </div>

        {{-- Paketler --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-7xl mx-auto mb-16">
            @foreach($packages as $index => $package)
            <div class="bg-white rounded-2xl shadow-lg border-2 {{ $package['popular'] ? 'border-blue-600 ring-4 ring-blue-100 transform scale-105' : 'border-gray-200' }} p-8 relative">
                
                {{-- Popüler Badge --}}
                @if($package['popular'])
                <div class="absolute -top-4 left-1/2 transform -translate-x-1/2">
                    <span class="bg-blue-600 text-white px-4 py-1 rounded-full text-xs font-black uppercase">En Popüler</span>
                </div>
                @endif

                {{-- Paket Başlığı --}}
                <div class="text-center mb-8">
                    <h3 class="text-2xl font-black text-gray-900 mb-2">{{ $package['name'] }}</h3>
                    <div class="flex items-baseline justify-center gap-1">
                        <span class="text-4xl font-black text-gray-900">{{ number_format($package['price'], 0) }}₺</span>
                        @if($package['price'] > 0)
                        <span class="text-gray-500 text-sm">/ {{ $package['period'] }}</span>
                        @else
                        <span class="text-gray-500 text-sm">{{ $package['period'] }}</span>
                        @endif
                    </div>
                </div>

                {{-- Özellikler Listesi --}}
                <ul class="space-y-4 mb-8">
                    @foreach($package['features'] as $feature)
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span class="text-gray-700">{{ $feature }}</span>
                    </li>
                    @endforeach
                </ul>

                {{-- Buton --}}
                <a href="{{ route('register') }}" class="block w-full text-center py-4 rounded-xl font-black text-white transition {{ $package['popular'] ? 'bg-blue-600 hover:bg-blue-700' : 'bg-gray-900 hover:bg-gray-800' }}">
                    {{ $package['price'] == 0 ? 'Hemen Başla' : 'Paketi Seç' }}
                </a>
            </div>
            @endforeach
        </div>

        {{-- Ek Bilgiler --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8 max-w-4xl mx-auto">
            <h2 class="text-2xl font-black text-gray-900 mb-6 text-center">Sıkça Sorulan Sorular</h2>
            <div class="space-y-6">
                <div>
                    <h3 class="font-bold text-gray-900 mb-2">Paketimi sonradan değiştirebilir miyim?</h3>
                    <p class="text-gray-600">Evet, istediğiniz zaman paketinizi yükseltebilir veya düşürebilirsiniz. Değişiklikler anında geçerli olur.</p>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 mb-2">Ödeme nasıl yapılır?</h3>
                    <p class="text-gray-600">Kredi kartı veya banka havalesi ile güvenli ödeme yapabilirsiniz. Tüm ödemeler SSL sertifikası ile korunmaktadır.</p>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 mb-2">İptal edebilir miyim?</h3>
                    <p class="text-gray-600">Evet, paketinizi istediğiniz zaman iptal edebilirsiniz. İptal işlemi sonrası paket süreniz dolana kadar kullanmaya devam edebilirsiniz.</p>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection