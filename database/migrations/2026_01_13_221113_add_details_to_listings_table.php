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
    Schema::table('listings', function (Blueprint $table) {
        // Eğer sütun yoksa ekle
        if (!Schema::hasColumn('listings', 'working_hours')) {
            $table->json('working_hours')->nullable();
        }
        
        // Eğer sütun yoksa ekle
        if (!Schema::hasColumn('listings', 'payment_methods')) {
            $table->json('payment_methods')->nullable();
        }
    });
}

public function down()
{
    Schema::table('listings', function (Blueprint $table) {
        $table->dropColumn(['working_hours', 'payment_methods']);
    });
}

    
};
