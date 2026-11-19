<?php

namespace Database\Seeders;

use App\Models\CompanySetting;
use Illuminate\Database\Seeder;

class CompanySettingSeeder extends Seeder
{
    public function run()
    {
        if (CompanySetting::count() === 0) {
            CompanySetting::create([
                'company_name' => 'PT Maju Sejahtera',
                'app_name' => 'SIAK',
                'address' => 'Jl. Merdeka No. 123, Jakarta',
                'logo' => null,
                'primary_color' => '#0d6efd',
                'footer_text' => 'SIAK - Sistem Informasi Akuntansi Keuangan | Template Pembelajaran Laravel',
            ]);
        }
    }
}
