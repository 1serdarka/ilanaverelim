<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('incomes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->decimal('amount', 15, 2);
            $table->date('date');
            $table->string('category')->nullable(); // Gelir kategorisi
            $table->string('payment_method')->nullable(); // Ödeme yöntemi (nakit, kredi kartı, banka transferi)
            $table->string('reference_number')->nullable(); // Referans numarası
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('listing_id')->nullable()->constrained()->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incomes');
    }
};
