@extends('layouts.main')

@section('title', 'İlan Verme Kuralları - ' . config('app.name', 'ilanaverelim.com'))
@section('description', 'İlan verme kuralları ve şartları. Platformumuzu kullanmadan önce lütfen kurallarımızı okuyun.')

@section('content')
<div class="bg-gray-50 min-h-screen py-16">
    <div class="container mx-auto px-4">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8 md:p-12 max-w-4xl mx-auto">
            
            <div class="mb-8 text-center">
                <div class="inline-block bg-blue-100 rounded-full p-4 mb-4">
                    <svg class="w-12 h-12 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
                <h1 class="text-4xl font-black text-gray-900 mb-4">İlan Verme Kuralları</h1>
                <p class="text-gray-600">Platformumuzu kullanmadan önce lütfen kurallarımızı okuyun.</p>
            </div>

            <div class="prose prose-lg max-w-none text-gray-700 space-y-8">
                
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <span class="bg-blue-600 text-white w-8 h-8 rounded-full flex items-center justify-center text-sm">1</span>
                        Genel Kurallar
                    </h2>
                    <ul class="list-disc list-inside space-y-2 ml-4">
                        <li>Tüm ilanlar yönetici onayından geçer. Onay süreci 24-48 saat içinde tamamlanır.</li>
                        <li>İlanlarınızın doğru ve güncel bilgiler içermesi zorunludur.</li>
                        <li>Yanıltıcı, yanlış veya eksik bilgi içeren ilanlar onaylanmaz veya yayından kaldırılır.</li>
                        <li>İlanlarınızı düzenli olarak güncellemeniz önerilir.</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <span class="bg-blue-600 text-white w-8 h-8 rounded-full flex items-center justify-center text-sm">2</span>
                        İzin Verilen İlanlar
                    </h2>
                    <ul class="list-disc list-inside space-y-2 ml-4">
                        <li>Yasal işletmeler ve hizmet sağlayıcılar</li>
                        <li>Kurumsal firma bilgileri</li>
                        <li>Hizmet ve ürün tanıtımları</li>
                        <li>İş ilanları ve kariyer fırsatları</li>
                        <li>Eğitim ve kurs ilanları</li>
                        <li>Emlak ilanları (yasal koşullara uygun)</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <span class="bg-blue-600 text-white w-8 h-8 rounded-full flex items-center justify-center text-sm">3</span>
                        Yasaklanan İlanlar
                    </h2>
                    <ul class="list-disc list-inside space-y-2 ml-4">
                        <li>Yasalara aykırı içerikler</li>
                        <li>Sahte veya dolandırıcılık amaçlı ilanlar</li>
                        <li>Telif hakkı ihlali yapan içerikler</li>
                        <li>Spam veya tekrarlayan içerikler</li>
                        <li>Küfür, hakaret veya saldırgan içerikler</li>
                        <li>Yaş, cinsiyet, din vb. ayrımcılık içeren ilanlar</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <span class="bg-blue-600 text-white w-8 h-8 rounded-full flex items-center justify-center text-sm">4</span>
                        Görsel ve Medya Kuralları
                    </h2>
                    <ul class="list-disc list-inside space-y-2 ml-4">
                        <li>Yüklenen görseller telif hakkına sahip olmalı veya kullanım izni bulunmalıdır.</li>
                        <li>Görseller uygunsuz içerik barındırmamalıdır.</li>
                        <li>Maksimum görsel boyutu: 5MB</li>
                        <li>Desteklenen formatlar: JPG, PNG, GIF</li>
                        <li>Galeri için maksimum 10 görsel yüklenebilir.</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <span class="bg-blue-600 text-white w-8 h-8 rounded-full flex items-center justify-center text-sm">5</span>
                        İlan Yönetimi
                    </h2>
                    <ul class="list-disc list-inside space-y-2 ml-4">
                        <li>İlanlarınızı panel üzerinden yönetebilirsiniz.</li>
                        <li>İlanlarınızı düzenleyebilir, güncelleyebilir veya yayından kaldırabilirsiniz.</li>
                        <li>Yayından kaldırılan ilanlar 30 gün içinde geri yüklenebilir.</li>
                        <li>İlan onayı reddedilirse, red nedeni e-posta ile bildirilir.</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <span class="bg-blue-600 text-white w-8 h-8 rounded-full flex items-center justify-center text-sm">6</span>
                        İhlaller ve Yaptırımlar
                    </h2>
                    <ul class="list-disc list-inside space-y-2 ml-4">
                        <li>Kurallara uymayan ilanlar yayından kaldırılır.</li>
                        <li>Tekrarlayan ihlallerde hesap geçici veya kalıcı olarak kapatılabilir.</li>
                        <li>Yasal ihlallerde ilgili mercilere bildirim yapılır.</li>
                        <li>İtirazlar için iletişim sayfamızdan bizimle iletişime geçebilirsiniz.</li>
                    </ul>
                </section>

                <section class="bg-blue-50 border-l-4 border-blue-600 p-6 rounded-lg">
                    <h3 class="font-bold text-gray-900 mb-2">Son Güncelleme</h3>
                    <p class="text-gray-700 mb-4">Bu kurallar {{ date('d.m.Y') }} tarihinde güncellenmiştir. Kurallarımız zaman zaman güncellenebilir.</p>
                    <p class="text-sm text-gray-600">Sorularınız için <a href="{{ route('contact') }}" class="text-blue-600 hover:underline font-bold">iletişim</a> sayfamızdan bizimle iletişime geçebilirsiniz.</p>
                </section>

            </div>

            <div class="mt-12 pt-8 border-t border-gray-200 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('dashboard.create') }}" class="inline-block bg-blue-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-blue-700 transition text-center">
                    İlan Ver
                </a>
                <a href="{{ route('home') }}" class="inline-block bg-gray-100 text-gray-700 px-8 py-3 rounded-xl font-bold hover:bg-gray-200 transition text-center">
                    Ana Sayfaya Dön
                </a>
            </div>

        </div>
    </div>
</div>
@endsection
