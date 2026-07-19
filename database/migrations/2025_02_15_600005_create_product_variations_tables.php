<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_variations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('sku')->nullable();
            $table->decimal('price', 12, 2);
            $table->integer('stock')->default(0);
            $table->string('barcode', 64)->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });

        Schema::create('product_variation_attribute', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_variation_id')->constrained('product_variations')->cascadeOnDelete();
            $table->foreignId('attribute_term_id')->constrained('attribute_terms')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['product_variation_id', 'attribute_term_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variation_attribute');
        Schema::dropIfExists('product_variations');
    }
};
