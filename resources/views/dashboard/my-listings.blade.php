<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İlanlarım - Mağaza Paneli</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-50 font-sans">

    <div class="flex h-screen overflow-hidden">

        <div class="hidden md:flex w-64 flex-col bg-gray-900 text-white flex-shrink-0">
            <div class="h-20 flex items-center justify-center border-b border-gray-800">
                <span class="text-xl font-black tracking-tight">ilanaverelim<span class="text-red-600">.com</span></span>
            </div>
            <nav class="flex-1 px-4 py-6 space-y-2">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 text-gray-400 hover:bg-gray-800 hover:text-white rounded-xl transition font-medium">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    Panel Özeti
                </a>
                <a href="{{ route('dashboard.listings') }}" class="flex items-center gap-3 px-4 py-3 bg-red-600 text-white rounded-xl transition shadow-lg shadow-red-900/20 font-medium">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    İlanlarım
                </a>
                <a href="{{ route('dashboard.create') }}" class="flex items-center gap-3 px-4 py-3 text-gray-400 hover:bg-gray-800 hover:text-white rounded-xl transition font-medium">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    Yeni İlan Ver
                </a>
                <a href="{{ route('dashboard.favorites') }}" class="flex items-center gap-3 px-4 py-3 text-gray-400 hover:bg-gray-800 hover:text-white rounded-xl transition font-medium">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                    Favorilerim
                </a>
                 <a href="/" class="flex items-center gap-3 px-4 py-3 text-gray-400 hover:bg-gray-800 hover:text-white rounded-xl transition font-medium">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Siteye Dön
                </a>
            </nav>
        </div>

        <div class="flex-1 flex flex-col overflow-y-auto bg-gray-50">
            <div class="p-8 max-w-6xl mx-auto w-full">
                
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-bold text-gray-900">İlanlarım</h1>
                    <a href="{{ route('dashboard.create') }}" class="bg-gray-900 text-white px-4 py-2 rounded-lg font-bold text-sm hover:bg-red-600 transition">
                        + Yeni İlan Ekle
                    </a>
                </div>

                @if(session('success'))
                    <div class="bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        {{ session('success') }}
                    </div>
                @endif

                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">İlan Başlığı</th>
                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Kategori</th>
                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Durum</th>
                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Tarih</th>
                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase text-right">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($listings as $ilan)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        @if($ilan->logo)
                                            <img src="{{ asset('storage/'.$ilan->logo) }}" class="w-10 h-10 rounded-lg object-cover bg-gray-100">
                                        @else
                                            <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400">📷</div>
                                        @endif
                                        <span class="font-bold text-gray-900">{{ $ilan->title }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $ilan->category->name ?? '-' }}</td>
                                <td class="px-6 py-4">
                                    @if($ilan->status)
                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">Yayında</span>
                                    @else
                                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold">Onay Bekliyor</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $ilan->created_at->format('d.m.Y') }}</td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('dashboard.edit', $ilan->id) }}" class="text-blue-600 hover:text-blue-800 font-bold text-sm">Düzenle</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                    Henüz hiç ilan eklemediniz. Hemen bir tane ekleyin! 🚀
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $listings->links() }}
                </div>

            </div>
        </div>

    </div>

</body>
</html>