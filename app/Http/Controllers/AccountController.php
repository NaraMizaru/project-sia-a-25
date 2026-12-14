<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    public function index()
    {
        $accounts = Account::orderBy('code')->get();
        $totalOpeningDebit = (float) $accounts->where('normal_balance', 'debit')->sum('opening_balance');
        $totalOpeningCredit = (float) $accounts->where('normal_balance', 'credit')->sum('opening_balance');

        return view('accounts.index', compact('accounts', 'totalOpeningDebit', 'totalOpeningCredit'));
    }

    public function create()
    {
        return view('accounts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:accounts,code'],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(['asset', 'liability', 'equity', 'revenue', 'expense'])],
            'normal_balance' => ['required', Rule::in(['debit', 'credit'])],
            'opening_balance' => ['nullable', 'numeric', 'min:0'],
        ]);

        $validated['opening_balance'] = $validated['opening_balance'] ?? 0;

        Account::create($validated);

        return redirect()
            ->route('accounts.index')
            ->with('success', 'Akun berhasil ditambahkan.');
    }

    public function edit(Account $account)
    {
        return view('accounts.edit', compact('account'));
    }

    public function update(Request $request, Account $account)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('accounts', 'code')->ignore($account->id)],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(['asset', 'liability', 'equity', 'revenue', 'expense'])],
            'normal_balance' => ['required', Rule::in(['debit', 'credit'])],
            'opening_balance' => ['nullable', 'numeric', 'min:0'],
        ]);

        $validated['opening_balance'] = $validated['opening_balance'] ?? 0;

        $account->update($validated);

        return redirect()
            ->route('accounts.index')
            ->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy(Account $account)
    {
        if ($account->journalDetails()->exists()) {
            return redirect()
                ->route('accounts.index')
                ->with('error', 'Akun tidak dapat dihapus karena sudah digunakan dalam transaksi jurnal.');
        }

        $account->delete();

        return redirect()
            ->route('accounts.index')
            ->with('success', 'Akun berhasil dihapus.');
    }
}
