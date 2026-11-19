<?php

namespace Database\Seeders;

use App\Models\Account;
use Illuminate\Database\Seeder;

class AccountSeeder extends Seeder
{
    public function run()
    {
        $accounts = [
            ['code' => '101', 'name' => 'Kas', 'type' => 'asset', 'normal_balance' => 'debit'],
            ['code' => '102', 'name' => 'Piutang Usaha', 'type' => 'asset', 'normal_balance' => 'debit'],
            ['code' => '103', 'name' => 'Perlengkapan', 'type' => 'asset', 'normal_balance' => 'debit'],
            ['code' => '201', 'name' => 'Utang Usaha', 'type' => 'liability', 'normal_balance' => 'credit'],
            ['code' => '301', 'name' => 'Modal Pemilik', 'type' => 'equity', 'normal_balance' => 'credit'],
            ['code' => '302', 'name' => 'Prive Pemilik', 'type' => 'equity', 'normal_balance' => 'debit'],
            ['code' => '401', 'name' => 'Pendapatan Jasa', 'type' => 'revenue', 'normal_balance' => 'credit'],
            ['code' => '501', 'name' => 'Beban Gaji', 'type' => 'expense', 'normal_balance' => 'debit'],
            ['code' => '502', 'name' => 'Beban Listrik', 'type' => 'expense', 'normal_balance' => 'debit'],
        ];

        foreach ($accounts as $account) {
            Account::updateOrCreate(['code' => $account['code']], $account);
        }
    }
}
