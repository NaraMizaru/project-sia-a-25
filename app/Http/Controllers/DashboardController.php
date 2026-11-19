<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\JournalEntry;

class DashboardController extends Controller
{
    public function index()
    {
        $accounts = Account::all();

        $totalAset = $accounts->where('type', 'asset')->sum(fn ($a) => $a->getBalance());
        $totalKewajiban = $accounts->where('type', 'liability')->sum(fn ($a) => $a->getBalance());
        $totalPendapatan = $accounts->where('type', 'revenue')->sum(fn ($a) => $a->getBalance());
        $totalBeban = $accounts->where('type', 'expense')->sum(fn ($a) => $a->getBalance());
        $labaRugi = $totalPendapatan - $totalBeban;

        $modalAwal = $accounts->where('type', 'equity')->where('normal_balance', 'credit')->sum(fn ($a) => $a->getBalance());
        $prive = $accounts->where('type', 'equity')->where('normal_balance', 'debit')->sum(fn ($a) => $a->getBalance());
        $totalModal = $modalAwal + $labaRugi - $prive;

        $recentJournals = JournalEntry::with('details.account')
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'totalAset',
            'totalKewajiban',
            'totalModal',
            'totalPendapatan',
            'totalBeban',
            'labaRugi',
            'recentJournals'
        ));
    }
}
