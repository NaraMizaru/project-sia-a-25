<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\JournalDetail;
use Illuminate\Http\Request;

class LedgerController extends Controller
{
    public function index(Request $request)
    {
        $accounts = Account::orderBy('code')->get();
        $selectedAccountId = $request->input('account_id', $accounts->first()->id ?? null);
        $selectedAccount = $selectedAccountId ? Account::find($selectedAccountId) : null;

        $mutations = collect();
        $runningBalance = $selectedAccount ? (float) $selectedAccount->opening_balance : 0;

        if ($selectedAccount) {
            $details = JournalDetail::with('journalEntry')
                ->join('journal_entries', 'journal_details.journal_entry_id', '=', 'journal_entries.id')
                ->where('journal_details.account_id', $selectedAccount->id)
                ->orderBy('journal_entries.date')
                ->orderBy('journal_entries.id')
                ->select('journal_details.*')
                ->get();

            foreach ($details as $detail) {
                $debit = (float) $detail->debit;
                $credit = (float) $detail->credit;

                if ($selectedAccount->normal_balance === 'debit') {
                    $runningBalance += ($debit - $credit);
                } else {
                    $runningBalance += ($credit - $debit);
                }

                $mutations->push([
                    'date' => $detail->journalEntry->date,
                    'reference' => $detail->journalEntry->reference,
                    'description' => $detail->journalEntry->description,
                    'debit' => $debit,
                    'credit' => $credit,
                    'balance' => $runningBalance,
                ]);
            }
        }

        return view('ledger.index', compact('accounts', 'selectedAccount', 'mutations', 'runningBalance'));
    }
}
