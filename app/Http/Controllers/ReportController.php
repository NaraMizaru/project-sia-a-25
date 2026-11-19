<?php

namespace App\Http\Controllers;

use App\Models\Account;

class ReportController extends Controller
{
    public function trialBalance()
    {
        $accounts = Account::orderBy('code')->get();
        $rows = [];
        $totalDebit = 0;
        $totalCredit = 0;

        foreach ($accounts as $account) {
            $balance = $account->getBalance();

            $debit = $account->normal_balance === 'debit' ? $balance : 0;
            $credit = $account->normal_balance === 'credit' ? $balance : 0;

            $totalDebit += $debit;
            $totalCredit += $credit;

            $rows[] = [
                'code' => $account->code,
                'name' => $account->name,
                'debit' => $debit,
                'credit' => $credit,
            ];
        }

        return view('reports.trial_balance', compact('rows', 'totalDebit', 'totalCredit'));
    }

    public function incomeStatement()
    {
        $revenues = Account::where('type', 'revenue')->orderBy('code')->get()
            ->map(fn ($account) => [
                'code' => $account->code,
                'name' => $account->name,
                'balance' => $account->getBalance(),
            ]);

        $expenses = Account::where('type', 'expense')->orderBy('code')->get()
            ->map(fn ($account) => [
                'code' => $account->code,
                'name' => $account->name,
                'balance' => $account->getBalance(),
            ]);

        $totalRevenue = $revenues->sum('balance');
        $totalExpense = $expenses->sum('balance');
        $netIncome = $totalRevenue - $totalExpense;

        return view('reports.income_statement', compact('revenues', 'expenses', 'totalRevenue', 'totalExpense', 'netIncome'));
    }

    public function equityStatement()
    {
        $equityData = $this->calculateEquitySummary();

        return view('reports.equity_statement', $equityData);
    }

    public function balanceSheet()
    {
        $assets = Account::where('type', 'asset')->orderBy('code')->get()
            ->map(fn ($account) => [
                'code' => $account->code,
                'name' => $account->name,
                'balance' => $account->getBalance(),
            ]);

        $liabilities = Account::where('type', 'liability')->orderBy('code')->get()
            ->map(fn ($account) => [
                'code' => $account->code,
                'name' => $account->name,
                'balance' => $account->getBalance(),
            ]);

        $equityData = $this->calculateEquitySummary();

        $totalAssets = $assets->sum('balance');
        $totalLiabilities = $liabilities->sum('balance');
        $totalEquity = $equityData['modalAkhir'];
        $totalLiabilitiesAndEquity = $totalLiabilities + $totalEquity;

        return view('reports.balance_sheet', compact(
            'assets',
            'liabilities',
            'equityData',
            'totalAssets',
            'totalLiabilities',
            'totalEquity',
            'totalLiabilitiesAndEquity'
        ));
    }

    private function calculateEquitySummary(): array
    {
        $modalAwal = Account::where('type', 'equity')
            ->where('normal_balance', 'credit')
            ->get()
            ->sum(fn ($account) => $account->getBalance());

        $prive = Account::where('type', 'equity')
            ->where('normal_balance', 'debit')
            ->get()
            ->sum(fn ($account) => $account->getBalance());

        $totalRevenue = Account::where('type', 'revenue')->get()->sum(fn ($a) => $a->getBalance());
        $totalExpense = Account::where('type', 'expense')->get()->sum(fn ($a) => $a->getBalance());
        $netIncome = $totalRevenue - $totalExpense;

        $modalAkhir = $modalAwal + $netIncome - $prive;

        return compact('modalAwal', 'netIncome', 'prive', 'modalAkhir');
    }
}
