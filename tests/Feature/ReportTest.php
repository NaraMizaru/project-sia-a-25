<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\CompanySettingSeeder;
use Database\Seeders\OrderSeeder;
use Database\Seeders\PaymentSeeder;
use Database\Seeders\ShipmentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_and_report_render_seeded_totals()
    {
        $this->seed([
            CompanySettingSeeder::class,
            OrderSeeder::class,
            PaymentSeeder::class,
            ShipmentSeeder::class,
        ]);

        $this->actingAs(User::factory()->create());

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('totalPesanan', 4)
            ->assertViewHas('totalPembayaranMasuk', 8750000.0)
            ->assertViewHas('dalamPengiriman', 1)
            ->assertViewHas('pesananSelesai', 1);

        $this->get(route('reports.index'))
            ->assertOk()
            ->assertViewHas('totalOrders', 4)
            ->assertViewHas('totalOrderAmount', 9850000.0)
            ->assertViewHas('totalVerifiedPayments', 8750000.0)
            ->assertViewHas('totalDelivered', 1);
    }
}
