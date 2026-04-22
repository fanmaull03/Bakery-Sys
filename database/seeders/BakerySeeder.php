<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Ingredient;
use App\Models\Product;
use App\Models\Recipe;
use App\Models\RecipeItem;
use App\Models\Role;
use App\Models\User;

class BakerySeeder extends Seeder
{
    public function run(): void
    {
        // Set unlimited execution time untuk seeder
        set_time_limit(0);
        ini_set('memory_limit', '512M');

        // Disable query log untuk performa lebih baik
        DB::connection()->disableQueryLog();

        // Gunakan transaction untuk performa lebih cepat
        DB::beginTransaction();

        try {
            $this->seedData();
            DB::commit();

            $this->command->info('✅ Bakery data seeded successfully!');
            $this->command->info('');
            $this->command->info('📊 Summary:');
            $this->command->info('   • 20+ Ingredients with high stock');
            $this->command->info('   • 12 Products with initial stock');
            $this->command->info('   • 12 Complete recipes');
            $this->command->info('');
            $this->command->info('📧 Login credentials:');
            $this->command->info('   Admin: admin@bakery.com / password');
            $this->command->info('   Staff Produksi: produksi@bakery.com / password');
            $this->command->info('   Kasir: kasir@bakery.com / password');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('❌ Seeding failed: ' . $e->getMessage());
            throw $e;
        }
    }

