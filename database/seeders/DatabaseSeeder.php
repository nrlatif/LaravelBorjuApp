<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\ItemVariation;
use App\Models\MenuItem;
use App\Models\RestaurantTable;
use App\Models\User;
use App\Models\VariationOption;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        User::factory()->create([
            'name' => 'Admin Borju',
            'email' => 'admin@borju.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Restaurant Tables
        $tables = [
            ['number' => 1, 'name' => 'Meja 1'],
            ['number' => 2, 'name' => 'Meja 2'],
            ['number' => 3, 'name' => 'Meja 3'],
            ['number' => 4, 'name' => 'Meja 4'],
            ['number' => 5, 'name' => 'Meja 5'],
            ['number' => 6, 'name' => 'Meja VIP 1'],
            ['number' => 7, 'name' => 'Meja VIP 2'],
        ];

        foreach ($tables as $tableData) {
            RestaurantTable::create($tableData);
        }

        // Categories
        $makanan = Category::create(['name' => 'Makanan', 'sort_order' => 1]);
        $minuman = Category::create(['name' => 'Minuman', 'sort_order' => 2]);
        $cemilan = Category::create(['name' => 'Cemilan', 'sort_order' => 3]);

        // Menu Items — Makanan
        $sambelItems = [
            ['name' => 'Nasi + Sambel Borju Original', 'description' => 'Nasi putih dengan sambel borju khas racikan keluarga, disajikan dengan lalapan segar.', 'price' => 15000],
            ['name' => 'Nasi + Sambel Terasi', 'description' => 'Sambel terasi bakar dengan aroma khas, pedas gurih menggugah selera.', 'price' => 15000],
            ['name' => 'Nasi + Sambel Hijau', 'description' => 'Sambel hijau segar dari cabai hijau pilihan, cocok untuk yang suka pedas segar.', 'price' => 15000],
            ['name' => 'Ayam Goreng Sambel', 'description' => 'Ayam goreng crispy dengan sambel borju pilihan, disajikan dengan nasi dan lalapan.', 'price' => 22000],
            ['name' => 'Ikan Goreng Sambel', 'description' => 'Ikan goreng renyah dengan sambel pilihan, lengkap dengan nasi dan lalapan.', 'price' => 25000],
            ['name' => 'Tempe Tahu Sambel', 'description' => 'Tempe dan tahu goreng garing dengan sambel borju, pilihan vegetarian yang lezat.', 'price' => 12000],
        ];

        foreach ($sambelItems as $i => $item) {
            $menuItem = MenuItem::create(array_merge($item, [
                'category_id' => $makanan->id,
                'sort_order' => $i + 1,
            ]));

            // Add level pedas variation
            $levelPedas = ItemVariation::create([
                'menu_item_id' => $menuItem->id,
                'name' => 'Level Pedas',
                'type' => 'radio',
                'is_required' => true,
                'sort_order' => 1,
            ]);

            VariationOption::insert([
                ['item_variation_id' => $levelPedas->id, 'label' => 'Tidak Pedas', 'price_addition' => 0, 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
                ['item_variation_id' => $levelPedas->id, 'label' => 'Pedas Level 1', 'price_addition' => 0, 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
                ['item_variation_id' => $levelPedas->id, 'label' => 'Pedas Level 2', 'price_addition' => 0, 'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
                ['item_variation_id' => $levelPedas->id, 'label' => 'Pedas Gila!', 'price_addition' => 0, 'sort_order' => 4, 'created_at' => now(), 'updated_at' => now()],
            ]);

            // Add lauk tambahan for certain items
            if (in_array($item['name'], ['Nasi + Sambel Borju Original', 'Nasi + Sambel Terasi', 'Nasi + Sambel Hijau'])) {
                $laukTambahan = ItemVariation::create([
                    'menu_item_id' => $menuItem->id,
                    'name' => 'Lauk Tambahan',
                    'type' => 'checkbox',
                    'is_required' => false,
                    'sort_order' => 2,
                ]);

                VariationOption::insert([
                    ['item_variation_id' => $laukTambahan->id, 'label' => 'Telur Goreng', 'price_addition' => 4000, 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
                    ['item_variation_id' => $laukTambahan->id, 'label' => 'Tempe', 'price_addition' => 3000, 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
                    ['item_variation_id' => $laukTambahan->id, 'label' => 'Tahu', 'price_addition' => 3000, 'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
                    ['item_variation_id' => $laukTambahan->id, 'label' => 'Ayam Goreng', 'price_addition' => 10000, 'sort_order' => 4, 'created_at' => now(), 'updated_at' => now()],
                ]);
            }
        }

        // Menu Items — Minuman
        $minumanItems = [
            ['name' => 'Es Teh Manis', 'price' => 5000],
            ['name' => 'Teh Manis Hangat', 'price' => 4000],
            ['name' => 'Es Jeruk', 'price' => 7000],
            ['name' => 'Es Lemon Tea', 'price' => 8000],
            ['name' => 'Air Mineral', 'price' => 3000],
            ['name' => 'Es Kelapa Muda', 'price' => 12000],
        ];

        foreach ($minumanItems as $i => $item) {
            $menuItem = MenuItem::create([
                'category_id' => $minuman->id,
                'name' => $item['name'],
                'description' => null,
                'price' => $item['price'],
                'sort_order' => $i + 1,
            ]);

            // Gula variation for drinks
            $gulaVar = ItemVariation::create([
                'menu_item_id' => $menuItem->id,
                'name' => 'Tingkat Kemanisan',
                'type' => 'radio',
                'is_required' => false,
                'sort_order' => 1,
            ]);

            VariationOption::insert([
                ['item_variation_id' => $gulaVar->id, 'label' => 'Normal', 'price_addition' => 0, 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
                ['item_variation_id' => $gulaVar->id, 'label' => 'Kurang Manis', 'price_addition' => 0, 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
                ['item_variation_id' => $gulaVar->id, 'label' => 'Tidak Manis', 'price_addition' => 0, 'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        // Menu Items — Cemilan
        $cemilanItems = [
            ['name' => 'Kerupuk Sambel', 'price' => 5000],
            ['name' => 'Gorengan Mix (3 pcs)', 'price' => 6000],
            ['name' => 'Pisang Goreng', 'price' => 7000],
        ];

        foreach ($cemilanItems as $i => $item) {
            MenuItem::create([
                'category_id' => $cemilan->id,
                'name' => $item['name'],
                'description' => null,
                'price' => $item['price'],
                'sort_order' => $i + 1,
            ]);
        }
    }
}
