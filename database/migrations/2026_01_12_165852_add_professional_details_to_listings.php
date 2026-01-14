<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::table('listings', function (Blueprint $table) {
        // Eğer daha önce logo veya galeri eklemediysek ekleyelim
        if (!Schema::hasColumn('listings', 'logo')) {
            $table->string('logo')->nullable()->after('user_id');
        }
        if (!Schema::hasColumn('listings', 'gallery')) {
            $table->json('gallery')->nullable()->after('image');
        }

        // İletişim & Sosyal Medya
        $table->string('email')->nullable();
        $table->string('website')->nullable();
        $table->string('instagram')->nullable();
        $table->string('facebook')->nullable();
        $table->string('twitter')->nullable();
        $table->string('linkedin')->nullable();
        $table->string('youtube')->nullable(); // Video kanalı için

        // Detaylar (JSON Olarak Tutacağız)
        $table->json('services')->nullable();      // Hizmet Listesi
        $table->json('working_hours')->nullable(); // Çalışma Saatleri
        $table->text('map_code')->nullable();      // Harita Embed Kodu
        $table->string('video_url')->nullable();   // Youtube Tanıtım Videosu
        
        // Ödeme Yöntemleri (Opsiyonel ama şık durur)
        $table->boolean('payment_credit_card')->default(false);
        $table->boolean('payment_cash')->default(true);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            //
        });
    }
};
