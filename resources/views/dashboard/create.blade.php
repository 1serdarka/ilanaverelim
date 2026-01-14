@extends('layouts.main')

@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-4xl mx-auto px-4">
        
        {{-- Üst Başlık --}}
        <div class="mb-10 text-center">
            <h1 class="text-4xl font-black text-slate-900 tracking-tight">Kurumsal Firma Ekle 🚀</h1>
            <p class="text-slate-500 mt-2 text-lg">Firmanızı Türkiye'nin en prestijli rehberine kaydedin.</p>
        </div>

        <form action="{{ route('dashboard.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf

            {{-- 1. ADIM: KURUMSAL KİMLİK --}}
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                <h2 class="text-xl font-bold text-slate-800 mb-6 flex items-center gap-3">
                    <span class="bg-blue-600 text-white w-8 h-8 flex items-center justify-center rounded-xl text-sm font-black">1</span>
                    Kurumsal Kimlik
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="col-span-2">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Firma / Marka Adı *</label>
                        <input type="text" name="title" required class="w-full border border-gray-200 rounded-xl p-4 focus:ring-2 focus:ring-blue-500 focus:outline-none bg-gray-50 transition" placeholder="Örn: Merkez360 Dijital Medya">
                        <p class="text-xs text-gray-400 mt-2 italic">Otomatik olarak kurumsal bir URL oluşturulacaktır.</p>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Sektör / Kategori *</label>
                        <select name="category_id" required class="w-full border border-gray-200 rounded-xl p-4 bg-gray-50 outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Sektör Seçiniz</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            {{-- 2. ADIM: ADRES & KONUM (HIYERARŞİK) --}}
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                <h2 class="text-xl font-bold text-slate-800 mb-6 flex items-center gap-3">
                    <span class="bg-blue-600 text-white w-8 h-8 flex items-center justify-center rounded-xl text-sm font-black">2</span>
                    Adres & Konum
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase mb-2">Şehir</label>
                        <select name="city_id" id="city" required class="w-full border border-gray-200 rounded-xl p-3 bg-gray-50 outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">İl Seçiniz</option>
                            @foreach($cities as $city)
                                <option value="{{ $city->id }}">{{ $city->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase mb-2">İlçe</label>
                        <select name="district_id" id="district" required disabled class="w-full border border-gray-200 rounded-xl p-3 bg-gray-50 disabled:opacity-50 transition">
                            <option value="">Önce İl Seçin</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase mb-2">Mahalle</label>
                        <select name="neighborhood_id" id="neighborhood" required disabled class="w-full border border-gray-200 rounded-xl p-3 bg-gray-50 disabled:opacity-50 transition">
                            <option value="">Önce İlçe Seçin</option>
                        </select>
                    </div>
                    <div class="col-span-3 mt-4">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Açık Adres Tarifi</label>
                        <textarea name="address_text" rows="2" class="w-full border border-gray-200 rounded-xl p-4 bg-gray-50 outline-none focus:ring-2 focus:ring-blue-500" placeholder="Cadde, sokak, bina no..."></textarea>
                    </div>
                </div>
            </div>

            {{-- 3. ADIM: GÖRSEL VİTRİN --}}
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                <h2 class="text-xl font-bold text-slate-800 mb-6 flex items-center gap-3">
                    <span class="bg-blue-600 text-white w-8 h-8 flex items-center justify-center rounded-xl text-sm font-black">3</span>
                    Görsel Vitrin
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="p-4 border border-blue-50 rounded-2xl bg-blue-50/30">
                        <label class="block text-sm font-bold text-slate-700 mb-3">Firma Logosu</label>
                        <input type="file" name="logo" accept="image/*" class="w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-blue-600 file:text-white hover:file:bg-blue-700 transition cursor-pointer"/>
                    </div>
                    <div class="p-4 border border-blue-50 rounded-2xl bg-blue-50/30">
                        <label class="block text-sm font-bold text-slate-700 mb-3">Kapak Fotoğrafı (Banner)</label>
                        <input type="file" name="image" accept="image/*" class="w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-slate-800 file:text-white hover:file:bg-black transition cursor-pointer"/>
                    </div>
                    <div class="col-span-2 p-6 border-2 border-dashed border-gray-200 rounded-2xl text-center">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Proje / Ürün Galerisi</label>
                        <input type="file" name="gallery[]" multiple accept="image/*" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-gray-100 hover:file:bg-gray-200 cursor-pointer"/>
                        <p class="text-[10px] text-gray-400 mt-3 font-medium uppercase tracking-widest">Kontrol tuşuna basılı tutarak birden fazla fotoğraf seçebilirsiniz.</p>
                    </div>
                </div>
            </div>

            {{-- 4. ADIM: DETAYLAR --}}
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                <h2 class="text-xl font-bold text-slate-800 mb-6 flex items-center gap-3">
                    <span class="bg-blue-600 text-white w-8 h-8 flex items-center justify-center rounded-xl text-sm font-black">4</span>
                    Hakkımızda & İletişim
                </h2>
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Firma Tanıtım Yazısı</label>
                        <textarea name="description" rows="5" class="w-full border border-gray-200 rounded-xl p-4 bg-gray-50 outline-none focus:ring-2 focus:ring-blue-500" placeholder="Firmanızı detaylıca tanıtın..."></textarea>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Telefon</label>
                            <input type="tel" name="phone" placeholder="05XX XXX XX XX" class="w-full border border-gray-200 rounded-xl p-4 bg-gray-50 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">WhatsApp</label>
                            <input type="tel" name="whatsapp" placeholder="905XX XXX XX XX" class="w-full border border-gray-200 rounded-xl p-4 bg-gray-50 outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Google Harita Kodu (Iframe)</label>
                        <input type="text" name="map_code" class="w-full border border-gray-200 rounded-xl p-4 bg-gray-50 outline-none focus:ring-2 focus:ring-blue-500" placeholder='<iframe src="..."></iframe>'>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-5 rounded-2xl text-xl shadow-xl shadow-blue-100 transition transform hover:-translate-y-1 active:scale-95">
                FİRMA PROFİLİNİ OLUŞTUR VE YAYINLA
            </button>

        </form>
    </div>
</div>

{{-- AJAX SCRIPTLERİ (Konum Hiyerarşisi) --}}
<script>
    const citySelect = document.getElementById('city');
    const districtSelect = document.getElementById('district');
    const neighborhoodSelect = document.getElementById('neighborhood');

    citySelect.addEventListener('change', async function() {
        const cityId = this.value;
        districtSelect.innerHTML = '<option value="">Yükleniyor...</option>';
        districtSelect.disabled = true;
        neighborhoodSelect.innerHTML = '<option value="">Önce İlçe Seçin</option>';
        neighborhoodSelect.disabled = true;

        if(cityId) {
            try {
                const res = await fetch(`/get-districts/${cityId}`);
                const data = await res.json();
                districtSelect.innerHTML = '<option value="">İlçe Seçiniz</option>';
                data.forEach(d => {
                    districtSelect.innerHTML += `<option value="${d.id}">${d.name}</option>`;
                });
                districtSelect.disabled = false;
            } catch (e) { console.error("İlçeler yüklenemedi"); }
        }
    });

    districtSelect.addEventListener('change', async function() {
        const districtId = this.value;
        neighborhoodSelect.innerHTML = '<option value="">Yükleniyor...</option>';
        neighborhoodSelect.disabled = true;

        if(districtId) {
            try {
                const res = await fetch(`/get-neighborhoods/${districtId}`);
                const data = await res.json();
                neighborhoodSelect.innerHTML = '<option value="">Mahalle Seçiniz</option>';
                data.forEach(n => {
                    neighborhoodSelect.innerHTML += `<option value="${n.id}">${n.name}</option>`;
                });
                neighborhoodSelect.disabled = false;
            } catch (e) { console.error("Mahalleler yüklenemedi"); }
        }
    });
</script>
@endsection