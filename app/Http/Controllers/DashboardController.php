<?php

namespace App\Http\Controllers;

use App\Models\JournalEntry;
use App\Models\Sale;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $today->locale('id');

        $todaySalesQuery = Sale::whereDate('sold_at', $today);

        $todayRevenue = (float) (clone $todaySalesQuery)->sum('total_amount');
        $todayPortions = (int) (clone $todaySalesQuery)->sum('portions');
        $todayCash = (float) (clone $todaySalesQuery)->where('payment_method', 'tunai')->sum('total_amount');
        $todayQris = (float) (clone $todaySalesQuery)->where('payment_method', 'qris')->sum('total_amount');

        $todayEntries = JournalEntry::with('details')
            ->whereDate('date', $today)
            ->get();

        $todayJournalDebit = (float) $todayEntries->sum(fn ($entry) => $entry->totalDebit());
        $todayJournalCredit = (float) $todayEntries->sum(fn ($entry) => $entry->totalCredit());
        $isJournalBalanced = abs($todayJournalDebit - $todayJournalCredit) < 0.01;

        $recentSales = Sale::orderByDesc('sold_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $formattedDate = $today->translatedFormat('l, d F Y');

        return view('dashboard.index', compact(
            'formattedDate',
            'todayRevenue',
            'todayPortions',
            'todayCash',
            'todayQris',
            'todayJournalDebit',
            'todayJournalCredit',
            'isJournalBalanced',
            'recentSales'
        ));
    }
}
