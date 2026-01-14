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
    // Kullanıcılara Telefon Ekle
    Schema::table('users', function (Blueprint $table) {
        $table->string('phone')->nullable()->after('email');
        $table->timestamp('phone_verified_at')->nullable();
    });

    // Ayarlara SMS Şalteri Ekle
    Schema::table('settings', function (Blueprint $table) {
        $table->boolean('sms_verification_active')->default(false); // Başlangıçta KAPALI
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
