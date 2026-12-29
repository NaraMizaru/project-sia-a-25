<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\JournalEntry;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with(['debitAccount', 'revenueAccount', 'journalEntry'])
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->paginate(10);

        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $debitAccounts = Account::where('type', 'asset')->orderBy('code')->get();
        $revenueAccounts = Account::where('type', 'revenue')->orderBy('code')->get();
        $nextNumber = (Sale::max('id') ?? 0) + 1;
        $defaultReference = 'PJ-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);

        return view('sales.create', compact('debitAccounts', 'revenueAccounts', 'defaultReference'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateSale($request);
        $description = $this->buildDescription($validated);

        DB::transaction(function () use ($validated, $description) {
            $entry = JournalEntry::create([
                'date' => $validated['date'],
                'reference' => $validated['reference'],
                'description' => $description,
            ]);

            $this->syncJournalDetails($entry, $validated);

            Sale::create([
                'date' => $validated['date'],
                'reference' => $validated['reference'],
                'customer_name' => $validated['customer_name'],
                'payment_type' => $validated['payment_type'],
                'debit_account_id' => $validated['debit_account_id'],
                'revenue_account_id' => $validated['revenue_account_id'],
                'amount' => $validated['amount'],
                'description' => $description,
                'journal_entry_id' => $entry->id,
            ]);
        });

        return redirect()
            ->route('sales.index')
            ->with('success', 'Transaksi penjualan berhasil disimpan dan jurnal otomatis dibuat.');
    }

    public function show(Sale $sale)
    {
        $sale->load(['debitAccount', 'revenueAccount', 'journalEntry.details.account']);

        return view('sales.show', compact('sale'));
    }

    public function edit(Sale $sale)
    {
        $debitAccounts = Account::where('type', 'asset')->orderBy('code')->get();
        $revenueAccounts = Account::where('type', 'revenue')->orderBy('code')->get();

        return view('sales.edit', compact('sale', 'debitAccounts', 'revenueAccounts'));
    }

    public function update(Request $request, Sale $sale)
    {
        $validated = $this->validateSale($request, $sale);
        $description = $this->buildDescription($validated);

        DB::transaction(function () use ($sale, $validated, $description) {
            $entry = $sale->journalEntry;

            if ($entry) {
                $entry->update([
                    'date' => $validated['date'],
                    'reference' => $validated['reference'],
                    'description' => $description,
                ]);
            } else {
                $entry = JournalEntry::create([
                    'date' => $validated['date'],
                    'reference' => $validated['reference'],
                    'description' => $description,
                ]);
            }

            $entry->details()->delete();
            $this->syncJournalDetails($entry, $validated);

            $sale->update([
                'date' => $validated['date'],
                'reference' => $validated['reference'],
                'customer_name' => $validated['customer_name'],
                'payment_type' => $validated['payment_type'],
                'debit_account_id' => $validated['debit_account_id'],
                'revenue_account_id' => $validated['revenue_account_id'],
                'amount' => $validated['amount'],
                'description' => $description,
                'journal_entry_id' => $entry->id,
            ]);
        });

        return redirect()
            ->route('sales.index')
            ->with('success', 'Transaksi penjualan dan jurnal terkait berhasil diperbarui.');
    }

    public function destroy(Sale $sale)
    {
        DB::transaction(function () use ($sale) {
            $entry = $sale->journalEntry;

            if ($entry) {
                $entry->delete();
            } else {
                $sale->delete();
            }
        });

        return redirect()
            ->route('sales.index')
            ->with('success', 'Transaksi penjualan dan jurnal terkait berhasil dihapus.');
    }

    private function validateSale(Request $request, ?Sale $sale = null): array
    {
        $uniqueReference = Rule::unique('sales', 'reference');
        if ($sale) {
            $uniqueReference->ignore($sale->id);
        }

        return $request->validate([
            'date' => ['required', 'date'],
            'reference' => ['required', 'string', 'max:50', $uniqueReference],
            'customer_name' => ['required', 'string', 'max:255'],
            'payment_type' => ['required', Rule::in(array_keys(Sale::PAYMENT_TYPES))],
            'debit_account_id' => ['required', 'exists:accounts,id'],
            'revenue_account_id' => ['required', 'exists:accounts,id', 'different:debit_account_id'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'description' => ['nullable', 'string'],
        ], [
            'revenue_account_id.different' => 'Akun pendapatan harus berbeda dari akun debit.',
            'amount.gt' => 'Nominal penjualan harus lebih besar dari nol.',
            'reference.unique' => 'Nomor referensi penjualan sudah digunakan.',
        ]);
    }

    private function buildDescription(array $validated): string
    {
        if (!empty($validated['description'])) {
            return trim($validated['description']);
        }

        $method = strtolower(Sale::PAYMENT_TYPES[$validated['payment_type']] ?? $validated['payment_type']);

        return 'Penjualan ' . $method . ' kepada ' . $validated['customer_name'];
    }

    private function syncJournalDetails(JournalEntry $entry, array $validated): void
    {
        $entry->details()->createMany([
            [
                'account_id' => $validated['debit_account_id'],
                'debit' => $validated['amount'],
                'credit' => 0,
            ],
            [
                'account_id' => $validated['revenue_account_id'],
                'debit' => 0,
                'credit' => $validated['amount'],
            ],
        ]);
    }
}
