<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'tracking_number',
        'courier',
        'shipped_date',
        'delivered_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'shipped_date' => 'date',
        'delivered_date' => 'date',
    ];

    public const STATUSES = [
        'preparing' => 'Disiapkan',
        'in_transit' => 'Dalam Pengiriman',
        'delivered' => 'Terkirim',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'preparing' => 'warning',
            'in_transit' => 'primary',
            'delivered' => 'success',
            default => 'secondary',
        };
    }
}
