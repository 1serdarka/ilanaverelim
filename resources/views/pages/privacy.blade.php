@extends('layouts.main')

@section('content')
<div class="bg-gray-50 min-h-screen py-16">
    <div class="container mx-auto px-4">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8 md:p-12 max-w-4xl mx-auto">
            
            <h1 class="text-4xl font-black text-gray-900 mb-8">Gizlilik Politikası</h1>
            <p class="text-sm text-gray-500 mb-8">Son Güncelleme: {{ date('d.m.Y') }}</p>

            <div class="prose prose-lg max-w-none text-gray-700 space-y-8">
                
                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">1. Genel Bilgiler</h2>
                    <p>
                        ilanaverelim.com olarak, kullanıcılarımızın gizliliğini korumak bizim için önemlidir. 
                        Bu gizlilik politikası, sitemizden topladığımız bilgileri nasıl kullandığımızı ve koruduğumuzu açıklamaktadır.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">2. Toplanan Bilgiler</h2>
                    <p>Hizmetlerimizi sunmak için aşağıdaki bilgileri toplayabiliriz:</p>
                    <ul class="list-disc list-inside space-y-2 ml-4">
                        <li>Ad, soyad, e-posta adresi</li>
                        <li>Telefon numarası</li>
                        <li>İş adresi ve konum bilgileri</li>
                        <li>IP adresi ve tarayıcı bilgileri</li>
                        <li>Site kullanım verileri (sayfa görüntüleme, tıklama verileri)</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">3. Bilgilerin Kullanımı</h2>
                    <p>Topladığımız bilgileri aşağıdaki amaçlarla kullanırız:</p>
                    <ul class="list-disc list-inside space-y-2 ml-4">
                        <li>Hizmetlerimizi sunmak ve geliştirmek</li>
                        <li>Kullanıcı hesaplarını yönetmek</li>
                        <li>İletişim ve müşteri hizmetleri sağlamak</li>
                        <li>Yasal yükümlülüklerimizi yerine getirmek</li>
                        <li>Güvenlik ve dolandırıcılık önleme</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">4. Bilgilerin Paylaşımı</h2>
                    <p>
                        Kişisel bilgilerinizi, yasal zorunluluklar dışında üçüncü taraflarla paylaşmayız. 
                        Sadece hizmet sağlayıcılarımız (hosting, ödeme sistemleri vb.) ile sınırlı olarak paylaşım yapılabilir.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">5. Çerezler (Cookies)</h2>
                    <p>
                        Sitemiz, kullanıcı deneyimini iyileştirmek için çerezler kullanır. 
                        Tarayıcı ayarlarınızdan çerezleri yönetebilirsiniz.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">6. Güvenlik</h2>
                    <p>
                        Kişisel bilgilerinizi korumak için uygun teknik ve idari önlemleri alıyoruz. 
                        Ancak, internet üzerinden hiçbir veri aktarımı %100 güvenli değildir.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">7. Haklarınız</h2>
                    <p>Kişisel bilgilerinizle ilgili aşağıdaki haklara sahipsiniz:</p>
                    <ul class="list-disc list-inside space-y-2 ml-4">
                        <li>Bilgilerinize erişim hakkı</li>
                        <li>Düzeltme hakkı</li>
                        <li>Silme hakkı</li>
                        <li>İtiraz hakkı</li>
                        <li>Veri taşınabilirliği hakkı</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">8. İletişim</h2>
                    <p>
                        Gizlilik politikamızla ilgili sorularınız için 
                        <a href="mailto:info@ilanaverelim.com" class="text-blue-600 hover:underline">info@ilanaverelim.com</a> 
                        adresinden bizimle iletişime geçebilirsiniz.
                    </p>
                </section>

            </div>

            <div class="mt-12 pt-8 border-t border-gray-200 text-center">
                <a href="{{ route('home') }}" class="inline-block bg-gray-900 text-white px-6 py-3 rounded-xl font-bold hover:bg-gray-800 transition">
                    Ana Sayfaya Dön
                </a>
            </div>

        </div>
    </div>
</div>
@endsection