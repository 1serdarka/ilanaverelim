<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. İLLER TABLOSU
        Schema::create('cities', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Adıyaman
            $table->string('slug')->index(); // adiyaman
            $table->integer('plate_no'); // 02
            $table->timestamps();
        });

        // 2. İLÇELER TABLOSU
        Schema::create('districts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('city_id')->constrained()->onDelete('cascade');
            $table->string('name'); // Kahta
            $table->string('slug')->index();
            $table->timestamps();
        });
        
        // 3. MAHALLELER TABLOSU
        Schema::create('neighborhoods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('district_id')->constrained()->onDelete('cascade');
            $table->string('name'); // Girne Mah.
            $table->string('slug')->index();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('neighborhoods');
        Schema::dropIfExists('districts');
        Schema::dropIfExists('cities');
    }
};