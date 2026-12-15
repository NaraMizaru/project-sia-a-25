<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function revenue(Request $request)
    {
        $tab = $request->query('tab', 'harian');
        if (!in_array($tab, ['harian', 'mingguan', 'bulanan'], true)) {
            $tab = 'harian';
        }

        $today = Carbon::today();
        $today->locale('id');

        $todaySales = (float) Sale::whereDate('sold_at', $today)->sum('total_amount');

        $bars = [];
        $totalRevenue = 0;
        $totalCash = 0;
        $totalQris = 0;
        $subtitle = 'Hari ini';

        if ($tab === 'harian') {
            $subtitle = 'Hari ini';
            $startOfWeek = $today->copy()->startOfWeek(Carbon::SUNDAY);
            $endOfWeek = $startOfWeek->copy()->addDays(6)->endOfDay();

            $dayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
            for ($i = 0; $i < 7; $i++) {
                $d = $startOfWeek->copy()->addDays($i);
                $val = (float) Sale::whereDate('sold_at', $d)->sum('total_amount');
                $bars[] = [
                    'label' => $dayNames[$i],
                    'top_label' => null,
                    'value' => $val,
                ];
            }

            $totalRevenue = $todaySales;
            $totalCash = (float) Sale::whereDate('sold_at', $today)->where('payment_method', 'tunai')->sum('total_amount');
            $totalQris = (float) Sale::whereDate('sold_at', $today)->where('payment_method', 'qris')->sum('total_amount');
        } elseif ($tab === 'mingguan') {
            $subtitle = 'Minggu ini';
            $monthStart = $today->copy()->startOfMonth();
            $monthEnd = $today->copy()->endOfMonth();
            $monthShort = $today->translatedFormat('M');

            $weekRanges = [
                [1, 7],
                [8, 14],
                [15, 21],
                [22, $monthEnd->day],
            ];

            foreach ($weekRanges as $idx => [$startDay, $endDay]) {
                $from = $monthStart->copy()->day($startDay)->startOfDay();
                $to = $monthStart->copy()->day($endDay)->endOfDay();
                $val = (float) Sale::whereBetween('sold_at', [$from, $to])->sum('total_amount');
                $bars[] = [
                    'label' => (string) ($idx + 1),
                    'top_label' => $monthShort,
                    'value' => $val,
                ];
            }

            $monthSales = Sale::whereBetween('sold_at', [$monthStart->copy()->startOfDay(), $monthEnd]);
            $totalRevenue = (float) (clone $monthSales)->sum('total_amount');
            $totalCash = (float) (clone $monthSales)->where('payment_method', 'tunai')->sum('total_amount');
            $totalQris = (float) (clone $monthSales)->where('payment_method', 'qris')->sum('total_amount');
        } else {
            $subtitle = 'Bulan ini';
            for ($i = 6; $i >= 0; $i--) {
                $m = $today->copy()->subMonths($i)->locale('id');
                $val = (float) Sale::whereYear('sold_at', $m->year)
                    ->whereMonth('sold_at', $m->month)
                    ->sum('total_amount');
                $bars[] = [
                    'label' => $m->translatedFormat('M'),
                    'top_label' => null,
                    'value' => $val,
                ];
            }

            $monthSales = Sale::whereYear('sold_at', $today->year)->whereMonth('sold_at', $today->month);
            $totalRevenue = (float) (clone $monthSales)->sum('total_amount');
            $totalCash = (float) (clone $monthSales)->where('payment_method', 'tunai')->sum('total_amount');
            $totalQris = (float) (clone $monthSales)->where('payment_method', 'qris')->sum('total_amount');
        }

        $maxBar = max(array_column($bars, 'value') ?: [0]);
        foreach ($bars as &$bar) {
            if ($maxBar > 0 && $bar['value'] > 0) {
                $bar['height_pct'] = max(12, (int) round(($bar['value'] / $maxBar) * 100));
            } else {
                $bar['height_pct'] = 4;
            }
        }
        unset($bar);

        $methodTotal = $totalCash + $totalQris;
        $cashPct = $methodTotal > 0 ? (int) round(($totalCash / $methodTotal) * 100) : 50;

        return view('reports.revenue', compact(
            'tab',
            'subtitle',
            'totalRevenue',
            'bars',
            'totalCash',
            'totalQris',
            'cashPct',
            'todaySales'
        ));
    }
}
