<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'type',
        'normal_balance',
        'opening_balance',
    ];

    protected $casts = [
        'opening_balance' => 'decimal:2',
    ];

    public const TYPES = [
        'asset' => 'Aset',
        'liability' => 'Kewajiban',
        'equity' => 'Modal',
        'revenue' => 'Pendapatan',
        'expense' => 'Beban',
    ];

    public function journalDetails()
    {
        return $this->hasMany(JournalDetail::class);
    }

    /**
     * Hitung saldo akhir akun berdasarkan saldo normalnya.
     */
    public function getBalance(?string $startDate = null, ?string $endDate = null): float
    {
        $query = $this->journalDetails();

        if ($startDate || $endDate) {
            $query->whereHas('journalEntry', function ($q) use ($startDate, $endDate) {
                if ($startDate) {
                    $q->whereDate('date', '>=', $startDate);
                }
                if ($endDate) {
                    $q->whereDate('date', '<=', $endDate);
                }
            });
        }

        $totals = $query
            ->selectRaw('COALESCE(SUM(debit), 0) as total_debit, COALESCE(SUM(credit), 0) as total_credit')
            ->first();

        $debit = (float) ($totals->total_debit ?? 0);
        $credit = (float) ($totals->total_credit ?? 0);

        $mutationBalance = $this->normal_balance === 'debit'
            ? $debit - $credit
            : $credit - $debit;

        return (float) $this->opening_balance + $mutationBalance;
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? ucfirst($this->type);
    }
}
