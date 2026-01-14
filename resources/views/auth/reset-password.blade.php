<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Şifre Sıfırla - ilanaverelim.com</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="h-screen bg-white flex items-center justify-center">

    <div class="w-full max-w-md p-8">
        <div class="text-center mb-10">
            <a href="/" class="inline-block bg-red-600 text-white p-3 rounded-xl mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            </a>
            <h1 class="text-3xl font-black text-gray-900">Yeni Şifre Belirle 🔑</h1>
            <p class="text-gray-500 mt-2">Yeni şifrenizi girerek hesabınıza tekrar erişebilirsiniz.</p>
        </div>

        @if(session('status'))
            <div class="bg-green-100 border border-green-200 text-green-700 p-4 rounded-xl mb-6 text-sm font-bold text-center">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 border border-red-200 text-red-700 p-4 rounded-xl mb-6 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}" class="space-y-6">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">E-Posta Adresi</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="ornek@mail.com" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-red-500 focus:bg-white transition">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Yeni Şifre</label>
                <input type="password" name="password" required minlength="8" placeholder="En az 8 karakter" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-red-500 focus:bg-white transition">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Yeni Şifre (Tekrar)</label>
                <input type="password" name="password_confirmation" required minlength="8" placeholder="Şifreyi tekrar girin" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-red-500 focus:bg-white transition">
            </div>

            <button type="submit" class="w-full bg-gray-900 text-white font-bold py-4 rounded-xl hover:bg-red-600 transition shadow-lg">
                Şifreyi Güncelle
            </button>
        </form>

        <div class="mt-8 text-center">
            <a href="{{ route('login') }}" class="text-gray-500 font-bold hover:text-gray-900 text-sm">← Giriş Ekranına Dön</a>
        </div>
        
        <div class="mt-10 pt-6 border-t border-gray-100 text-center">
             <p class="text-xs text-gray-400">Powered by</p>
             <a href="https://merkez360.com" class="font-bold text-gray-900 text-xs hover:text-red-600">⚡ MERKEZ360 AGENCY</a>
        </div>
    </div>

</body>
</html>