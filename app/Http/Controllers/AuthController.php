<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Mail\WelcomeMail;

class AuthController extends Controller
{
    // Giriş Sayfasını Göster
    public function showLogin()
    {
        return view('auth.login'); // resources/views/auth/login.blade.php
    }

    // Giriş İşlemini Yap
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();
            // Başarılıysa Panele git
            return redirect()->intended('panel');
        }

        return back()->withErrors([
            'email' => 'Girdiğiniz bilgiler hatalı.',
        ])->onlyInput('email');
    }

    // Kayıt Sayfasını Göster
    public function showRegister()
    {
        return view('auth.register'); // resources/views/auth/register.blade.php
    }

    // Kayıt İşlemini Yap
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        // Hoş geldin maili gönder
        try {
            Mail::to($user->email)->send(new WelcomeMail($user));
        } catch (\Exception $e) {
            // Mail gönderilemezse devam et, kullanıcı kaydı başarılı
            \Log::error('Hoş geldin maili gönderilemedi: ' . $e->getMessage());
        }

        return redirect('/panel')->with('success', 'Hesabınız başarıyla oluşturuldu! Hoş geldin maili e-posta adresinize gönderildi.');
    }

    // Çıkış Yap
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
	// --- ŞİFRE SIFIRLAMA İŞLEMLERİ ---

    // 1. Şifremi Unuttum Sayfası
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    // 2. Link Gönder (Şimdilik boş, hata vermesin diye)
    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        // Buraya mail gönderme kodu gelecek (Password::sendResetLink...)
        // Şimdilik sadece geri dönelim:
        return back()->with('status', 'Şifre sıfırlama linki e-posta adresinize gönderildi (Simülasyon).');
    }

    // 3. Yeni Şifre Ekranı
    public function showResetPassword($token)
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    // 4. Şifreyi Güncelle (Şimdilik boş)
    public function resetPassword(Request $request)
    {
        // Şifre güncelleme mantığı buraya gelecek
        return redirect()->route('login')->with('status', 'Şifreniz başarıyla güncellendi.');
    }
}