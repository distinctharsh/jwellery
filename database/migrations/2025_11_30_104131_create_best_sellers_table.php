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
        Schema::create('best_sellers', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->decimal('price_inr', 10, 2)->nullable();
            $table->string('badge')->nullable();
            $table->string('image_path');
            $table->string('product_url')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('best_sellers');
    }
};
