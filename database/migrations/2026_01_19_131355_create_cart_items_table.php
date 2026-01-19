<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    /**
     * Kreira tabelu stavki korpe.
     * Svaka stavka je povezana sa korisnikom i proizvodom.
     */
    public function up(): void
    {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id(); // Primarni ključ
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Spoljni ključ ka users tabeli
            $table->foreignId('product_id')->constrained()->onDelete('cascade'); // Spoljni ključ ka products tabeli
            $table->integer('quantity')->default(1); // Količina proizvoda u korpi
            $table->timestamps(); // created_at i updated_at timestamp-ovi
            
            // Osiguravamo da korisnik ne može da ima duplu stavku za isti proizvod
            $table->unique(['user_id', 'product_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};
