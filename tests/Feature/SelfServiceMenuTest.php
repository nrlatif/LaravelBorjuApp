<?php

use App\Models\Category;
use App\Models\ItemVariation;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\RestaurantTable;
use App\Models\VariationOption;
use Illuminate\Support\Facades\Http;

test('self service QR menu renders dynamic available menu data', function () {
    $this->withoutVite();

    $table = RestaurantTable::create([
        'number' => 1,
        'name' => 'Meja 1',
    ]);

    $category = Category::create([
        'name' => 'Makanan',
        'sort_order' => 1,
    ]);

    $menuItem = MenuItem::create([
        'category_id' => $category->id,
        'name' => 'Nasi Sambel Borju',
        'description' => 'Menu favorit',
        'price' => 15000,
        'is_available' => true,
        'sort_order' => 1,
    ]);

    MenuItem::create([
        'category_id' => $category->id,
        'name' => 'Menu Habis',
        'price' => 12000,
        'is_available' => false,
        'sort_order' => 2,
    ]);

    $variation = ItemVariation::create([
        'menu_item_id' => $menuItem->id,
        'name' => 'Level Pedas',
        'type' => 'radio',
        'is_required' => true,
        'sort_order' => 1,
    ]);

    VariationOption::create([
        'item_variation_id' => $variation->id,
        'label' => 'Pedas Level 1',
        'price_addition' => 0,
        'sort_order' => 1,
    ]);

    $response = $this->get(route('menu.show', $table->qr_token));

    $response
        ->assertOk()
        ->assertSee('Makanan')
        ->assertSee('Nasi Sambel Borju')
        ->assertSee('Menu favorit')
        ->assertSee('menuItems')
        ->assertSee('Metode pembayaran')
        ->assertSee('openVariation(menuItems[' . $menuItem->id . '])', false)
        ->assertDontSee('Menu Habis');
});

test('self service order stores selected payment method', function () {
    $table = RestaurantTable::create([
        'number' => 1,
        'name' => 'Meja 1',
    ]);

    $category = Category::create([
        'name' => 'Makanan',
        'sort_order' => 1,
    ]);

    $menuItem = MenuItem::create([
        'category_id' => $category->id,
        'name' => 'Nasi Sambel Borju',
        'price' => 15000,
        'is_available' => true,
        'sort_order' => 1,
    ]);

    $response = $this->postJson(route('menu.store', $table->qr_token), [
        'customer_name' => 'Budi',
        'customer_phone' => '08123456789',
        'payment_method' => 'qris',
        'items' => [
            [
                'menu_item_id' => $menuItem->id,
                'quantity' => 2,
            ],
        ],
    ]);

    $order = Order::firstOrFail();

    $response->assertRedirect(route('menu.status', [$table->qr_token, $order->id], absolute: false));
    expect($order->payment_method)->toBe('qris')
        ->and((float) $order->total_amount)->toBe(30000.0);
});

test('self service menu history returns correct orders json for the table', function () {
    $table1 = RestaurantTable::create([
        'number' => 1,
        'name' => 'Meja 1',
    ]);

    $table2 = RestaurantTable::create([
        'number' => 2,
        'name' => 'Meja 2',
    ]);

    $category = Category::create([
        'name' => 'Makanan',
        'sort_order' => 1,
    ]);

    $menuItem = MenuItem::create([
        'category_id' => $category->id,
        'name' => 'Nasi Goreng',
        'price' => 15000,
        'is_available' => true,
        'sort_order' => 1,
    ]);

    $order1 = Order::create([
        'table_id' => $table1->id,
        'customer_name' => 'Budi',
        'customer_phone' => '08123456789',
        'total_amount' => 15000,
        'payment_method' => 'cash',
        'status' => 'pending',
    ]);
    $order1->items()->create([
        'menu_item_id' => $menuItem->id,
        'quantity' => 1,
        'unit_price' => 15000,
        'subtotal' => 15000,
    ]);

    $order2 = Order::create([
        'table_id' => $table1->id,
        'customer_name' => 'Budi',
        'customer_phone' => '08123456789',
        'total_amount' => 30000,
        'payment_method' => 'cash',
        'status' => 'completed',
    ]);
    $order2->items()->create([
        'menu_item_id' => $menuItem->id,
        'quantity' => 2,
        'unit_price' => 15000,
        'subtotal' => 30000,
    ]);

    // Order on different table
    $order3 = Order::create([
        'table_id' => $table2->id,
        'customer_name' => 'Andi',
        'customer_phone' => '08123456780',
        'total_amount' => 15000,
        'payment_method' => 'cash',
        'status' => 'pending',
    ]);
    $order3->items()->create([
        'menu_item_id' => $menuItem->id,
        'quantity' => 1,
        'unit_price' => 15000,
        'subtotal' => 15000,
    ]);

    $response = $this->postJson(route('menu.history', $table1->qr_token), [
        'order_ids' => [$order1->id, $order2->id, $order3->id],
    ]);

    $response->assertStatus(200)
        ->assertJsonCount(2)
        ->assertJsonFragment([
            'id' => $order1->id,
            'total' => 'Rp 15.000',
            'status' => 'pending',
            'status_label' => 'Menunggu Konfirmasi',
            'items_summary' => 'Nasi Goreng (1x)',
        ])
        ->assertJsonFragment([
            'id' => $order2->id,
            'total' => 'Rp 30.000',
            'status' => 'completed',
            'status_label' => 'Selesai',
            'items_summary' => 'Nasi Goreng (2x)',
        ]);

    // Make sure order3 is NOT returned because it belongs to table2
    $data = $response->json();
    $ids = collect($data)->pluck('id');
    expect($ids)->toContain($order1->id)
        ->toContain($order2->id)
        ->not->toContain($order3->id);
});

