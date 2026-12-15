<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\JournalEntry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JournalTest extends TestCase
{
    use RefreshDatabase;

    private function createAccounts(): array
    {
        $kas = Account::create(['code' => '111', 'name' => 'Kas', 'type' => 'asset', 'normal_balance' => 'debit']);
        $pendapatan = Account::create(['code' => '411', 'name' => 'Pendapatan Penjualan', 'type' => 'revenue', 'normal_balance' => 'credit']);

        return [$kas, $pendapatan];
    }

    public function test_admin_can_create_balanced_journal()
    {
        $this->actingAs(User::factory()->create());
        [$kas, $pendapatan] = $this->createAccounts();

        $response = $this->post(route('journals.store'), [
            'date' => '2026-10-31',
            'reference' => 'JU-010',
            'description' => 'Penjualan Batagor',
            'details' => [
                ['account_id' => $kas->id, 'debit' => 150000, 'credit' => 0],
                ['account_id' => $pendapatan->id, 'debit' => 0, 'credit' => 150000],
            ],
        ]);

        $response->assertRedirect(route('journals.index'));
        $this->assertDatabaseHas('journal_entries', ['reference' => 'JU-010']);
        $this->assertCount(2, JournalEntry::first()->details);
    }

    public function test_unbalanced_journal_is_rejected()
    {
        $this->actingAs(User::factory()->create());
        [$kas, $pendapatan] = $this->createAccounts();

        $response = $this->post(route('journals.store'), [
            'date' => '2026-10-31',
            'reference' => 'JU-011',
            'description' => 'Jurnal tidak seimbang',
            'details' => [
                ['account_id' => $kas->id, 'debit' => 150000, 'credit' => 0],
                ['account_id' => $pendapatan->id, 'debit' => 0, 'credit' => 100000],
            ],
        ]);

        $response->assertSessionHasErrors('details');
        $this->assertDatabaseMissing('journal_entries', ['reference' => 'JU-011']);
    }

    public function test_detail_row_cannot_have_both_debit_and_credit()
    {
        $this->actingAs(User::factory()->create());
        [$kas, $pendapatan] = $this->createAccounts();

        $response = $this->post(route('journals.store'), [
            'date' => '2026-10-31',
            'reference' => 'JU-012',
            'description' => 'Baris ganda',
            'details' => [
                ['account_id' => $kas->id, 'debit' => 100000, 'credit' => 50000],
                ['account_id' => $pendapatan->id, 'debit' => 0, 'credit' => 50000],
            ],
        ]);

        $response->assertSessionHasErrors('details.0');
        $this->assertDatabaseMissing('journal_entries', ['reference' => 'JU-012']);
    }
}
