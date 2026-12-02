<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('sku', 40)->unique();
            $table->string('category', 80)->index();
            $table->string('scale', 30)->default('1:8');
            $table->string('material', 80)->default('Resina 8K');
            $table->string('finish', 80)->default('Pintada a mano');
            $table->decimal('height_cm', 5, 1)->default(24.0);
            $table->unsignedInteger('print_hours')->default(14);
            $table->decimal('price', 10, 2);
            $table->decimal('original_price', 10, 2)->nullable();
            $table->unsignedInteger('stock')->default(0);
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->text('description');
            $table->string('image_url');
            $table->json('tags')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
