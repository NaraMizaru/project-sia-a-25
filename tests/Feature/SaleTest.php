<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\JournalEntry;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SaleTest extends TestCase
{
    use RefreshDatabase;

    private function createAccounts(): array
    {
        $kas = Account::create(['code' => '101', 'name' => 'Kas', 'type' => 'asset', 'normal_balance' => 'debit']);
        $piutang = Account::create(['code' => '102', 'name' => 'Piutang Usaha', 'type' => 'asset', 'normal_balance' => 'debit']);
        $pendapatan = Account::create(['code' => '401', 'name' => 'Pendapatan Jasa', 'type' => 'revenue', 'normal_balance' => 'credit']);

        return [$kas, $piutang, $pendapatan];
    }

    public function test_admin_can_view_sales_index_and_create_form()
    {
        $this->actingAs(User::factory()->create());
        $this->createAccounts();

        $this->get(route('sales.index'))
            ->assertOk()
            ->assertSee('Transaksi Penjualan');

        $this->get(route('sales.create'))
            ->assertOk()
            ->assertSee('Tambah Transaksi Penjualan');
    }

    public function test_cash_sale_automatically_creates_balanced_journal()
    {
        $this->actingAs(User::factory()->create());
        [$kas, , $pendapatan] = $this->createAccounts();

        $response = $this->post(route('sales.store'), [
            'date' => '2026-12-26',
            'reference' => 'PJ-001',
            'customer_name' => 'Toko Maju',
            'payment_type' => 'cash',
            'debit_account_id' => $kas->id,
            'revenue_account_id' => $pendapatan->id,
            'amount' => 1500000,
            'description' => '',
        ]);

        $response->assertRedirect(route('sales.index'));

        $sale = Sale::firstOrFail();
        $this->assertEquals('PJ-001', $sale->reference);
        $this->assertEquals('Penjualan tunai kepada Toko Maju', $sale->description);

        $entry = JournalEntry::findOrFail($sale->journal_entry_id);
        $this->assertEquals('PJ-001', $entry->reference);
        $this->assertCount(2, $entry->details);
        $this->assertEquals(1500000, (float) $entry->details->sum('debit'));
        $this->assertEquals(1500000, (float) $entry->details->sum('credit'));
    }

    public function test_transfer_sale_and_show_nota_page()
    {
        $this->actingAs(User::factory()->create());
        [, $piutang, $pendapatan] = $this->createAccounts();

        $this->post(route('sales.store'), [
            'date' => '2026-12-26',
            'reference' => 'PJ-002',
            'customer_name' => 'CV Bintang',
            'payment_type' => 'transfer',
            'debit_account_id' => $piutang->id,
            'revenue_account_id' => $pendapatan->id,
            'amount' => 2500000,
            'description' => 'Penjualan transfer produk A',
        ])->assertRedirect(route('sales.index'));

        $sale = Sale::firstOrFail();

        $this->get(route('sales.show', $sale))
            ->assertOk()
            ->assertSee('Nota Penjualan')
            ->assertSee('CV Bintang')
            ->assertSee('Transfer');
    }

    public function test_update_sale_syncs_linked_journal()
    {
        $this->actingAs(User::factory()->create());
        [$kas, $piutang, $pendapatan] = $this->createAccounts();

        $this->post(route('sales.store'), [
            'date' => '2026-12-26',
            'reference' => 'PJ-003',
            'customer_name' => 'Pelanggan Awal',
            'payment_type' => 'cash',
            'debit_account_id' => $kas->id,
            'revenue_account_id' => $pendapatan->id,
            'amount' => 500000,
        ]);

        $sale = Sale::firstOrFail();

        $this->put(route('sales.update', $sale), [
            'date' => '2026-12-27',
            'reference' => 'PJ-003',
            'customer_name' => 'Pelanggan Baru',
            'payment_type' => 'transfer',
            'debit_account_id' => $piutang->id,
            'revenue_account_id' => $pendapatan->id,
            'amount' => 750000,
            'description' => 'Revisi penjualan',
        ])->assertRedirect(route('sales.index'));

        $sale->refresh();
        $entry = $sale->journalEntry()->with('details')->firstOrFail();

        $this->assertEquals('Pelanggan Baru', $sale->customer_name);
        $this->assertEquals('transfer', $sale->payment_type);
        $this->assertEquals('Revisi penjualan', $entry->description);
        $this->assertEquals(750000, (float) $entry->details->sum('debit'));
        $this->assertEquals(750000, (float) $entry->details->sum('credit'));
    }

    public function test_delete_sale_also_deletes_linked_journal()
    {
        $this->actingAs(User::factory()->create());
        [$kas, , $pendapatan] = $this->createAccounts();

        $this->post(route('sales.store'), [
            'date' => '2026-12-26',
            'reference' => 'PJ-004',
            'customer_name' => 'Pelanggan Hapus',
            'payment_type' => 'cash',
            'debit_account_id' => $kas->id,
            'revenue_account_id' => $pendapatan->id,
            'amount' => 300000,
        ]);

        $sale = Sale::firstOrFail();
        $entryId = $sale->journal_entry_id;

        $this->delete(route('sales.destroy', $sale))
            ->assertRedirect(route('sales.index'));

        $this->assertDatabaseMissing('sales', ['id' => $sale->id]);
        $this->assertDatabaseMissing('journal_entries', ['id' => $entryId]);
        $this->assertDatabaseCount('journal_details', 0);
    }

    public function test_duplicate_reference_and_zero_amount_are_rejected()
    {
        $this->actingAs(User::factory()->create());
        [$kas, , $pendapatan] = $this->createAccounts();

        $this->post(route('sales.store'), [
            'date' => '2026-12-26',
            'reference' => 'PJ-DUP',
            'customer_name' => 'A',
            'payment_type' => 'cash',
            'debit_account_id' => $kas->id,
            'revenue_account_id' => $pendapatan->id,
            'amount' => 100000,
        ]);

        $this->post(route('sales.store'), [
            'date' => '2026-12-26',
            'reference' => 'PJ-DUP',
            'customer_name' => 'B',
            'payment_type' => 'cash',
            'debit_account_id' => $kas->id,
            'revenue_account_id' => $pendapatan->id,
            'amount' => 0,
        ])->assertSessionHasErrors(['reference', 'amount']);

        $this->assertDatabaseCount('sales', 1);
    }
}
