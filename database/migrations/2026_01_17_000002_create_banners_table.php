<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Banner başlığı
            $table->text('description')->nullable(); // Banner açıklaması
            $table->string('image'); // Banner görseli
            $table->string('link')->nullable(); // Tıklanınca gidecek link
            $table->enum('position', ['home_top', 'home_middle', 'home_bottom', 'listing_top', 'listing_sidebar'])->default('home_top');
            $table->integer('order')->default(0); // Sıralama
            $table->boolean('is_active')->default(true);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->integer('click_count')->default(0);
            $table->integer('view_count')->default(0);
            $table->timestamps();

            $table->index(['position', 'is_active']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('banners');
    }
};
