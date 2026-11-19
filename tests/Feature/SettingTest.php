<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\CompanySettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_company_settings()
    {
        $this->seed(CompanySettingSeeder::class);
        $this->actingAs(User::factory()->create());

        $response = $this->put(route('settings.update'), [
            'app_name' => 'SIAK Kampus',
            'company_name' => 'PT Nusantara Jaya',
            'address' => 'Jl. Sudirman No. 45',
            'primary_color' => '#198754',
            'footer_text' => 'Praktikum SIA 2026',
        ]);

        $response->assertRedirect(route('settings.edit'));
        $this->assertDatabaseHas('company_settings', [
            'app_name' => 'SIAK Kampus',
            'company_name' => 'PT Nusantara Jaya',
            'primary_color' => '#198754',
        ]);
    }
}
