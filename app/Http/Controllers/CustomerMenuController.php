<?php

namespace App\Http\Controllers;

use App\Events\OrderPlaced;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderItemVariation;
use App\Models\RestaurantTable;
use App\Models\VariationOption;
use App\Services\Midtrans\SnapClient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CustomerMenuController extends Controller
{
    public function __construct(private readonly SnapClient $snapClient) {}

    public function show(string $token): View
    {
        $table = RestaurantTable::where('qr_token', $token)
            ->where('is_active', true)
            ->firstOrFail();

        $categories = Category::with(['availableMenuItems.variations.options'])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $menuItems = $categories
            ->flatMap(fn (Category $category) => $category->availableMenuItems)
            ->mapWithKeys(fn (MenuItem $menuItem) => [
                $menuItem->id => [
                    'id' => $menuItem->id,
                    'name' => $menuItem->name,
                    'price' => (float) $menuItem->price,
                    'image_url' => $menuItem->image_url,
                    'variations' => $menuItem->variations
                        ->map(fn ($variation) => [
                            'id' => $variation->id,
                            'name' => $variation->name,
                            'type' => $variation->type,
                            'is_required' => $variation->is_required,
                            'options' => $variation->options
                                ->map(fn ($option) => [
                                    'id' => $option->id,
                                    'label' => $option->label,
                                    'price_addition' => (float) $option->price_addition,
                                ])
                                ->values()
                                ->all(),
                        ])
                        ->values()
                        ->all(),
                ],
            ])
            ->all();

        $midtransEnabled = filled(config('services.midtrans.client_key'))
            && filled(config('services.midtrans.server_key'));

        $qrisImage = \App\Models\Setting::get('qris_image');

        return view('menu.show', compact('table', 'categories', 'menuItems', 'midtransEnabled', 'qrisImage'));
    }

    public function store(Request $request, string $token): RedirectResponse|JsonResponse
    {
        $table = RestaurantTable::where('qr_token', $token)
            ->where('is_active', true)
            ->firstOrFail();

        $validated = $request->validate([
            'customer_name' => 'required|string|max:100',
            'customer_phone' => 'required|string|max:20',
            'customer_note' => 'nullable|string|max:500',
            'payment_method' => 'required|in:cash,qris',
            'items' => 'required|array|min:1',
            'items.*.menu_item_id' => 'required|exists:menu_items,id',
            'items.*.quantity' => 'required|integer|min:1|max:99',
            'items.*.item_note' => 'nullable|string|max:200',
            'items.*.variation_option_ids' => 'nullable|array',
            'items.*.variation_option_ids.*' => 'exists:variation_options,id',
        ]);

        $totalAmount = 0;
        $orderItemsData = [];

        foreach ($validated['items'] as $itemData) {
            $menuItem = MenuItem::findOrFail($itemData['menu_item_id']);

            $unitPrice = $menuItem->price;
            $variationOptions = [];

            foreach ($itemData['variation_option_ids'] ?? [] as $optionId) {
                $option = VariationOption::findOrFail($optionId);
                $unitPrice += $option->price_addition;
                $variationOptions[] = $option;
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

        $order = Order::create([
            'table_id' => $table->id,
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'customer_note' => $validated['customer_note'] ?? null,
            'total_amount' => $totalAmount,
            'payment_method' => $validated['payment_method'],
            'status' => 'pending',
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

        $order->load(['table', 'items']);

        if ($validated['payment_method'] === 'midtrans') {
            $order->update([
                'midtrans_order_id' => 'BORJU-' . $order->id . '-' . Str::upper(Str::random(8)),
            ]);

            $snapTransaction = $this->snapClient->createTransaction($order);

            $order->update([
                'midtrans_snap_token' => $snapTransaction['token'],
            ]);

            try {
                broadcast(new OrderPlaced($order));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning('OrderPlaced broadcast failed: ' . $e->getMessage());
            }

            return response()->json([
                'snap_token' => $snapTransaction['token'],
                'redirect_url' => $snapTransaction['redirect_url'],
                'status_url' => route('menu.status', [$token, $order->id]),
            ]);
        }

        try {
            broadcast(new OrderPlaced($order));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning('OrderPlaced broadcast failed: ' . $e->getMessage());
        }

        return redirect()->route('menu.status', [$token, $order->id])
            ->with('success', 'Pesanan berhasil dikirim! Mohon tunggu konfirmasi dari kasir.');
    }

    public function status(Request $request, string $token, Order $order): View
    {
        $table = RestaurantTable::where('qr_token', $token)->firstOrFail();

        abort_if($order->table_id !== $table->id, 403);

        $order->load(['items.menuItem', 'items.variations']);

        return view('menu.status', compact('table', 'order'));
    }

    public function receipt(string $token, Order $order): View
    {
        $table = RestaurantTable::where('qr_token', $token)->firstOrFail();

        abort_if($order->table_id !== $table->id, 403);

        $order->load(['table', 'items.menuItem', 'items.variations']);

        return view('menu.receipt', compact('table', 'order'));
    }

    public function history(Request $request, string $token): JsonResponse
    {
        $table = RestaurantTable::where('qr_token', $token)
            ->where('is_active', true)
            ->firstOrFail();

        $orderIds = $request->input('order_ids', []);

        $orders = Order::with(['items.menuItem', 'table'])
            ->where('table_id', $table->id)
            ->whereIn('id', $orderIds)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($orders->map(fn (Order $order) => [
            'id' => $order->id,
            'date' => $order->created_at->format('d M Y, H:i'),
            'total' => $order->formatted_total,
            'total_raw' => (float) $order->total_amount,
            'status' => $order->status,
            'status_label' => $order->status_label,
            'items_summary' => $order->items->map(fn ($i) => ($i->menuItem->name ?? 'Menu') . ' (' . $i->quantity . 'x)')->implode(', '),
            'status_url' => route('menu.status', [$token, $order->id]),
            'receipt_url' => route('menu.receipt', [$token, $order->id]),
        ]));
    }
}
