<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $defaults = [
            'shop_name' => 'Ornyx Perfumes',
            'phone_number' => '254720176247',
            'address' => 'Gikambura, Kikuyu along Dagoretti Road near Jaza Supermarket',
            'tagline' => 'Cosmetics shop — exquisite fragrances for every occasion.',
            'currency' => 'KES',
            'default_tax_rate' => '0',
            'receipt_footer_text' => 'Thank you for visiting Ornyx Perfumes.',
            'receipt_marketing_text' => 'Thank you for partnering with Ornyx Perfumes to make you smell exquisite.',
            'till_number' => '3306381',
            'auto_print_receipt' => '0',
            'logo' => '',
        ];

        foreach ($defaults as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
