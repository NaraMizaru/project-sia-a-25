<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Shipment;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPesanan = Order::count();
        $totalNilaiPesanan = (float) Order::where('status', '!=', 'cancelled')->sum('total_amount');
        $totalPembayaranMasuk = (float) Payment::where('status', 'verified')->sum('amount');
        $dalamPengiriman = Shipment::where('status', 'in_transit')->count();
        $pesananSelesai = Order::where('status', 'completed')->count();

        $statusCounts = [
            'pending' => Order::where('status', 'pending')->count(),
            'paid' => Order::where('status', 'paid')->count(),
            'shipped' => Order::where('status', 'shipped')->count(),
            'completed' => $pesananSelesai,
            'cancelled' => Order::where('status', 'cancelled')->count(),
        ];

        $recentOrders = Order::with(['payments', 'shipment'])
            ->orderByDesc('order_date')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'totalPesanan',
            'totalNilaiPesanan',
            'totalPembayaranMasuk',
            'dalamPengiriman',
            'pesananSelesai',
            'statusCounts',
            'recentOrders'
        ));
    }
}
