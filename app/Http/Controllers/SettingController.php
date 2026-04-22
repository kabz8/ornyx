<?php

namespace App\Http\Controllers;

use App\Http\Requests\SettingUpdateRequest;
use App\Models\Setting;

class SettingController extends Controller
{
    public function edit()
    {
        $keys = ['shop_name', 'phone_number', 'address', 'tagline', 'currency', 'default_tax_rate', 'receipt_footer_text', 'receipt_marketing_text', 'till_number', 'logo', 'auto_print_receipt'];
        $settings = Setting::whereIn('key', $keys)->pluck('value', 'key');
        return view('settings.edit', compact('settings'));
    }

    public function update(SettingUpdateRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }
        $data['auto_print_receipt'] = $request->boolean('auto_print_receipt') ? '1' : '0';

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => (string) $value]);
        }

        return back()->with('success', 'Settings saved.');
    }
}
