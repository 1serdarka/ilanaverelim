<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap - ilanaverelim.com</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="h-screen bg-white overflow-hidden flex">

    <div class="hidden lg:flex w-1/2 bg-gray-900 relative items-center justify-center overflow-hidden">
        <div class="absolute inset-0 opacity-40 bg-[url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=2070&auto=format&fit=crop')] bg-cover bg-center"></div>
        <div class="absolute inset-0 bg-gradient-to-tr from-red-900/80 to-gray-900/80"></div>
        
        <div class="relative z-10 text-center px-10">
            <h2 class="text-4xl font-black text-white mb-4">İşinizi Büyütün.</h2>
            <p class="text-gray-300 text-lg">Türkiye'nin en büyük ticaret ağına katılın,<br> binlerce müşteriye ulaşın.</p>
        </div>
        
        <div class="absolute bottom-10 text-white/20 font-bold text-6xl select-none">
            MERKEZ360
        </div>
    </div>

    <div class="w-full lg:w-1/2 flex flex-col justify-center items-center p-8 relative overflow-y-auto">
        
        <div class="w-full max-w-md">
            <a href="/" class="flex items-center gap-2 mb-10">
                <div class="bg-red-600 text-white p-2 rounded-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <span class="text-2xl font-black text-gray-900 tracking-tight">ilanaverelim<span class="text-red-600">.com</span></span>
            </a>

            <h1 class="text-3xl font-black text-gray-900 mb-2">Tekrar Hoş Geldiniz! 👋</h1>
            <p class="text-gray-500 mb-8">Hesabınıza giriş yaparak ilanlarınızı yönetin.</p>

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">E-Posta Adresi</label>
                    <input type="email" name="email" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-red-500 focus:bg-white transition">
                </div>

                <div>
                    <div class="flex justify-between items-center mb-1">
                        <label class="block text-sm font-bold text-gray-700">Şifre</label>
                        <a href="{{ route('password.request') }}" class="text-sm text-red-600 font-bold hover:underline">Şifremi Unuttum?</a>
                    </div>
                    <input type="password" name="password" required class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-red-500 focus:bg-white transition">
                </div>

                <div class="flex items-center">
                    <input type="checkbox" name="remember" id="remember" class="w-4 h-4 text-red-600 border-gray-300 rounded focus:ring-red-500">
                    <label for="remember" class="ml-2 block text-sm text-gray-900 font-medium">Beni Hatırla</label>
                </div>

                <button type="submit" class="w-full bg-gray-900 text-white font-bold py-4 rounded-xl hover:bg-red-600 transition shadow-lg shadow-gray-900/20">
                    Giriş Yap
                </button>
            </form>

            <p class="mt-8 text-center text-gray-600">
                Hesabınız yok mu? 
                <a href="{{ route('register') }}" class="text-red-600 font-bold hover:underline">Hemen Kayıt Ol</a>
            </p>
        </div>

        <div class="mt-auto pt-10 text-center">
            <p class="text-xs text-gray-400">Designed & Developed by</p>
            <a href="https://merkez360.com" target="_blank" class="font-bold text-gray-900 hover:text-red-600 transition flex items-center justify-center gap-1 mt-1">
                ⚡ MERKEZ360 CREATIVE AGENCY
            </a>
        </div>

    </div>

</body>
</html>