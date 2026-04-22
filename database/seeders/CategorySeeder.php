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
        $categories = ['Tea & Hot Drinks', 'Pastries & Snacks', 'Milkshakes', 'Juices', 'Smoothies', 'Add-on'];
        foreach ($categories as $name) {
            Category::updateOrCreate(['slug' => Str::slug($name)], [
                'name' => $name,
                'is_active' => true,
            ]);
        }
    }
}
