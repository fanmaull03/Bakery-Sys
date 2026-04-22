<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  /**
   * Run the migrations - Tambah index untuk performa di laptop kentang
   */
  public function up(): void
  {
    // SQLite tidak butuh banyak index, tapi tetap kita tambahkan untuk MySQL
    // Gunakan try-catch untuk menghindari error jika index sudah ada

    try {
      Schema::table('users', function (Blueprint $table) {
        $table->index('role_id', 'users_role_id_index');
      });
    } catch (\Exception $e) {
      // Index sudah ada, skip
    }

    try {
      Schema::table('roles', function (Blueprint $table) {
        $table->index('name', 'roles_name_index');
      });
    } catch (\Exception $e) {
      // Index sudah ada, skip
    }

    try {
      Schema::table('products', function (Blueprint $table) {
        $table->index('sku', 'products_sku_index');
      });
    } catch (\Exception $e) {
      // Index sudah ada, skip
    }

    try {
      Schema::table('recipes', function (Blueprint $table) {
        $table->index('product_id', 'recipes_product_id_index');
      });
    } catch (\Exception $e) {
      // Index sudah ada, skip
    }

    try {
      Schema::table('recipe_items', function (Blueprint $table) {
        $table->index('recipe_id', 'recipe_items_recipe_id_index');
        $table->index('ingredient_id', 'recipe_items_ingredient_id_index');
      });
    } catch (\Exception $e) {
      // Index sudah ada, skip
    }

    try {
      Schema::table('sales', function (Blueprint $table) {
        $table->index('user_id', 'sales_user_id_index');
        $table->index('sale_date', 'sales_sale_date_index');
      });
    } catch (\Exception $e) {
      // Index sudah ada, skip
    }

    try {
      Schema::table('sale_items', function (Blueprint $table) {
        $table->index('sale_id', 'sale_items_sale_id_index');
        $table->index('product_id', 'sale_items_product_id_index');
      });
    } catch (\Exception $e) {
      // Index sudah ada, skip
    }

    try {
      Schema::table('productions', function (Blueprint $table) {
        $table->index('product_id', 'productions_product_id_index');
        $table->index('user_id', 'productions_user_id_index');
        $table->index('production_date', 'productions_production_date_index');
      });
    } catch (\Exception $e) {
      // Index sudah ada, skip
    }
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    try {
      Schema::table('users', function (Blueprint $table) {
        $table->dropIndex('users_role_id_index');
      });
    } catch (\Exception $e) {
      // Index tidak ada, skip
    }

    try {
      Schema::table('roles', function (Blueprint $table) {
        $table->dropIndex('roles_name_index');
      });
    } catch (\Exception $e) {
      // Index tidak ada, skip
    }

    try {
      Schema::table('products', function (Blueprint $table) {
        $table->dropIndex('products_sku_index');
      });
    } catch (\Exception $e) {
      // Index tidak ada, skip
    }

    try {
      Schema::table('recipes', function (Blueprint $table) {
        $table->dropIndex('recipes_product_id_index');
      });
    } catch (\Exception $e) {
      // Index tidak ada, skip
    }

    try {
      Schema::table('recipe_items', function (Blueprint $table) {
        $table->dropIndex('recipe_items_recipe_id_index');
        $table->dropIndex('recipe_items_ingredient_id_index');
      });
    } catch (\Exception $e) {
      // Index tidak ada, skip
    }

    try {
      Schema::table('sales', function (Blueprint $table) {
        $table->dropIndex('sales_user_id_index');
        $table->dropIndex('sales_sale_date_index');
      });
    } catch (\Exception $e) {
      // Index tidak ada, skip
    }

    try {
      Schema::table('sale_items', function (Blueprint $table) {
        $table->dropIndex('sale_items_sale_id_index');
        $table->dropIndex('sale_items_product_id_index');
      });
    } catch (\Exception $e) {
      // Index tidak ada, skip
    }

    try {
      Schema::table('productions', function (Blueprint $table) {
        $table->dropIndex('productions_product_id_index');
        $table->dropIndex('productions_user_id_index');
        $table->dropIndex('productions_production_date_index');
      });
    } catch (\Exception $e) {
      // Index tidak ada, skip
    }
  }
};
