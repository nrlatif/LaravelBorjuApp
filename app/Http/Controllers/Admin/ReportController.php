<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $date = $request->date ?? now()->toDateString();
        $month = $request->month ?? now()->format('Y-m');

        $dailyStats = Order::whereDate('created_at', $date)
            ->where('payment_status', 'paid')
            ->selectRaw('COUNT(*) as total_orders, SUM(total_amount) as total_revenue')
            ->first();

        $monthlyStats = Order::whereYear('created_at', substr($month, 0, 4))
            ->whereMonth('created_at', substr($month, 5, 2))
            ->where('payment_status', 'paid')
            ->selectRaw('COUNT(*) as total_orders, SUM(total_amount) as total_revenue')
            ->first();

        $topItems = \App\Models\OrderItem::with('menuItem')
            ->whereHas('order', fn ($q) => $q->whereDate('created_at', $date)->where('payment_status', 'paid'))
            ->selectRaw('menu_item_id, SUM(quantity) as total_qty, SUM(subtotal) as total_revenue')
            ->groupBy('menu_item_id')
            ->orderByDesc('total_qty')
            ->limit(10)
            ->get();

        return view('admin.reports.index', compact('dailyStats', 'monthlyStats', 'topItems', 'date', 'month'));
    }
}
