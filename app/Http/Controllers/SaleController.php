<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\CompanySetting;
use App\Models\JournalEntry;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function create()
    {
        $today = Carbon::today();
        $today->locale('id');

        $formattedDate = $today->translatedFormat('l, d F Y');
        $pricePerPortion = (float) (CompanySetting::value('default_portion_price') ?? 10000);

        return view('sales.create', compact('formattedDate', 'pricePerPortion'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'portions' => ['required', 'integer', 'min:1'],
            'payment_method' => ['required', 'in:tunai,qris'],
        ], [
            'portions.min' => 'Jumlah porsi minimal 1.',
            'payment_method.in' => 'Metode pembayaran harus Tunai atau QRIS.',
        ]);

        $pricePerPortion = (float) (CompanySetting::value('default_portion_price') ?? 10000);
        $portions = (int) $validated['portions'];
        $totalAmount = $portions * $pricePerPortion;

        DB::transaction(function () use ($portions, $pricePerPortion, $totalAmount, $validated) {
            $kas = Account::firstOrCreate(
                ['code' => '111'],
                ['name' => 'Kas', 'type' => 'asset', 'normal_balance' => 'debit']
            );

            $pendapatan = Account::firstOrCreate(
                ['code' => '411'],
                ['name' => 'Pendapatan Penjualan', 'type' => 'revenue', 'normal_balance' => 'credit']
            );

            $nextNumber = (JournalEntry::max('id') ?? 0) + 1;
            $reference = 'PJL-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);

            $entry = JournalEntry::create([
                'date' => Carbon::today()->toDateString(),
                'reference' => $reference,
                'description' => 'Penjualan Batagor',
            ]);

            $entry->details()->createMany([
                [
                    'account_id' => $kas->id,
                    'debit' => $totalAmount,
                    'credit' => 0,
                ],
                [
                    'account_id' => $pendapatan->id,
                    'debit' => 0,
                    'credit' => $totalAmount,
                ],
            ]);

            Sale::create([
                'journal_entry_id' => $entry->id,
                'sold_at' => Carbon::now(),
                'portions' => $portions,
                'price_per_portion' => $pricePerPortion,
                'total_amount' => $totalAmount,
                'payment_method' => $validated['payment_method'],
            ]);
        });

        return redirect()
            ->route('dashboard')
            ->with('success', 'Penjualan berhasil disimpan dan dicatat ke jurnal.');
    }
}
