<?php

use App\Events\OrderPlaced;
use App\Events\OrderStatusUpdated;
use App\Models\Order;
use App\Models\RestaurantTable;
use App\Models\User;

test('order events use echo aliases expected by reverb listeners', function () {
    $table = RestaurantTable::create([
        'number' => 1,
        'name' => 'Meja 1',
    ]);

    $order = Order::create([
        'table_id' => $table->id,
        'customer_name' => 'Test User',
        'customer_phone' => '08123456789',
        'total_amount' => 15000,
    ]);

    expect((new OrderPlaced($order))->broadcastAs())->toBe('OrderPlaced')
        ->and((new OrderStatusUpdated($order))->broadcastAs())->toBe('OrderStatusUpdated');
});

test('admin order screens listen for order broadcasts and keep polling fallback', function () {
    $this->withoutVite();

    $user = User::factory()->admin()->create();

    $ordersResponse = $this->actingAs($user)->get(route('admin.orders.index'));
    $dashboardResponse = $this->actingAs($user)->get(route('admin.dashboard'));

    $ordersResponse
        ->assertOk()
        ->assertSee(".listen('.OrderPlaced'", false)
        ->assertSee(".listen('.OrderStatusUpdated'", false)
        ->assertSee('setInterval(() => this.fetchOrders(), 45000)', false);

    $dashboardResponse
        ->assertOk()
        ->assertSee(".listen('.OrderPlaced'", false)
        ->assertSee(".listen('.OrderStatusUpdated'", false);
});
