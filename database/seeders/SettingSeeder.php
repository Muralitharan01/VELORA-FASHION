<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'site_name', 'value' => 'Velora', 'group' => 'general'],
            ['key' => 'site_tagline', 'value' => 'Style Meets Comfort', 'group' => 'general'],
            ['key' => 'site_email', 'value' => 'hello@velora.in', 'group' => 'general'],
            ['key' => 'site_phone', 'value' => '+91 9999999999', 'group' => 'general'],
            ['key' => 'currency', 'value' => 'INR', 'group' => 'general'],
            ['key' => 'currency_symbol', 'value' => '₹', 'group' => 'general'],
            ['key' => 'free_shipping_threshold', 'value' => '499', 'group' => 'shipping'],
            ['key' => 'standard_shipping_charge', 'value' => '49', 'group' => 'shipping'],
            ['key' => 'gst_percentage', 'value' => '5', 'group' => 'tax'],
            ['key' => 'maintenance_mode', 'value' => '0', 'group' => 'general'],
            ['key' => 'instagram_url', 'value' => '', 'group' => 'social'],
            ['key' => 'facebook_url', 'value' => '', 'group' => 'social'],
            ['key' => 'whatsapp_number', 'value' => '', 'group' => 'social'],
        ];

        foreach ($settings as $setting) {
            Setting::firstOrCreate(['key' => $setting['key']], $setting);
        }
    }
}