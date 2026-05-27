<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\RestaurantTable;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): \Illuminate\View\View
    {
        $today = now()->toDateString();

        $todayOrders = Order::whereDate('created_at', $today);

        $stats = [
            'total_orders_today' => (clone $todayOrders)->count(),
            'revenue_today' => (clone $todayOrders)->where('payment_status', 'paid')->sum('total_amount'),
            'active_menu_items' => MenuItem::where('is_available', true)->count(),
            'active_tables' => RestaurantTable::where('is_active', true)->count(),
        ];

        $recentOrders = Order::with(['table', 'items'])
            ->whereDate('created_at', $today)
            ->latest()
            ->limit(10)
            ->get();

        $ordersByStatus = Order::selectRaw('status, count(*) as count')
            ->whereDate('created_at', $today)
            ->groupBy('status')
            ->pluck('count', 'status');

        return view('admin.dashboard', compact('stats', 'recentOrders', 'ordersByStatus'));
    }
}
