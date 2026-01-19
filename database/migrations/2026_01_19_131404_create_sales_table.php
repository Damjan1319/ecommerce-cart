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
     * Kreira tabelu prodaje.
     * Čuva informacije o svakoj prodaji proizvoda za dnevni izveštaj.
     */
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id(); // Primarni ključ
            $table->foreignId('product_id')->constrained()->onDelete('cascade'); // Spoljni ključ ka products tabeli
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); // Spoljni ključ ka users tabeli (ko je kupio)
            $table->integer('quantity'); // Količina prodatog proizvoda
            $table->decimal('price', 10, 2); // Cena po kojoj je proizvod prodat
            $table->decimal('total', 10, 2); // Ukupna vrednost prodaje
            $table->timestamps(); // created_at i updated_at timestamp-ovi
            
            // Indeks na created_at za brže filtriranje po datumu
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
