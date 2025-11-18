<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use Illuminate\Database\Seeder;

class SystemSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'setting_key' => 'booking_advance_days',
                'setting_value' => '7',
                'setting_type' => 'number',
                'description' => 'Jumlah hari maksimal booking di depan',
            ],
            [
                'setting_key' => 'reminder_hours_before',
                'setting_value' => '24',
                'setting_type' => 'number',
                'description' => 'Jam sebelum konseling untuk reminder',
            ],
            [
                'setting_key' => 'max_booking_per_student',
                'setting_value' => '3',
                'setting_type' => 'number',
                'description' => 'Maksimal booking aktif per siswa',
            ],
            [
                'setting_key' => 'session_duration_minutes',
                'setting_value' => '45',
                'setting_type' => 'number',
                'description' => 'Durasi default sesi konseling',
            ],
            [
                'setting_key' => 'whatsapp_api_key',
                'setting_value' => '',
                'setting_type' => 'string',
                'description' => 'API Key untuk WhatsApp notification',
            ],
        ];

        foreach ($settings as $setting) {
            SystemSetting::create($setting);
        }
    }
}

