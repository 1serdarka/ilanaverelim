<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            
            // İlişkiler (Kategori, Şehir, İlçe zorunlu)
            // user_id nullable yaptık çünkü belki botla çekeceğiz, sahibi henüz yok.
            $table->foreignId('user_id')->nullable()->constrained(); 
            $table->foreignId('category_id')->constrained();
            $table->foreignId('city_id')->constrained();
            $table->foreignId('district_id')->constrained();
            
            // Temel Bilgiler
            $table->string('title'); // Firma Adı
            $table->string('slug')->unique(); // firma-adi
            $table->text('description')->nullable(); // Açıklama
            $table->string('phone')->nullable();
            $table->string('whatsapp')->nullable();
            
            // Harita ve Adres
            $table->text('address_text')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            
            // Özellikler (Wifi, Otopark vs.) - JSON formatında tutacağız
            $table->json('features')->nullable(); 
            
            // Durum (0: Onay Bekliyor, 1: Yayında)
            $table->tinyInteger('status')->default(0); 
            
            // Doping (Vitrinde mi?)
            $table->boolean('is_featured')->default(false);
            
            $table->integer('view_count')->default(0); // Kaç kere bakıldı
            
            $table->timestamps();
            $table->softDeletes(); // Silinince çöp kutusuna gider
        });
    }

    public function down()
    {
        Schema::dropIfExists('listings');
    }
};