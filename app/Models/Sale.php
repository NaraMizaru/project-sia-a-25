<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'journal_entry_id',
        'sold_at',
        'portions',
        'price_per_portion',
        'total_amount',
        'payment_method',
        'notes',
    ];

    protected $casts = [
        'sold_at' => 'datetime',
        'portions' => 'integer',
        'price_per_portion' => 'float',
        'total_amount' => 'float',
    ];

    public function journalEntry()
    {
        return $this->belongsTo(JournalEntry::class);
    }
}
