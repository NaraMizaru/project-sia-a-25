<?php

namespace Tests\Feature;

use App\Models\Sale;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RevenueReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_revenue_report_tabs_render_and_aggregate_correctly()
    {
        $this->actingAs(User::factory()->create());

        Sale::create([
            'sold_at' => Carbon::now(),
            'portions' => 10,
            'price_per_portion' => 10000,
            'total_amount' => 100000,
            'payment_method' => 'tunai',
        ]);

        Sale::create([
            'sold_at' => Carbon::now(),
            'portions' => 5,
            'price_per_portion' => 10000,
            'total_amount' => 50000,
            'payment_method' => 'qris',
        ]);

        foreach (['harian', 'mingguan', 'bulanan'] as $tab) {
            $response = $this->get(route('reports.revenue', ['tab' => $tab]));
            $response->assertStatus(200);
            $response->assertSee('Laporan Pendapatan');
            $response->assertSee('150.000');
            $response->assertSee('100.000');
            $response->assertSee('50.000');
        }
    }
}
