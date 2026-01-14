<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('listing_id');
            $table->unsignedBigInteger('user_id')->nullable(); // Misafir yorumlar için null
            $table->string('name'); // İsim (misafir için)
            $table->string('email')->nullable(); // Email (misafir için)
            $table->integer('rating')->default(5); // 1-5 arası puan
            $table->text('comment'); // Yorum metni
            $table->boolean('is_approved')->default(false); // Admin onayı
            $table->timestamps();

            $table->foreign('listing_id')->references('id')->on('listings')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            $table->index(['listing_id', 'is_approved']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('reviews');
    }
};
