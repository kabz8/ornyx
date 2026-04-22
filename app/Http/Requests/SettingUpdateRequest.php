<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SettingUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'shop_name' => ['required', 'string', 'max:255'],
            'phone_number' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'currency' => ['required', 'string', 'max:20'],
            'default_tax_rate' => ['required', 'numeric', 'min:0'],
            'receipt_footer_text' => ['nullable', 'string', 'max:500'],
            'receipt_marketing_text' => ['nullable', 'string', 'max:500'],
            'till_number' => ['nullable', 'string', 'max:100'],
            'auto_print_receipt' => ['nullable', 'boolean'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ];
    }
}
