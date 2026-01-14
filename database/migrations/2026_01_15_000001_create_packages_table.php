<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2)->default(0);
            $table->string('period')->default('Aylık'); // Aylık, Yıllık, Süresiz
            $table->integer('listing_limit')->default(1); // Kaç ilan hakkı var
            $table->boolean('is_featured')->default(false); // Vitrin ilanı hakkı
            $table->integer('featured_count')->default(0); // Kaç vitrin ilanı
            $table->boolean('is_active')->default(true);
            $table->integer('order')->default(0);
            $table->json('features')->nullable(); // Özellikler listesi
            $table->boolean('is_popular')->default(false); // Popüler paket mi?
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
