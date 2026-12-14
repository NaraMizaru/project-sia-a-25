<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\User;
use Database\Seeders\AccountSeeder;
use Database\Seeders\CompanySettingSeeder;
use Database\Seeders\JournalSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_ledger_and_all_financial_reports_render_and_balance()
    {
        $this->seed([
            CompanySettingSeeder::class,
            AccountSeeder::class,
            JournalSeeder::class,
        ]);

        $this->actingAs(User::factory()->create());

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('totalAset', 32050000.0)
            ->assertViewHas('totalKewajiban', 1000000.0)
            ->assertViewHas('totalModal', 31050000.0)
            ->assertViewHas('labaRugi', 6550000.0);

        $this->get(route('ledger.index'))->assertOk();

        $this->get(route('reports.trial-balance'))
            ->assertOk()
            ->assertViewHas('totalDebit', 35500000.0)
            ->assertViewHas('totalCredit', 35500000.0);

        $this->get(route('reports.income-statement'))
            ->assertOk()
            ->assertViewHas('totalRevenue', 9500000.0)
            ->assertViewHas('totalExpense', 2950000.0)
            ->assertViewHas('netIncome', 6550000.0);

        $this->get(route('reports.equity-statement'))
            ->assertOk()
            ->assertViewHas('modalAwal', 25000000.0)
            ->assertViewHas('prive', 500000.0)
            ->assertViewHas('modalAkhir', 31050000.0);

        $this->get(route('reports.balance-sheet'))
            ->assertOk()
            ->assertViewHas('totalAssets', 32050000.0)
            ->assertViewHas('totalLiabilitiesAndEquity', 32050000.0);
    }

    public function test_opening_balances_are_included_in_ledger_trial_balance_and_balance_sheet()
    {
        $this->actingAs(User::factory()->create());

        $kas = Account::create([
            'code' => '101',
            'name' => 'Kas',
            'type' => 'asset',
            'normal_balance' => 'debit',
            'opening_balance' => 10000000,
        ]);

        Account::create([
            'code' => '301',
            'name' => 'Modal Pemilik',
            'type' => 'equity',
            'normal_balance' => 'credit',
            'opening_balance' => 10000000,
        ]);

        $this->get(route('ledger.index', ['account_id' => $kas->id]))
            ->assertOk()
            ->assertViewHas('runningBalance', 10000000.0);

        $this->get(route('reports.trial-balance'))
            ->assertOk()
            ->assertViewHas('totalDebit', 10000000.0)
            ->assertViewHas('totalCredit', 10000000.0);

        $this->get(route('reports.balance-sheet'))
            ->assertOk()
            ->assertViewHas('totalAssets', 10000000.0)
            ->assertViewHas('totalLiabilitiesAndEquity', 10000000.0);
    }
}
