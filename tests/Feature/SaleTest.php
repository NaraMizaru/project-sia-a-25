<?php

namespace Tests\Feature;

use App\Models\JournalEntry;
use App\Models\Sale;
use App\Models\User;
use Database\Seeders\AccountSeeder;
use Database\Seeders\CompanySettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SaleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CompanySettingSeeder::class);
        $this->seed(AccountSeeder::class);
    }

    public function test_recording_sale_creates_sale_and_balanced_journal()
    {
        $this->actingAs(User::factory()->create());

        $response = $this->post(route('sales.store'), [
            'portions' => 3,
            'payment_method' => 'qris',
        ]);

        $response->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('sales', [
            'portions' => 3,
            'total_amount' => 30000,
            'payment_method' => 'qris',
        ]);

        $sale = Sale::first();
        $entry = JournalEntry::with('details.account')->find($sale->journal_entry_id);

        $this->assertNotNull($entry);
        $this->assertTrue($entry->isBalanced());
        $this->assertEquals(30000, $entry->totalDebit());
        $this->assertEquals(30000, $entry->totalCredit());
    }

    public function test_sale_requires_at_least_one_portion_and_valid_method()
    {
        $this->actingAs(User::factory()->create());

        $response = $this->post(route('sales.store'), [
            'portions' => 0,
            'payment_method' => 'transfer',
        ]);

        $response->assertSessionHasErrors(['portions', 'payment_method']);
        $this->assertDatabaseCount('sales', 0);
    }
}
