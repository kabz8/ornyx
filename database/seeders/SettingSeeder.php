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
            'shop_name' => 'BrewBliss',
            'phone_number' => '254720176247',
            'address' => 'Kahawa Wendani',
            'currency' => 'KES',
            'default_tax_rate' => '0',
            'receipt_footer_text' => 'Thank you for visiting BrewBliss.',
            'receipt_marketing_text' => 'Sip. Smile. Repeat. Your daily brew, perfectly crafted at BrewBliss.',
            'till_number' => '3306381',
            'auto_print_receipt' => '0',
            'logo' => '',
        ];

        foreach ($defaults as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
