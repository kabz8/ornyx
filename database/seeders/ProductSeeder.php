<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $items = [
            ["Men's Fragrances", 'Sauvage EDP 100ml', 9500],
            ["Men's Fragrances", 'Bleu de Chanel EDP 100ml', 12000],
            ["Men's Fragrances", 'Acqua di Gio Profumo 75ml', 8500],
            ["Men's Fragrances", 'One Million EDT 100ml', 7800],
            ["Men's Fragrances", 'Versace Eros EDT 100ml', 7200],
            ["Men's Fragrances", 'Armani Code EDT 75ml', 6500],
            ["Men's Fragrances", 'Mont Blanc Legend EDT 100ml', 5800],
            ["Men's Fragrances", 'CK One EDT 100ml', 4200],

            ["Women's Fragrances", 'Black Opium EDP 90ml', 9800],
            ["Women's Fragrances", 'Good Girl EDP 80ml', 9200],
            ["Women's Fragrances", 'Chanel No. 5 EDP 100ml', 14500],
            ["Women's Fragrances", 'La Vie Est Belle EDP 75ml', 8900],
            ["Women's Fragrances", 'Miss Dior EDP 100ml', 10500],
            ["Women's Fragrances", 'Flowerbomb EDP 100ml', 11200],
            ["Women's Fragrances", 'Scandal EDP 80ml', 8600],
            ["Women's Fragrances", 'Light Blue EDT 100ml', 6200],

            ['Unisex Scents', 'CK One EDT 200ml', 5500],
            ['Unisex Scents', 'Tom Ford Oud Wood 50ml', 18500],
            ['Unisex Scents', 'Le Labo Santal 33 50ml', 16800],
            ['Unisex Scents', 'Maison Margiela Replica 100ml', 9800],
            ['Unisex Scents', 'Jo Malone Wood Sage 100ml', 8900],

            ['Gift Sets', 'Sauvage Gift Set (100ml + 10ml)', 11500],
            ['Gift Sets', 'Black Opium Gift Set', 12500],
            ['Gift Sets', 'Good Girl Gift Set', 11800],
            ['Gift Sets', 'Miss Dior Gift Set', 13200],
            ['Gift Sets', 'CK One Duo Set', 6800],

            ['Body Mists & Lotions', 'Victoria Secret Body Mist 250ml', 2800],
            ['Body Mists & Lotions', 'Bath & Body Works Mist 236ml', 2400],
            ['Body Mists & Lotions', 'Dior J\'adore Body Lotion 200ml', 4500],
            ['Body Mists & Lotions', 'Chanel Coco Body Lotion 200ml', 5200],
            ['Body Mists & Lotions', 'Nivea Body Lotion 400ml', 1200],

            ['Travel & Miniatures', 'Sample Vial 5ml', 600],
            ['Travel & Miniatures', 'Roll-On 10ml', 950],
            ['Travel & Miniatures', 'Travel Spray 30ml', 3200],
            ['Travel & Miniatures', 'Miniature Set (5 x 5ml)', 2800],
            ['Travel & Miniatures', 'Atomizer Refill 10ml', 500],
        ];

        foreach ($items as [$categoryName, $name, $price]) {
            $category = Category::where('name', $categoryName)->first();
            if (!$category) {
                continue;
            }

            Product::updateOrCreate(
                ['name' => $name],
                [
                    'category_id' => $category->id,
                    'sku' => null,
                    'description' => $name.' - Ornyx Perfumes collection',
                    'price' => $price,
                    'stock_quantity' => 25,
                    'low_stock_threshold' => 5,
                    'is_active' => true,
                ]
            );
        }
    }
}
