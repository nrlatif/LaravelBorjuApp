<?php

namespace App\Http\Controllers\Admin;

use App\Events\OrderStatusUpdated;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::with(['table', 'items.menuItem'])
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->when($request->date, fn ($q) => $q->whereDate('created_at', $request->date))
            ->when($request->table_id, fn ($q) => $q->where('table_id', $request->table_id))
            ->latest()
            ->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $order->load(['table', 'items.menuItem', 'items.variations', 'servedBy']);

        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $request->validate(['status' => 'required|in:pending,confirmed,cooking,ready,completed,cancelled']);

        $order->update(['status' => $request->status]);
        try {
            broadcast(new OrderStatusUpdated($order))->toOthers();
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning('OrderStatusUpdated broadcast failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Status pesanan diperbarui.');
    }

    public function confirm(Order $order): RedirectResponse
    {
        $order->update(['status' => 'confirmed']);
        try {
            broadcast(new OrderStatusUpdated($order))->toOthers();
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning('OrderStatusUpdated broadcast failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Pesanan dikonfirmasi.');
    }

    public function pay(Request $request, Order $order): RedirectResponse
    {
        $request->validate([
            'payment_method' => 'required|in:cash,qris,midtrans',
        ]);

        $order->update([
            'payment_method' => $request->payment_method,
            'payment_status' => 'paid',
            'paid_at' => now(),
            'status' => 'completed',
            'served_by' => auth()->id(),
        ]);

        try {
            broadcast(new OrderStatusUpdated($order))->toOthers();
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning('OrderStatusUpdated broadcast failed: ' . $e->getMessage());
        }

        return redirect()->route('admin.orders.receipt', $order)->with('success', 'Pembayaran berhasil.');
    }

    public function cancel(Order $order): RedirectResponse
    {
        $order->update(['status' => 'cancelled']);
        try {
            broadcast(new OrderStatusUpdated($order))->toOthers();
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning('OrderStatusUpdated broadcast failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Pesanan dibatalkan.');
    }

    public function receipt(Order $order): View
    {
        $order->load(['table', 'items.menuItem', 'items.variations', 'servedBy']);

        return view('admin.orders.receipt', compact('order'));
    }
}
