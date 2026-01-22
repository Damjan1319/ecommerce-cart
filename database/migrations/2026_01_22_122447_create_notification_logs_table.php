<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('notification_logs', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // 'low_stock' or 'daily_report'
            $table->string('title');
            $table->text('message')->nullable();
            $table->foreignId('product_id')->nullable()->constrained()->onDelete('set null'); // For low stock notifications
            $table->string('date')->nullable(); // For daily reports (Y-m-d format)
            $table->string('status')->default('sent'); // 'sent', 'failed', 'pending'
            $table->text('error_message')->nullable(); // If status is 'failed'
            $table->timestamps();
            
            // Index for faster queries
            $table->index('type');
            $table->index('created_at');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_logs');
    }
};
