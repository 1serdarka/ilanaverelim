@extends('layouts.main')

@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-4xl mx-auto px-4">
        
        {{-- Üst Başlık --}}
        <div class="mb-10 text-center">
            <h1 class="text-4xl font-black text-slate-900 tracking-tight">İlan Düzenle ✏️</h1>
            <p class="text-slate-500 mt-2 text-lg">İlanınızı güncelleyin. Değişiklikler admin onayından sonra yayınlanacaktır.</p>
        </div>

        @if(session('success'))
            <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-2 border-green-200 text-green-800 px-6 py-4 rounded-2xl mb-6 flex items-center gap-3 shadow-sm">
                <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                    <p class="font-bold text-lg">{{ session('success') }}</p>
                    <p class="text-sm text-green-600 mt-1">İlanınız admin kontrolünden geçtikten sonra yayınlanacaktır.</p>
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border-2 border-red-200 text-red-800 px-6 py-4 rounded-2xl mb-6">
                <p class="font-bold mb-2">Lütfen hataları düzeltin:</p>
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('dashboard.update', $listing->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')

            {{-- 1. ADIM: KURUMSAL KİMLİK --}}
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                <h2 class="text-xl font-bold text-slate-800 mb-6 flex items-center gap-3">
                    <span class="bg-blue-600 text-white w-8 h-8 flex items-center justify-center rounded-xl text-sm font-black">1</span>
                    Kurumsal Kimlik
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="col-span-2">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Firma / Marka Adı *</label>
                        <input type="text" name="title" value="{{ old('title', $listing->title) }}" required class="w-full border border-gray-200 rounded-xl p-4 focus:ring-2 focus:ring-blue-500 focus:outline-none bg-gray-50 transition" placeholder="Örn: Merkez360 Dijital Medya">
                        <p class="text-xs text-gray-400 mt-2 italic">Otomatik olarak kurumsal bir URL oluşturulacaktır.</p>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Sektör / Kategori *</label>
                        <select name="category_id" required class="w-full border border-gray-200 rounded-xl p-4 bg-gray-50 outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Sektör Seçiniz</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $listing->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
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
                                <option value="{{ $city->id }}" {{ old('city_id', $listing->city_id) == $city->id ? 'selected' : '' }}>{{ $city->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase mb-2">İlçe</label>
                        <select name="district_id" id="district" required class="w-full border border-gray-200 rounded-xl p-3 bg-gray-50 outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">İlçe Seçiniz</option>
                            @foreach($districts as $district)
                                <option value="{{ $district->id }}" {{ old('district_id', $listing->district_id) == $district->id ? 'selected' : '' }}>{{ $district->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase mb-2">Mahalle</label>
                        <select name="neighborhood_id" id="neighborhood" class="w-full border border-gray-200 rounded-xl p-3 bg-gray-50 outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Mahalle Seçiniz (Opsiyonel)</option>
                            @if($listing->neighborhood)
                                <option value="{{ $listing->neighborhood_id }}" selected>{{ $listing->neighborhood->name }}</option>
                            @endif
                        </select>
                    </div>
                </div>
                <div class="mt-4">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Detaylı Adres</label>
                    <textarea name="address_text" rows="2" class="w-full border border-gray-200 rounded-xl p-4 bg-gray-50 focus:ring-2 focus:ring-blue-500 outline-none">{{ old('address_text', $listing->address_text) }}</textarea>
                </div>
            </div>

            {{-- 3. ADIM: İLETİŞİM BİLGİLERİ --}}
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                <h2 class="text-xl font-bold text-slate-800 mb-6 flex items-center gap-3">
                    <span class="bg-blue-600 text-white w-8 h-8 flex items-center justify-center rounded-xl text-sm font-black">3</span>
                    İletişim Bilgileri
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Telefon</label>
                        <input type="text" name="phone" value="{{ old('phone', $listing->phone) }}" class="w-full border border-gray-200 rounded-xl p-4 bg-gray-50 focus:ring-2 focus:ring-blue-500 outline-none" placeholder="0555 123 45 67">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">WhatsApp</label>
                        <input type="text" name="whatsapp" value="{{ old('whatsapp', $listing->whatsapp) }}" class="w-full border border-gray-200 rounded-xl p-4 bg-gray-50 focus:ring-2 focus:ring-blue-500 outline-none" placeholder="0555 123 45 67">
                    </div>
                </div>
            </div>

            {{-- 4. ADIM: AÇIKLAMA --}}
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                <h2 class="text-xl font-bold text-slate-800 mb-6 flex items-center gap-3">
                    <span class="bg-blue-600 text-white w-8 h-8 flex items-center justify-center rounded-xl text-sm font-black">4</span>
                    Firma Hakkında
                </h2>
                <textarea name="description" rows="8" class="w-full border border-gray-200 rounded-xl p-4 bg-gray-50 focus:ring-2 focus:ring-blue-500 outline-none" placeholder="Firmanız hakkında detaylı bilgi verin...">{{ old('description', $listing->description) }}</textarea>
            </div>

            {{-- 5. ADIM: MEDYA --}}
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                <h2 class="text-xl font-bold text-slate-800 mb-6 flex items-center gap-3">
                    <span class="bg-blue-600 text-white w-8 h-8 flex items-center justify-center rounded-xl text-sm font-black">5</span>
                    Logo & Kapak Fotoğrafı
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Logo</label>
                        @if($listing->logo)
                            <div class="mb-3">
                                <img src="{{ asset('storage/'.$listing->logo) }}" alt="Mevcut Logo" class="w-32 h-32 object-contain border border-gray-200 rounded-xl p-2">
                                <p class="text-xs text-gray-500 mt-1">Mevcut logo</p>
                            </div>
                        @endif
                        <input type="file" name="logo" accept="image/*" class="w-full border border-gray-200 rounded-xl p-4 bg-gray-50 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Kapak Fotoğrafı</label>
                        @if($listing->image)
                            <div class="mb-3">
                                <img src="{{ asset('storage/'.$listing->image) }}" alt="Mevcut Kapak" class="w-full h-32 object-cover border border-gray-200 rounded-xl">
                                <p class="text-xs text-gray-500 mt-1">Mevcut kapak fotoğrafı</p>
                            </div>
                        @endif
                        <input type="file" name="image" accept="image/*" class="w-full border border-gray-200 rounded-xl p-4 bg-gray-50 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                </div>
            </div>

            {{-- 6. ADIM: HARİTA --}}
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                <h2 class="text-xl font-bold text-slate-800 mb-6 flex items-center gap-3">
                    <span class="bg-blue-600 text-white w-8 h-8 flex items-center justify-center rounded-xl text-sm font-black">6</span>
                    Harita (Opsiyonel)
                </h2>
                <textarea name="map_code" rows="4" class="w-full border border-gray-200 rounded-xl p-4 bg-gray-50 focus:ring-2 focus:ring-blue-500 outline-none font-mono text-sm" placeholder="Google Maps embed kodunu buraya yapıştırın...">{{ old('map_code', $listing->map_code) }}</textarea>
            </div>

            {{-- BUTONLAR --}}
            <div class="flex gap-4">
                <button type="submit" class="flex-1 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-black py-4 rounded-2xl hover:from-blue-700 hover:to-blue-800 transition shadow-lg shadow-blue-500/30 text-lg">
                    💾 Değişiklikleri Kaydet
                </button>
                <a href="{{ route('dashboard.listings') }}" class="px-8 py-4 bg-gray-200 text-gray-700 font-bold rounded-2xl hover:bg-gray-300 transition">
                    İptal
                </a>
            </div>

            <div class="bg-blue-50 border-2 border-blue-200 rounded-2xl p-6 text-center">
                <p class="text-blue-800 font-bold flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Değişiklikleriniz admin onayından sonra yayınlanacaktır.
                </p>
            </div>
        </form>
    </div>
</div>

<script>
    const citySelect = document.getElementById('city');
    const districtSelect = document.getElementById('district');
    const neighborhoodSelect = document.getElementById('neighborhood');

    citySelect.addEventListener('change', async function() {
        const cityId = this.value;
        districtSelect.innerHTML = '<option value="">Yükleniyor...</option>';
        districtSelect.disabled = true;
        neighborhoodSelect.innerHTML = '<option value="">Mahalle Seçiniz (Opsiyonel)</option>';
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
                neighborhoodSelect.innerHTML = '<option value="">Mahalle Seçiniz (Opsiyonel)</option>';
                data.forEach(n => {
                    neighborhoodSelect.innerHTML += `<option value="${n.id}">${n.name}</option>`;
                });
                neighborhoodSelect.disabled = false;
            } catch (e) { console.error("Mahalleler yüklenemedi"); }
        }
    });
</script>
@endsection
