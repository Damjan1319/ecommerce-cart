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
     * Kreira tabelu proizvoda sa svim potrebnim poljima.
     * Svaki proizvod ima naziv, cenu i količinu na stanju.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // Primarni ključ
            $table->string('name'); // Naziv proizvoda
            $table->decimal('price', 10, 2); // Cena proizvoda (10 cifara, 2 decimalna mesta)
            $table->integer('stock_quantity')->default(0); // Količina na stanju, default 0
            $table->text('description')->nullable(); // Opis proizvoda (opciono)
            $table->timestamps(); // created_at i updated_at timestamp-ovi
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
