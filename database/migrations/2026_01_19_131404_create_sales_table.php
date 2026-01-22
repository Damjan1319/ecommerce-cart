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
     * Creates the sales table.
     * Stores information about each product sale for daily reports.
     */
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->foreignId('product_id')->constrained()->onDelete('cascade'); // Foreign key to products table
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); // Foreign key to users table (who purchased)
            $table->integer('quantity'); // Quantity of sold product
            $table->decimal('price', 10, 2); // Price at which product was sold
            $table->decimal('total', 10, 2); // Total sale value
            $table->timestamps(); // created_at and updated_at timestamps
            
            // Index on created_at for faster date filtering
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
