<?php

// database/migrations/xxxx_xx_xx_xxxxxx_create_bakery_transaction_tables.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1. Sales (Header Penjualan)
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users'); // Kasir
            $table->string('transaction_code')->unique(); // INV-2024001
            $table->decimal('total_amount', 15, 2);
            $table->decimal('payment_amount', 15, 2)->nullable();
            $table->decimal('change_amount', 15, 2)->nullable(); // Kembalian
            $table->string('payment_method')->default('cash'); // cash, qris, transfer
            $table->enum('status', ['pending', 'completed', 'canceled'])->default('completed');
            $table->timestamps();
        });

        // 2. Sale Items (Detail Penjualan)
        Schema::create('sale_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained('sales')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products');
            $table->integer('quantity');
            $table->decimal('unit_price', 15, 2); // Simpan harga saat transaksi terjadi (sejarah harga)
            $table->decimal('subtotal', 15, 2);
            $table->timestamps();
        });

        // 3. Productions (Proses Produksi)
        Schema::create('productions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users'); // Staff Produksi
            $table->foreignId('product_id')->constrained('products');
            $table->integer('qty_planned'); // Rencana bikin berapa
            $table->integer('qty_produced')->nullable(); // Realisasi hasil (bisa beda kalau gagal)
            $table->date('production_date');
            $table->string('batch_code')->nullable(); // Kode batch untuk tracking expired
            $table->enum('status', ['planned', 'in_progress', 'completed', 'canceled'])->default('planned');
            $table->timestamps();
        });

        // 4. Production Recipe Usage (Pencatatan pemakaian bahan real)
        Schema::create('production_recipe_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('production_id')->constrained('productions')->cascadeOnDelete();
            $table->foreignId('ingredient_id')->constrained('ingredients');
            $table->decimal('qty_used', 10, 4); // Bahan yang terpakai aktual
            $table->timestamps();
        });

        // 5. Inventory Logs (MUTASI STOK - JANTUNGNYA ERP)
        // Mencatat semua pergerakan keluar masuk barang/bahan
        Schema::create('inventory_logs', function (Blueprint $table) {
            $table->id();
            // Polymorphic relation biar bisa catat log Bahan ATAU Produk
            // item_type: 'App\Models\Product' atau 'App\Models\Ingredient'
            // item_id: ID nya
            $table->morphs('item');

            $table->enum('type', ['in', 'out']); // Masuk atau Keluar
            $table->decimal('quantity', 10, 2);
            $table->decimal('stock_after', 10, 2); // Sisa stok setelah mutasi

            $table->string('description')->nullable(); // "Penjualan INV-001", "Produksi Batch A", "Barang Basi"

            // Relasi opsional ke sumber transaksi (Sale atau Production)
            $table->nullableMorphs('reference'); // reference_type & reference_id

            $table->foreignId('user_id')->nullable()->constrained('users'); // Siapa yang melakukan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_logs');
        Schema::dropIfExists('production_recipe_usages');
        Schema::dropIfExists('productions');
        Schema::dropIfExists('sale_items');
        Schema::dropIfExists('sales');
    }
};
