<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\JournalEntry;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class SaleSeeder extends Seeder
{
    public function run()
    {
        if (Sale::count() > 0) {
            return;
        }

        $kas = Account::where('code', '111')->first();
        $pendapatan = Account::where('code', '411')->first();

        if (!$kas || !$pendapatan) {
            return;
        }

        $price = 10000;
        $today = Carbon::today();

        // Today's sales (matching BERANDA.png feel: 15 porsi, Tunai 100rb, QRIS 50rb)
        $records = [
            ['sold_at' => $today->copy()->setTime(10, 15), 'portions' => 5, 'payment_method' => 'tunai'],
            ['sold_at' => $today->copy()->setTime(11, 30), 'portions' => 5, 'payment_method' => 'tunai'],
            ['sold_at' => $today->copy()->setTime(13, 40), 'portions' => 3, 'payment_method' => 'qris'],
            ['sold_at' => $today->copy()->setTime(14, 25), 'portions' => 2, 'payment_method' => 'qris'],
        ];

        // Previous days in current week / month for daily & weekly charts
        for ($daysAgo = 1; $daysAgo <= 20; $daysAgo++) {
            $date = $today->copy()->subDays($daysAgo);
            $records[] = [
                'sold_at' => $date->copy()->setTime(12, 0),
                'portions' => 8 + ($daysAgo % 7),
                'payment_method' => $daysAgo % 2 === 0 ? 'tunai' : 'qris',
            ];
            $records[] = [
                'sold_at' => $date->copy()->setTime(16, 15),
                'portions' => 5 + ($daysAgo % 5),
                'payment_method' => 'tunai',
            ];
        }

        // Previous months (last 6 months) for monthly chart
        for ($monthsAgo = 1; $monthsAgo <= 6; $monthsAgo++) {
            $monthDate = $today->copy()->subMonths($monthsAgo)->startOfMonth()->addDays(10);
            $records[] = [
                'sold_at' => $monthDate->copy()->setTime(13, 0),
                'portions' => 120 + ($monthsAgo * 25),
                'payment_method' => 'tunai',
            ];
            $records[] = [
                'sold_at' => $monthDate->copy()->addDays(5)->setTime(15, 0),
                'portions' => 40 + ($monthsAgo * 10),
                'payment_method' => 'qris',
            ];
        }

        $counter = 1;
        foreach ($records as $item) {
            $total = $item['portions'] * $price;
            $entry = JournalEntry::create([
                'date' => $item['sold_at']->toDateString(),
                'reference' => 'PJL-' . str_pad((string) $counter++, 3, '0', STR_PAD_LEFT),
                'description' => 'Penjualan Batagor',
            ]);

            $entry->details()->createMany([
                ['account_id' => $kas->id, 'debit' => $total, 'credit' => 0],
                ['account_id' => $pendapatan->id, 'debit' => 0, 'credit' => $total],
            ]);

            Sale::create([
                'journal_entry_id' => $entry->id,
                'sold_at' => $item['sold_at'],
                'portions' => $item['portions'],
                'price_per_portion' => $price,
                'total_amount' => $total,
                'payment_method' => $item['payment_method'],
            ]);
        }
    }
}
