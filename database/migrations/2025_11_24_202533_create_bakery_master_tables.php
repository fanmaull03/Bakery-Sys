<?php

// database/migrations/xxxx_xx_xx_xxxxxx_create_bakery_master_tables.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1. Tabel Ingredients (Bahan Baku)
        Schema::create('ingredients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('unit'); // kg, gram, ml, pcs
            $table->decimal('current_stock', 10, 2)->default(0); // Stok saat ini
            $table->decimal('cost_per_unit', 15, 2)->default(0); // HPP per satuan (Penting untuk ERP)
            $table->integer('min_stock_alert')->default(10); // Notifikasi jika stok menipis
            $table->timestamps();
        });

        // 2. Tabel Products (Roti/Kue)
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('sku')->unique()->nullable(); // Stock Keeping Unit
            $table->decimal('price', 15, 2); // Harga Jual
            $table->integer('stock')->default(0); // Stok Roti Jadi
            $table->integer('expiry_period_days')->default(3); // Roti tahan berapa hari
            $table->string('image')->nullable();
            $table->timestamps();
        });

        // 3. Tabel Recipes (Header Resep)
        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            // One Product has One Recipe (biasanya)
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('name')->nullable(); // Misal: "Resep Roti Tawar Premium"
            $table->text('instructions')->nullable(); // Cara pembuatan
            $table->decimal('yield_qty', 8, 2)->default(1); // Resep ini menghasilkan berapa pcs?
            $table->timestamps();
        });

        // 4. Tabel Recipe Items (Detail Bahan per Resep)
        Schema::create('recipe_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recipe_id')->constrained('recipes')->cascadeOnDelete();
            $table->foreignId('ingredient_id')->constrained('ingredients')->restrictOnDelete();
            $table->decimal('quantity', 10, 4); // Jumlah bahan yang dibutuhkan (bisa koma)
            // Unit diambil dari tabel ingredients, tidak perlu disimpan disini agar tidak redundan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recipe_items');
        Schema::dropIfExists('recipes');
        Schema::dropIfExists('products');
        Schema::dropIfExists('ingredients');
    }
};