    private function seedData(): void
    {
        // 1. Create Roles (jika belum ada)
        $adminRole = Role::firstOrCreate(['name' => 'Administrator']);
        $staffProduksiRole = Role::firstOrCreate(['name' => 'Staff Produksi']);
        $kasirRole = Role::firstOrCreate(['name' => 'Kasir']);

        // 2. Create Users
        User::firstOrCreate(
            ['email' => 'admin@bakery.com'],
            [
                'name' => 'Admin Owner',
                'password' => bcrypt('password'),
                'role_id' => $adminRole->id,
            ]
        );

        User::firstOrCreate(
            ['email' => 'produksi@bakery.com'],
            [
                'name' => 'Staff Produksi',
                'password' => bcrypt('password'),
                'role_id' => $staffProduksiRole->id,
            ]
        );

        User::firstOrCreate(
            ['email' => 'kasir@bakery.com'],
            [
                'name' => 'Kasir',
                'password' => bcrypt('password'),
                'role_id' => $kasirRole->id,
            ]
        );

        // 3. Create Ingredients (Bahan Baku) - STOK LEBIH BANYAK
        $this->command->info('🌾 Creating Ingredients...');

        $tepungTerigu = Ingredient::firstOrCreate(
            ['name' => 'Tepung Terigu'],
            [
                'unit' => 'kg',
                'current_stock' => 250,
                'cost_per_unit' => 12000,
                'min_stock_alert' => 50,
            ]
        );

        $tepungKetan = Ingredient::firstOrCreate(
            ['name' => 'Tepung Ketan'],
            [
                'unit' => 'kg',
                'current_stock' => 100,
                'cost_per_unit' => 15000,
                'min_stock_alert' => 20,
            ]
        );

        $gula = Ingredient::firstOrCreate(
            ['name' => 'Gula Pasir'],
            [
                'unit' => 'kg',
                'current_stock' => 150,
                'cost_per_unit' => 15000,
                'min_stock_alert' => 30,
            ]
        );

        $gulaMerah = Ingredient::firstOrCreate(
            ['name' => 'Gula Merah'],
            [
                'unit' => 'kg',
                'current_stock' => 80,
                'cost_per_unit' => 25000,
                'min_stock_alert' => 15,
            ]
        );

        $telur = Ingredient::firstOrCreate(
            ['name' => 'Telur Ayam'],
            [
                'unit' => 'kg',
                'current_stock' => 120,
                'cost_per_unit' => 28000,
                'min_stock_alert' => 25,
            ]
        );

        $mentega = Ingredient::firstOrCreate(
            ['name' => 'Mentega'],
            [
                'unit' => 'kg',
                'current_stock' => 80,
                'cost_per_unit' => 45000,
                'min_stock_alert' => 15,
            ]
        );

        $margarin = Ingredient::firstOrCreate(
            ['name' => 'Margarin'],
            [
                'unit' => 'kg',
                'current_stock' => 100,
                'cost_per_unit' => 35000,
                'min_stock_alert' => 20,
            ]
        );

        $susu = Ingredient::firstOrCreate(
            ['name' => 'Susu Cair'],
            [
                'unit' => 'liter',
                'current_stock' => 150,
                'cost_per_unit' => 18000,
                'min_stock_alert' => 30,
            ]
        );

        $susuBubuk = Ingredient::firstOrCreate(
            ['name' => 'Susu Bubuk'],
            [
                'unit' => 'kg',
                'current_stock' => 60,
                'cost_per_unit' => 85000,
                'min_stock_alert' => 10,
            ]
        );

        $ragi = Ingredient::firstOrCreate(
            ['name' => 'Ragi Instan'],
            [
                'unit' => 'gram',
                'current_stock' => 3000,
                'cost_per_unit' => 50,
                'min_stock_alert' => 500,
            ]
        );

        $garam = Ingredient::firstOrCreate(
            ['name' => 'Garam'],
            [
                'unit' => 'gram',
                'current_stock' => 5000,
                'cost_per_unit' => 10,
                'min_stock_alert' => 1000,
            ]
        );

        $coklat = Ingredient::firstOrCreate(
            ['name' => 'Coklat Blok'],
            [
                'unit' => 'kg',
                'current_stock' => 50,
                'cost_per_unit' => 120000,
                'min_stock_alert' => 10,
            ]
        );

        $coklatBubuk = Ingredient::firstOrCreate(
            ['name' => 'Coklat Bubuk'],
            [
                'unit' => 'kg',
                'current_stock' => 40,
                'cost_per_unit' => 95000,
                'min_stock_alert' => 8,
            ]
        );

        $keju = Ingredient::firstOrCreate(
            ['name' => 'Keju Cheddar Parut'],
            [
                'unit' => 'kg',
                'current_stock' => 35,
                'cost_per_unit' => 150000,
                'min_stock_alert' => 7,
            ]
        );

        $kacangTanah = Ingredient::firstOrCreate(
            ['name' => 'Kacang Tanah Kupas'],
            [
                'unit' => 'kg',
                'current_stock' => 60,
                'cost_per_unit' => 45000,
                'min_stock_alert' => 12,
            ]
        );

        $kelapa = Ingredient::firstOrCreate(
            ['name' => 'Kelapa Parut'],
            [
                'unit' => 'kg',
                'current_stock' => 70,
                'cost_per_unit' => 35000,
                'min_stock_alert' => 15,
            ]
        );

        $vanili = Ingredient::firstOrCreate(
            ['name' => 'Vanili Bubuk'],
            [
                'unit' => 'gram',
                'current_stock' => 1000,
                'cost_per_unit' => 150,
                'min_stock_alert' => 200,
            ]
        );

        $bakingPowder = Ingredient::firstOrCreate(
            ['name' => 'Baking Powder'],
            [
                'unit' => 'gram',
                'current_stock' => 2000,
                'cost_per_unit' => 80,
                'min_stock_alert' => 400,
            ]
        );

        $sodaKue = Ingredient::firstOrCreate(
            ['name' => 'Soda Kue'],
            [
                'unit' => 'gram',
                'current_stock' => 2000,
                'cost_per_unit' => 50,
                'min_stock_alert' => 400,
            ]
        );

        $selaiStroberi = Ingredient::firstOrCreate(
            ['name' => 'Selai Stroberi'],
            [
                'unit' => 'kg',
                'current_stock' => 45,
                'cost_per_unit' => 75000,
                'min_stock_alert' => 10,
            ]
        );

        $selaiNanas = Ingredient::firstOrCreate(
            ['name' => 'Selai Nanas'],
            [
                'unit' => 'kg',
                'current_stock' => 40,
                'cost_per_unit' => 70000,
                'min_stock_alert' => 10,
            ]
        );

        // 4. Create Products dengan Stok Awal
        $this->command->info('🍞 Creating Products...');

        $rotiTawar = Product::firstOrCreate(
            ['sku' => 'PRD-001'],
            [
                'name' => 'Roti Tawar Premium',
                'price' => 25000,
                'stock' => 50,
                'expiry_period_days' => 3,
            ]
        );

        $rotiManisCoklat = Product::firstOrCreate(
            ['sku' => 'PRD-002'],
            [
                'name' => 'Roti Manis Coklat',
                'price' => 15000,
                'stock' => 75,
                'expiry_period_days' => 2,
            ]
        );

        $rotiManisKeju = Product::firstOrCreate(
            ['sku' => 'PRD-003'],
            [
                'name' => 'Roti Manis Keju',
                'price' => 18000,
                'stock' => 60,
                'expiry_period_days' => 2,
            ]
        );

        $rotiKelapa = Product::firstOrCreate(
            ['sku' => 'PRD-004'],
            [
                'name' => 'Roti Kelapa',
                'price' => 12000,
                'stock' => 80,
                'expiry_period_days' => 2,
            ]
        );

        $croissant = Product::firstOrCreate(
            ['sku' => 'PRD-005'],
            [
                'name' => 'Croissant Original',
                'price' => 20000,
                'stock' => 45,
                'expiry_period_days' => 1,
            ]
        );

        $donatCoklat = Product::firstOrCreate(
            ['sku' => 'PRD-006'],
            [
                'name' => 'Donat Coklat',
                'price' => 10000,
                'stock' => 100,
                'expiry_period_days' => 1,
            ]
        );

        $donatStroberi = Product::firstOrCreate(
            ['sku' => 'PRD-007'],
            [
                'name' => 'Donat Stroberi',
                'price' => 10000,
                'stock' => 95,
                'expiry_period_days' => 1,
            ]
        );

        $kueKering = Product::firstOrCreate(
            ['sku' => 'PRD-008'],
            [
                'name' => 'Kue Kering Kacang',
                'price' => 35000,
                'stock' => 40,
                'expiry_period_days' => 14,
            ]
        );

        $brownies = Product::firstOrCreate(
            ['sku' => 'PRD-009'],
            [
                'name' => 'Brownies Coklat',
                'price' => 45000,
                'stock' => 30,
                'expiry_period_days' => 3,
            ]
        );

        $kueNastar = Product::firstOrCreate(
            ['sku' => 'PRD-010'],
            [
                'name' => 'Kue Nastar Premium',
                'price' => 50000,
                'stock' => 35,
                'expiry_period_days' => 21,
            ]
        );

        $boluKukus = Product::firstOrCreate(
            ['sku' => 'PRD-011'],
            [
                'name' => 'Bolu Kukus Pandan',
                'price' => 28000,
                'stock' => 40,
                'expiry_period_days' => 2,
            ]
        );

        $risoles = Product::firstOrCreate(
            ['sku' => 'PRD-012'],
            [
                'name' => 'Risoles Ragout',
                'price' => 15000,
                'stock' => 55,
                'expiry_period_days' => 1,
            ]
        );

        // 5. Create Recipes & Recipe Items
        $this->command->info('📝 Creating Recipes...');

        // Resep Roti Tawar Premium (yield: 10 pcs)
        $resepRotiTawar = Recipe::firstOrCreate(
            ['product_id' => $rotiTawar->id],
            [
                'name' => 'Resep Roti Tawar Premium',
                'yield_qty' => 10,
                'instructions' => '1. Campur tepung terigu, ragi, gula, dan garam. 2. Tambahkan telur dan susu cair. 3. Uleni hingga kalis elastis. 4. Tambahkan mentega, uleni lagi. 5. Istirahatkan 1 jam hingga mengembang 2x lipat. 6. Bentuk dan masukkan loyang. 7. Panggang 180°C selama 35 menit.',
            ]
        );

        RecipeItem::firstOrCreate(['recipe_id' => $resepRotiTawar->id, 'ingredient_id' => $tepungTerigu->id], ['quantity' => 2]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepRotiTawar->id, 'ingredient_id' => $gula->id], ['quantity' => 0.3]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepRotiTawar->id, 'ingredient_id' => $telur->id], ['quantity' => 0.5]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepRotiTawar->id, 'ingredient_id' => $mentega->id], ['quantity' => 0.4]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepRotiTawar->id, 'ingredient_id' => $susu->id], ['quantity' => 1]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepRotiTawar->id, 'ingredient_id' => $ragi->id], ['quantity' => 20]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepRotiTawar->id, 'ingredient_id' => $garam->id], ['quantity' => 10]);

        // Resep Roti Manis Coklat (yield: 15 pcs)
        $resepRotiManisCoklat = Recipe::firstOrCreate(
            ['product_id' => $rotiManisCoklat->id],
            [
                'name' => 'Resep Roti Manis Coklat',
                'yield_qty' => 15,
                'instructions' => '1. Campur tepung, gula, ragi. 2. Tambahkan telur, susu, mentega. 3. Uleni hingga kalis. 4. Fermentasi 45 menit. 5. Bentuk bulat, isi coklat. 6. Panggang 170°C 20 menit.',
            ]
        );

        RecipeItem::firstOrCreate(['recipe_id' => $resepRotiManisCoklat->id, 'ingredient_id' => $tepungTerigu->id], ['quantity' => 1.5]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepRotiManisCoklat->id, 'ingredient_id' => $gula->id], ['quantity' => 0.4]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepRotiManisCoklat->id, 'ingredient_id' => $telur->id], ['quantity' => 0.3]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepRotiManisCoklat->id, 'ingredient_id' => $mentega->id], ['quantity' => 0.25]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepRotiManisCoklat->id, 'ingredient_id' => $susu->id], ['quantity' => 0.5]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepRotiManisCoklat->id, 'ingredient_id' => $ragi->id], ['quantity' => 15]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepRotiManisCoklat->id, 'ingredient_id' => $coklat->id], ['quantity' => 0.3]);

        // Resep Roti Manis Keju (yield: 15 pcs)
        $resepRotiManisKeju = Recipe::firstOrCreate(
            ['product_id' => $rotiManisKeju->id],
            [
                'name' => 'Resep Roti Manis Keju',
                'yield_qty' => 15,
                'instructions' => '1. Sama seperti roti manis coklat, tapi menggunakan keju parut sebagai topping. 2. Taburi keju di atas adonan sebelum dipanggang.',
            ]
        );

        RecipeItem::firstOrCreate(['recipe_id' => $resepRotiManisKeju->id, 'ingredient_id' => $tepungTerigu->id], ['quantity' => 1.5]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepRotiManisKeju->id, 'ingredient_id' => $gula->id], ['quantity' => 0.35]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepRotiManisKeju->id, 'ingredient_id' => $telur->id], ['quantity' => 0.3]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepRotiManisKeju->id, 'ingredient_id' => $mentega->id], ['quantity' => 0.25]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepRotiManisKeju->id, 'ingredient_id' => $susu->id], ['quantity' => 0.5]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepRotiManisKeju->id, 'ingredient_id' => $ragi->id], ['quantity' => 15]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepRotiManisKeju->id, 'ingredient_id' => $keju->id], ['quantity' => 0.4]);

        // Resep Roti Kelapa (yield: 20 pcs)
        $resepRotiKelapa = Recipe::firstOrCreate(
            ['product_id' => $rotiKelapa->id],
            [
                'name' => 'Resep Roti Kelapa',
                'yield_qty' => 20,
                'instructions' => '1. Campur kelapa parut dengan gula merah. 2. Buat adonan roti manis biasa. 3. Isi dengan kelapa, bentuk. 4. Panggang hingga matang.',
            ]
        );

        RecipeItem::firstOrCreate(['recipe_id' => $resepRotiKelapa->id, 'ingredient_id' => $tepungTerigu->id], ['quantity' => 1.2]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepRotiKelapa->id, 'ingredient_id' => $gula->id], ['quantity' => 0.2]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepRotiKelapa->id, 'ingredient_id' => $telur->id], ['quantity' => 0.25]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepRotiKelapa->id, 'ingredient_id' => $margarin->id], ['quantity' => 0.2]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepRotiKelapa->id, 'ingredient_id' => $susu->id], ['quantity' => 0.4]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepRotiKelapa->id, 'ingredient_id' => $ragi->id], ['quantity' => 12]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepRotiKelapa->id, 'ingredient_id' => $kelapa->id], ['quantity' => 0.5]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepRotiKelapa->id, 'ingredient_id' => $gulaMerah->id], ['quantity' => 0.3]);

        // Resep Croissant (yield: 12 pcs)
        $resepCroissant = Recipe::firstOrCreate(
            ['product_id' => $croissant->id],
            [
                'name' => 'Resep Croissant Original',
                'yield_qty' => 12,
                'instructions' => '1. Buat adonan dasar dengan tepung, ragi, gula. 2. Lipat dengan mentega (laminating). 3. Istirahatkan di kulkas. 4. Bentuk segitiga dan gulung. 5. Panggang 200°C 18 menit.',
            ]
        );

        RecipeItem::firstOrCreate(['recipe_id' => $resepCroissant->id, 'ingredient_id' => $tepungTerigu->id], ['quantity' => 1.8]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepCroissant->id, 'ingredient_id' => $gula->id], ['quantity' => 0.25]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepCroissant->id, 'ingredient_id' => $mentega->id], ['quantity' => 0.8]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepCroissant->id, 'ingredient_id' => $susu->id], ['quantity' => 0.6]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepCroissant->id, 'ingredient_id' => $ragi->id], ['quantity' => 18]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepCroissant->id, 'ingredient_id' => $garam->id], ['quantity' => 12]);

        // Resep Donat Coklat (yield: 25 pcs)
        $resepDonatCoklat = Recipe::firstOrCreate(
            ['product_id' => $donatCoklat->id],
            [
                'name' => 'Resep Donat Coklat',
                'yield_qty' => 25,
                'instructions' => '1. Buat adonan donat dengan tepung, ragi, telur, gula, susu. 2. Fermentasi 30 menit. 3. Bentuk donat, goreng. 4. Celup ke coklat leleh.',
            ]
        );

        RecipeItem::firstOrCreate(['recipe_id' => $resepDonatCoklat->id, 'ingredient_id' => $tepungTerigu->id], ['quantity' => 2]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepDonatCoklat->id, 'ingredient_id' => $gula->id], ['quantity' => 0.4]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepDonatCoklat->id, 'ingredient_id' => $telur->id], ['quantity' => 0.4]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepDonatCoklat->id, 'ingredient_id' => $margarin->id], ['quantity' => 0.3]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepDonatCoklat->id, 'ingredient_id' => $susu->id], ['quantity' => 0.6]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepDonatCoklat->id, 'ingredient_id' => $ragi->id], ['quantity' => 20]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepDonatCoklat->id, 'ingredient_id' => $coklat->id], ['quantity' => 0.5]);

        // Resep Donat Stroberi (yield: 25 pcs)
        $resepDonatStroberi = Recipe::firstOrCreate(
            ['product_id' => $donatStroberi->id],
            [
                'name' => 'Resep Donat Stroberi',
                'yield_qty' => 25,
                'instructions' => '1. Sama seperti donat coklat. 2. Topping menggunakan selai stroberi.',
            ]
        );

        RecipeItem::firstOrCreate(['recipe_id' => $resepDonatStroberi->id, 'ingredient_id' => $tepungTerigu->id], ['quantity' => 2]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepDonatStroberi->id, 'ingredient_id' => $gula->id], ['quantity' => 0.4]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepDonatStroberi->id, 'ingredient_id' => $telur->id], ['quantity' => 0.4]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepDonatStroberi->id, 'ingredient_id' => $margarin->id], ['quantity' => 0.3]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepDonatStroberi->id, 'ingredient_id' => $susu->id], ['quantity' => 0.6]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepDonatStroberi->id, 'ingredient_id' => $ragi->id], ['quantity' => 20]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepDonatStroberi->id, 'ingredient_id' => $selaiStroberi->id], ['quantity' => 0.4]);

        // Resep Kue Kering Kacang (yield: 50 pcs)
        $resepKueKering = Recipe::firstOrCreate(
            ['product_id' => $kueKering->id],
            [
                'name' => 'Resep Kue Kering Kacang',
                'yield_qty' => 50,
                'instructions' => '1. Sangrai kacang, haluskan. 2. Campur dengan tepung, mentega, gula. 3. Bentuk, panggang 150°C 25 menit.',
            ]
        );

        RecipeItem::firstOrCreate(['recipe_id' => $resepKueKering->id, 'ingredient_id' => $tepungTerigu->id], ['quantity' => 1.5]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepKueKering->id, 'ingredient_id' => $gula->id], ['quantity' => 0.8]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepKueKering->id, 'ingredient_id' => $mentega->id], ['quantity' => 0.6]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepKueKering->id, 'ingredient_id' => $kacangTanah->id], ['quantity' => 0.5]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepKueKering->id, 'ingredient_id' => $telur->id], ['quantity' => 0.2]);

        // Resep Brownies Coklat (yield: 16 potong)
        $resepBrownies = Recipe::firstOrCreate(
            ['product_id' => $brownies->id],
            [
                'name' => 'Resep Brownies Coklat',
                'yield_qty' => 16,
                'instructions' => '1. Lelehkan coklat dan mentega. 2. Kocok telur dengan gula. 3. Campur semua, masukkan loyang. 4. Kukus 40 menit.',
            ]
        );

        RecipeItem::firstOrCreate(['recipe_id' => $resepBrownies->id, 'ingredient_id' => $tepungTerigu->id], ['quantity' => 0.5]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepBrownies->id, 'ingredient_id' => $gula->id], ['quantity' => 0.6]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepBrownies->id, 'ingredient_id' => $telur->id], ['quantity' => 0.8]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepBrownies->id, 'ingredient_id' => $mentega->id], ['quantity' => 0.5]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepBrownies->id, 'ingredient_id' => $coklat->id], ['quantity' => 0.6]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepBrownies->id, 'ingredient_id' => $coklatBubuk->id], ['quantity' => 0.2]);

        // Resep Kue Nastar (yield: 60 pcs)
        $resepNastar = Recipe::firstOrCreate(
            ['product_id' => $kueNastar->id],
            [
                'name' => 'Resep Kue Nastar Premium',
                'yield_qty' => 60,
                'instructions' => '1. Kocok mentega dan gula. 2. Campur tepung. 3. Bentuk bulat, isi selai nanas. 4. Panggang 160°C 30 menit.',
            ]
        );

        RecipeItem::firstOrCreate(['recipe_id' => $resepNastar->id, 'ingredient_id' => $tepungTerigu->id], ['quantity' => 2]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepNastar->id, 'ingredient_id' => $gula->id], ['quantity' => 0.5]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepNastar->id, 'ingredient_id' => $mentega->id], ['quantity' => 1]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepNastar->id, 'ingredient_id' => $telur->id], ['quantity' => 0.3]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepNastar->id, 'ingredient_id' => $susuBubuk->id], ['quantity' => 0.2]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepNastar->id, 'ingredient_id' => $selaiNanas->id], ['quantity' => 0.8]);

        // Resep Bolu Kukus Pandan (yield: 20 potong)
        $resepBoluKukus = Recipe::firstOrCreate(
            ['product_id' => $boluKukus->id],
            [
                'name' => 'Resep Bolu Kukus Pandan',
                'yield_qty' => 20,
                'instructions' => '1. Kocok telur dan gula hingga mengembang. 2. Masukkan tepung, baking powder. 3. Beri pewarna pandan. 4. Kukus 15 menit.',
            ]
        );

        RecipeItem::firstOrCreate(['recipe_id' => $resepBoluKukus->id, 'ingredient_id' => $tepungTerigu->id], ['quantity' => 1]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepBoluKukus->id, 'ingredient_id' => $gula->id], ['quantity' => 0.6]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepBoluKukus->id, 'ingredient_id' => $telur->id], ['quantity' => 0.6]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepBoluKukus->id, 'ingredient_id' => $margarin->id], ['quantity' => 0.2]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepBoluKukus->id, 'ingredient_id' => $susu->id], ['quantity' => 0.3]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepBoluKukus->id, 'ingredient_id' => $bakingPowder->id], ['quantity' => 20]);

        // Resep Risoles Ragout (yield: 30 pcs)
        $resepRisoles = Recipe::firstOrCreate(
            ['product_id' => $risoles->id],
            [
                'name' => 'Resep Risoles Ragout',
                'yield_qty' => 30,
                'instructions' => '1. Buat kulit risoles dari tepung, telur, susu. 2. Buat isian ragout. 3. Bungkus, celup telur dan tepung roti. 4. Goreng.',
            ]
        );

        RecipeItem::firstOrCreate(['recipe_id' => $resepRisoles->id, 'ingredient_id' => $tepungTerigu->id], ['quantity' => 1.2]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepRisoles->id, 'ingredient_id' => $telur->id], ['quantity' => 0.8]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepRisoles->id, 'ingredient_id' => $susu->id], ['quantity' => 1]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepRisoles->id, 'ingredient_id' => $margarin->id], ['quantity' => 0.3]);
        RecipeItem::firstOrCreate(['recipe_id' => $resepRisoles->id, 'ingredient_id' => $garam->id], ['quantity' => 15]);
    }
}
