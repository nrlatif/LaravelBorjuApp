<?php

namespace App\Http\Controllers\Admin;

use App\Events\OrderPlaced;
use App\Events\OrderStatusUpdated;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderItemVariation;
use App\Models\RestaurantTable;
use App\Models\Setting;
use App\Models\VariationOption;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PosController extends Controller
{
    public function index(): View
    {
        $categories = Category::with(['availableMenuItems.variations.options'])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $tables = RestaurantTable::where('is_active', true)
            ->orderBy('number')
            ->get();

        // Convert menu items into ID-keyed object for Alpine.js
        $menuItems = MenuItem::with(['variations.options'])
            ->where('is_available', true)
            ->get()
            ->keyBy('id');

        $qrisImage = Setting::get('qris_image');

        return view('admin.pos.index', compact('categories', 'tables', 'menuItems', 'qrisImage'));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'table_id' => 'required|exists:restaurant_tables,id',
            'customer_name' => 'required|string|max:100',
            'customer_phone' => 'nullable|string|max:20',
            'customer_note' => 'nullable|string',
            'payment_method' => 'required|in:cash,qris',
            'process_payment' => 'required|boolean',
            'items' => 'required|array|min:1',
            'items.*.menu_item_id' => 'required|exists:menu_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.item_note' => 'nullable|string',
            'items.*.variation_option_ids' => 'nullable|array',
            'items.*.variation_option_ids.*' => 'exists:variation_options,id',
        ]);

        $totalAmount = 0;
        $orderItemsData = [];

        foreach ($validated['items'] as $itemData) {
            $menuItem = MenuItem::findOrFail($itemData['menu_item_id']);
            $unitPrice = $menuItem->price;
            $variationOptions = [];

            if (! empty($itemData['variation_option_ids'])) {
                $options = VariationOption::whereIn('id', $itemData['variation_option_ids'])->get();
                foreach ($options as $option) {
                    $unitPrice += $option->price_addition;
                    $variationOptions[] = $option;
                }
            }

            $subtotal = $unitPrice * $itemData['quantity'];
            $totalAmount += $subtotal;

            $orderItemsData[] = [
                'menu_item' => $menuItem,
                'quantity' => $itemData['quantity'],
                'unit_price' => $unitPrice,
                'subtotal' => $subtotal,
                'item_note' => $itemData['item_note'] ?? null,
                'variation_options' => $variationOptions,
            ];
        }

        $isPaid = $validated['process_payment'];

        $order = Order::create([
            'table_id' => $validated['table_id'],
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'] ?? null,
            'customer_note' => $validated['customer_note'] ?? null,
            'total_amount' => $totalAmount,
            'payment_method' => $validated['payment_method'],
            'payment_status' => $isPaid ? 'paid' : 'unpaid',
            'paid_at' => $isPaid ? now() : null,
            'status' => $isPaid ? 'completed' : 'confirmed',
            'served_by' => auth()->id(),
        ]);

        foreach ($orderItemsData as $itemData) {
            $orderItem = OrderItem::create([
                'order_id' => $order->id,
                'menu_item_id' => $itemData['menu_item']->id,
                'quantity' => $itemData['quantity'],
                'unit_price' => $itemData['unit_price'],
                'subtotal' => $itemData['subtotal'],
                'item_note' => $itemData['item_note'],
            ]);

            foreach ($itemData['variation_options'] as $option) {
                OrderItemVariation::create([
                    'order_item_id' => $orderItem->id,
                    'variation_option_id' => $option->id,
                    'label' => $option->label,
                    'price_addition' => $option->price_addition,
                ]);
            }
        }

        if ($isPaid) {
            try {
                broadcast(new OrderStatusUpdated($order));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning('OrderStatusUpdated broadcast failed: ' . $e->getMessage());
            }

            return response()->json([
                'success' => true,
                'redirect_url' => route('admin.orders.receipt', ['order' => $order->id, 'from' => 'pos']),
            ]);
        } else {
            try {
                broadcast(new OrderPlaced($order));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning('OrderPlaced broadcast failed: ' . $e->getMessage());
            }

            return response()->json([
                'success' => true,
                'redirect_url' => route('admin.orders.show', $order->id),
            ]);
        }
    }
}
