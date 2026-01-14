<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetim Merkezi - ilanaverelim.com</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js" defer></script>
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-[#F3F4F6] font-sans">

    <div class="flex h-screen overflow-hidden">
        
        <div class="hidden md:flex w-72 flex-col bg-white border-r border-gray-200">
            <div class="h-20 flex items-center px-8 border-b border-gray-100">
                <a href="/" class="text-xl font-black tracking-tight text-gray-900">
                    ilanaverelim<span class="text-red-600">.com</span>
                </a>
            </div>
            
            <nav class="flex-1 px-4 py-6 space-y-2">
                <p class="px-4 text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Menü</p>
                
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 bg-red-50 text-red-700 rounded-xl font-bold transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    Özet Rapor
                </a>

                <a href="{{ route('dashboard.listings') }}" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-xl font-medium transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    İlanlarım
                </a>

                <a href="{{ route('dashboard.create') }}" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-xl font-medium transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    Yeni İlan Ekle
                </a>
            </nav>

            <div class="p-4 border-t border-gray-100">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="flex items-center gap-2 text-gray-500 hover:text-red-600 transition text-sm font-bold w-full px-4 py-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Güvenli Çıkış
                    </button>
                </form>
            </div>
        </div>

        <div class="flex-1 flex flex-col overflow-y-auto">
            
            <header class="bg-white h-20 border-b border-gray-200 flex items-center justify-between px-8">
                <h1 class="text-xl font-bold text-gray-800">Hoş Geldin, {{ Auth::user()->name }} 👋</h1>
                <div class="flex items-center gap-4">
                    <a href="/" class="text-sm font-medium text-gray-500 hover:text-gray-900">Siteye Git</a>
                    <a href="{{ route('dashboard.create') }}" class="bg-gray-900 text-white px-5 py-2.5 rounded-lg text-sm font-bold hover:bg-black transition shadow-lg shadow-gray-300">
                        + Hızlı İlan Ver
                    </a>
                </div>
            </header>

            <div class="p-8 max-w-7xl mx-auto w-full">

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                    
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-gray-500 text-sm font-medium">Yayındaki İlanlar</span>
                            <span class="bg-green-100 text-green-700 text-xs font-bold px-2 py-1 rounded">Aktif</span>
                        </div>
                        <div class="flex items-end gap-2">
                            <span class="text-4xl font-black text-gray-900">{{ $activeListings }}</span>
                            <span class="text-gray-400 mb-1 font-medium">Adet</span>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-gray-500 text-sm font-medium">Onay Bekleyenler</span>
                            <span class="bg-yellow-100 text-yellow-700 text-xs font-bold px-2 py-1 rounded">İnceleniyor</span>
                        </div>
                        <div class="flex items-end gap-2">
                            <span class="text-4xl font-black text-gray-900">{{ $pendingListings }}</span>
                            <span class="text-gray-400 mb-1 font-medium">Adet</span>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-gray-500 text-sm font-medium">Toplam Görüntülenme</span>
                            <span class="bg-blue-100 text-blue-700 text-xs font-bold px-2 py-1 rounded">Hit</span>
                        </div>
                        <div class="flex items-end gap-2">
                            <span class="text-4xl font-black text-gray-900">{{ number_format($totalViews) }}</span>
                            <span class="text-gray-400 mb-1 font-medium">Kez</span>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-gray-500 text-sm font-medium">Favorilerim</span>
                            <span class="bg-red-100 text-red-700 text-xs font-bold px-2 py-1 rounded">Kayıtlı</span>
                        </div>
                        <div class="flex items-end gap-2">
                            <span class="text-4xl font-black text-gray-900">{{ $favoritesCount }}</span>
                            <span class="text-gray-400 mb-1 font-medium">Adet</span>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-gray-500 text-sm font-medium">Onaylı Yorumlar</span>
                            <span class="bg-purple-100 text-purple-700 text-xs font-bold px-2 py-1 rounded">Yayında</span>
                        </div>
                        <div class="flex items-end gap-2">
                            <span class="text-4xl font-black text-gray-900">{{ $reviewsCount }}</span>
                            <span class="text-gray-400 mb-1 font-medium">Adet</span>
                        </div>
                    </div>

                </div>

                <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl p-8 text-white shadow-xl shadow-blue-200">
                    <div class="flex items-start gap-6">
                        <div class="hidden md:flex bg-white/20 p-4 rounded-xl backdrop-blur-sm">
                            <span class="text-4xl">🚀</span>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold mb-2">Mağazanı Büyütmek İster misin?</h3>
                            <p class="text-blue-100 mb-6 max-w-2xl">
                                İlanlarını vitrine taşıyarak 10 kat daha fazla müşteriye ulaşabilirsin. 
                                Kurumsal üyelik avantajlarını şimdi incele.
                            </p>
                            <a href="{{ route('pricing') }}" class="bg-white text-blue-700 px-6 py-3 rounded-xl font-bold hover:bg-blue-50 transition">
                                Paketleri İncele
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>