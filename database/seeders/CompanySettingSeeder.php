<?php

namespace Database\Seeders;

use App\Models\CompanySetting;
use Illuminate\Database\Seeder;

class CompanySettingSeeder extends Seeder
{
    public function run()
    {
        CompanySetting::updateOrCreate(
            ['id' => 1],
            [
                'company_name' => 'Batagor Baber',
                'app_name' => 'BABER APP',
                'address' => 'Bandung, Jawa Barat',
                'logo' => 'assets/logo.png',
                'primary_color' => '#8B4500',
                'default_portion_price' => 10000,
                'footer_text' => 'BABER APP - Sistem Informasi Akuntansi Penjualan Batagor',
            ]
        );
    }
}
