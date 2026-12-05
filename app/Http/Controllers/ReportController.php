<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $query = Order::with(['payments', 'shipment'])
            ->orderByDesc('order_date')
            ->orderByDesc('id');

        if ($startDate) {
            $query->whereDate('order_date', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('order_date', '<=', $endDate);
        }

        $orders = $query->get();

        $totalOrders = $orders->count();
        $totalOrderAmount = $orders->where('status', '!=', 'cancelled')->sum('total_amount');
        $totalVerifiedPayments = $orders->sum(function ($order) {
            return $order->payments->where('status', 'verified')->sum('amount');
        });
        $totalDelivered = $orders->filter(function ($order) {
            return $order->shipment && $order->shipment->status === 'delivered';
        })->count();

        return view('reports.index', compact(
            'orders',
            'startDate',
            'endDate',
            'totalOrders',
            'totalOrderAmount',
            'totalVerifiedPayments',
            'totalDelivered'
        ));
    }
}
