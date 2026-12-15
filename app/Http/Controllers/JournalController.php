<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\JournalEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class JournalController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->query('period', now()->format('Y-m'));
        if (!preg_match('/^\d{4}-\d{2}$/', $period)) {
            $period = now()->format('Y-m');
        }

        [$year, $month] = explode('-', $period);
        $periodDate = \Carbon\Carbon::createFromDate((int) $year, (int) $month, 1)->locale('id');

        $journals = JournalEntry::with('details.account')
            ->whereYear('date', (int) $year)
            ->whereMonth('date', (int) $month)
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $allPeriodEntries = JournalEntry::with('details.account')
            ->whereYear('date', (int) $year)
            ->whereMonth('date', (int) $month)
            ->get();

        $periodTotalRevenue = (float) $allPeriodEntries->sum(function ($entry) {
            return $entry->details
                ->filter(fn ($d) => $d->account && $d->account->type === 'revenue')
                ->sum('credit');
        });

        $activeDaysCount = $allPeriodEntries->pluck('date')
            ->map(fn ($d) => $d->format('Y-m-d'))
            ->unique()
            ->count();

        $periodLabel = $periodDate->translatedFormat('F Y');
        $headerDate = now()->locale('id')->translatedFormat('d M Y');

        $availablePeriods = collect(range(0, 5))->map(function ($i) {
            $d = now()->subMonths($i)->locale('id');
            return [
                'value' => $d->format('Y-m'),
                'label' => $d->translatedFormat('F Y'),
            ];
        });

        return view('journals.index', compact(
            'journals',
            'period',
            'periodLabel',
            'headerDate',
            'periodTotalRevenue',
            'activeDaysCount',
            'availablePeriods'
        ));
    }

    public function create()
    {
        $accounts = Account::orderBy('code')->get();
        $nextNumber = (JournalEntry::max('id') ?? 0) + 1;
        $defaultReference = 'JU-' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);

        return view('journals.create', compact('accounts', 'defaultReference'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateJournal($request);

        DB::transaction(function () use ($validated) {
            $entry = JournalEntry::create([
                'date' => $validated['date'],
                'reference' => $validated['reference'],
                'description' => $validated['description'],
            ]);

            foreach ($validated['details'] as $detail) {
                $entry->details()->create([
                    'account_id' => $detail['account_id'],
                    'debit' => $detail['debit'] ?? 0,
                    'credit' => $detail['credit'] ?? 0,
                ]);
            }
        });

        return redirect()
            ->route('journals.index')
            ->with('success', 'Jurnal umum berhasil disimpan.');
    }

    public function destroy(JournalEntry $journal)
    {
        $journal->delete();

        return redirect()
            ->route('journals.index')
            ->with('success', 'Jurnal umum berhasil dihapus.');
    }

    private function validateJournal(Request $request): array
    {
        $validated = $request->validate([
            'date' => ['required', 'date'],
            'reference' => ['required', 'string', 'max:50'],
            'description' => ['required', 'string'],
            'details' => ['required', 'array', 'min:2'],
            'details.*.account_id' => ['required', 'exists:accounts,id'],
            'details.*.debit' => ['nullable', 'numeric', 'min:0'],
            'details.*.credit' => ['nullable', 'numeric', 'min:0'],
        ]);

        $totalDebit = 0;
        $totalCredit = 0;

        foreach ($validated['details'] as $index => $detail) {
            $debit = (float) ($detail['debit'] ?? 0);
            $credit = (float) ($detail['credit'] ?? 0);

            if ($debit > 0 && $credit > 0) {
                throw ValidationException::withMessages([
                    "details.{$index}" => 'Setiap baris hanya boleh diisi nilai Debit atau Kredit saja, tidak keduanya.',
                ]);
            }

            if ($debit <= 0 && $credit <= 0) {
                throw ValidationException::withMessages([
                    "details.{$index}" => 'Nominal transaksi pada setiap baris harus lebih besar dari nol.',
                ]);
            }

            $totalDebit += $debit;
            $totalCredit += $credit;
        }

        if (round($totalDebit, 2) !== round($totalCredit, 2)) {
            throw ValidationException::withMessages([
                'details' => 'Total Debit (Rp ' . number_format($totalDebit, 0, ',', '.') . ') harus sama dengan Total Kredit (Rp ' . number_format($totalCredit, 0, ',', '.') . ').',
            ]);
        }

        return $validated;
    }
}
