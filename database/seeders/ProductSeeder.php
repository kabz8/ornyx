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
            ['Tea & Hot Drinks', 'Kenya Tea (Single)', 80],
            ['Tea & Hot Drinks', 'Kenya Tea (Double)', 100],
            ['Tea & Hot Drinks', 'Hot Chocolate (Single)', 180],
            ['Tea & Hot Drinks', 'Hot Chocolate (Double)', 200],
            ['Tea & Hot Drinks', 'Masala Tea (Single)', 120],
            ['Tea & Hot Drinks', 'Masala Tea (Double)', 150],
            ['Tea & Hot Drinks', 'Hibiscus', 120],
            ['Tea & Hot Drinks', 'Black Tea', 50],
            ['Tea & Hot Drinks', 'English Tea', 100],
            ['Tea & Hot Drinks', 'Special Tea', 150],
            ['Tea & Hot Drinks', 'Cappuccino (Single)', 150],
            ['Tea & Hot Drinks', 'Cappuccino (Double)', 200],
            ['Tea & Hot Drinks', 'Caffe Latte (Single)', 150],
            ['Tea & Hot Drinks', 'Caffe Latte (Double)', 180],
            ['Tea & Hot Drinks', 'Black Coffee (Single)', 30],
            ['Tea & Hot Drinks', 'Black Coffee (Double)', 100],
            ['Tea & Hot Drinks', 'House Coffee', 130],
            ['Tea & Hot Drinks', 'Hot Dawa (Mild)', 150],
            ['Tea & Hot Drinks', 'Hot Dawa (Strong)', 200],

            ['Pastries & Snacks', 'Cinnamon Rolls', 150],
            ['Pastries & Snacks', 'Banana Cake', 150],
            ['Pastries & Snacks', 'Danish Pastry', 150],
            ['Pastries & Snacks', 'Samosa', 40],
            ['Pastries & Snacks', 'Croissants', 150],
            ['Pastries & Snacks', 'Mandazi', 40],
            ['Pastries & Snacks', 'Meat Pie', 150],
            ['Pastries & Snacks', 'Sausage', 60],
            ['Pastries & Snacks', 'Fried Egg', 80],
            ['Pastries & Snacks', 'Spanish Omelette', 100],

            ['Milkshakes', 'Vanilla Shake', 300],
            ['Milkshakes', 'Blueberry Shake', 350],
            ['Milkshakes', 'Oreo Shake', 350],
            ['Milkshakes', 'Chocolate Shake', 300],

            ['Juices', 'Passion Juice (Small)', 70],
            ['Juices', 'Passion Juice (Large)', 140],
            ['Juices', 'Mango Juice (Small)', 70],
            ['Juices', 'Mango Juice (Large)', 140],
            ['Juices', 'Tamarid Juice (Small)', 70],
            ['Juices', 'Tamarid Juice (Large)', 140],
            ['Juices', 'Sugarcane (Small)', 70],
            ['Juices', 'Sugarcane (Large)', 140],
            ['Juices', 'Cocktails (Small)', 70],
            ['Juices', 'Cocktails (Large)', 140],

            ['Smoothies', 'Mango Smoothie', 350],
            ['Smoothies', 'Tropical Smoothie', 350],
            ['Smoothies', 'Banana Smoothie', 350],
            ['Smoothies', 'Avacado Smoothie', 350],

            ['Add-on', 'Extra Syrup Add', 50],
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
                    'description' => $name.' - BrewBliss menu item',
                    'price' => $price,
                    'stock_quantity' => 100,
                    'low_stock_threshold' => 10,
                    'is_active' => true,
                ]
            );
        }
    }
}
