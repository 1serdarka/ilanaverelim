<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
{
    Schema::create('site_settings', function (Blueprint $table) {
        $table->id();
        $table->string('key')->unique();   // phone, email, whatsapp vb.
        $table->text('value')->nullable(); // +90555...
        $table->string('label')->nullable(); // Panelde görünecek ad
        $table->string('type')->default('text'); // text, textarea, image
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
