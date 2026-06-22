<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = [
            "Men's Fragrances",
            "Women's Fragrances",
            'Unisex Scents',
            'Gift Sets',
            'Body Mists & Lotions',
            'Travel & Miniatures',
        ];

        foreach ($categories as $name) {
            Category::updateOrCreate(['slug' => Str::slug($name)], [
                'name' => $name,
                'is_active' => true,
            ]);
        }
    }
}
