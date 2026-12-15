<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JournalEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'reference',
        'description',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function details()
    {
        return $this->hasMany(JournalDetail::class);
    }

    public function sale()
    {
        return $this->hasOne(Sale::class);
    }

    public function totalDebit(): float
    {
        return (float) $this->details->sum('debit');
    }

    public function totalCredit(): float
    {
        return (float) $this->details->sum('credit');
    }

    public function isBalanced(): bool
    {
        return abs($this->totalDebit() - $this->totalCredit()) < 0.01;
    }
}
