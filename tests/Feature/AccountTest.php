<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\JournalEntry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_unused_account()
    {
        $this->actingAs(User::factory()->create());

        $this->post(route('accounts.store'), [
            'code' => '104',
            'name' => 'Sewa Dibayar Dimuka',
            'type' => 'asset',
            'normal_balance' => 'debit',
        ])->assertRedirect(route('accounts.index'));

        $account = Account::where('code', '104')->firstOrFail();

        $this->put(route('accounts.update', $account), [
            'code' => '104',
            'name' => 'Sewa Dibayar Dimuka Updated',
            'type' => 'asset',
            'normal_balance' => 'debit',
        ])->assertRedirect(route('accounts.index'));

        $this->assertDatabaseHas('accounts', ['name' => 'Sewa Dibayar Dimuka Updated']);

        $this->delete(route('accounts.destroy', $account))
            ->assertRedirect(route('accounts.index'));

        $this->assertDatabaseMissing('accounts', ['id' => $account->id]);
    }

    public function test_cannot_delete_account_used_in_journal()
    {
        $this->actingAs(User::factory()->create());

        $kas = Account::create(['code' => '101', 'name' => 'Kas', 'type' => 'asset', 'normal_balance' => 'debit']);
        $modal = Account::create(['code' => '301', 'name' => 'Modal', 'type' => 'equity', 'normal_balance' => 'credit']);

        $entry = JournalEntry::create(['date' => '2026-11-01', 'reference' => 'JU-001', 'description' => 'Modal awal']);
        $entry->details()->create(['account_id' => $kas->id, 'debit' => 1000000, 'credit' => 0]);
        $entry->details()->create(['account_id' => $modal->id, 'debit' => 0, 'credit' => 1000000]);

        $this->delete(route('accounts.destroy', $kas))
            ->assertRedirect(route('accounts.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('accounts', ['id' => $kas->id]);
    }

    public function test_admin_can_create_and_update_account_with_opening_balance()
    {
        $this->actingAs(User::factory()->create());

        $this->post(route('accounts.store'), [
            'code' => '105',
            'name' => 'Kas Kecil',
            'type' => 'asset',
            'normal_balance' => 'debit',
            'opening_balance' => 2500000,
        ])->assertRedirect(route('accounts.index'));

        $account = Account::where('code', '105')->firstOrFail();
        $this->assertEquals(2500000.0, (float) $account->opening_balance);
        $this->assertEquals(2500000.0, $account->getBalance());

        $this->put(route('accounts.update', $account), [
            'code' => '105',
            'name' => 'Kas Kecil',
            'type' => 'asset',
            'normal_balance' => 'debit',
            'opening_balance' => 3000000,
        ])->assertRedirect(route('accounts.index'));

        $account->refresh();
        $this->assertEquals(3000000.0, (float) $account->opening_balance);
        $this->assertEquals(3000000.0, $account->getBalance());
    }
}
