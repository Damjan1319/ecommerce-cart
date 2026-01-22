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
     * Creates the products table with all necessary fields.
     * Each product has a name, price, and stock quantity.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->string('name'); // Product name
            $table->decimal('price', 10, 2); // Product price (10 digits, 2 decimal places)
            $table->integer('stock_quantity')->default(0); // Stock quantity, default 0
            $table->text('description')->nullable(); // Product description (optional)
            $table->timestamps(); // created_at and updated_at timestamps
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
