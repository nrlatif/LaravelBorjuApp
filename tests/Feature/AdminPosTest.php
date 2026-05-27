<?php

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\RestaurantTable;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guests are redirected from POS pages', function () {
    $this->get(route('admin.pos.index'))
        ->assertRedirect(route('login'));

    $this->postJson(route('admin.pos.store'), [])
        ->assertStatus(401);
});

test('admin can access POS index page', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    // Seed virtual takeaway table
    $takeaway = RestaurantTable::create([
        'number' => 0,
        'name' => 'Takeaway / Bungkus',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.pos.index'))
        ->assertOk()
        ->assertSee('POS (Kasir)')
        ->assertSee('Takeaway');
});

test('admin can store dine-in unpaid order to kitchen via POS', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $table = RestaurantTable::create(['number' => 1, 'name' => 'Meja 1']);
    $category = Category::create(['name' => 'Makanan', 'sort_order' => 1]);
    $menuItem = MenuItem::create([
        'category_id' => $category->id,
        'name' => 'Nasi Goreng',
        'price' => 15000,
        'is_available' => true,
    ]);

    $this->actingAs($admin)
        ->postJson(route('admin.pos.store'), [
            'table_id' => $table->id,
            'customer_name' => 'John Doe',
            'customer_phone' => '0812345678',
            'payment_method' => 'cash',
            'process_payment' => false,
            'items' => [
                [
                    'menu_item_id' => $menuItem->id,
                    'quantity' => 2,
                ],
            ],
        ])
        ->assertOk()
        ->assertJson([
            'success' => true,
        ]);

    $order = Order::firstOrFail();
    expect($order->customer_name)->toBe('John Doe')
        ->and($order->table_id)->toBe($table->id)
        ->and($order->status)->toBe('confirmed')
        ->and($order->payment_status)->toBe('unpaid')
        ->and((float) $order->total_amount)->toBe(30000.0)
        ->and($order->served_by)->toBe($admin->id);
});

test('admin can store and pay dine-in order immediately via POS', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $table = RestaurantTable::create(['number' => 1, 'name' => 'Meja 1']);
    $category = Category::create(['name' => 'Makanan', 'sort_order' => 1]);
    $menuItem = MenuItem::create([
        'category_id' => $category->id,
        'name' => 'Nasi Goreng',
        'price' => 15000,
        'is_available' => true,
    ]);

    $response = $this->actingAs($admin)
        ->postJson(route('admin.pos.store'), [
            'table_id' => $table->id,
            'customer_name' => 'Jane Doe',
            'payment_method' => 'qris',
            'process_payment' => true,
            'items' => [
                [
                    'menu_item_id' => $menuItem->id,
                    'quantity' => 1,
                ],
            ],
        ])
        ->assertOk();

    $order = Order::firstOrFail();
    $response->assertJson([
        'success' => true,
        'redirect_url' => route('admin.orders.receipt', ['order' => $order->id, 'from' => 'pos']),
    ]);

    expect($order->customer_name)->toBe('Jane Doe')
        ->and($order->customer_phone)->toBeNull()
        ->and($order->status)->toBe('completed')
        ->and($order->payment_status)->toBe('paid')
        ->and($order->paid_at)->not->toBeNull()
        ->and((float) $order->total_amount)->toBe(15000.0);
});

test('admin can view receipt page', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $table = RestaurantTable::create(['number' => 1, 'name' => 'Meja 1']);
    $order = Order::create([
        'table_id' => $table->id,
        'customer_name' => 'Jane Doe',
        'total_amount' => 15000,
        'payment_method' => 'cash',
        'status' => 'completed',
        'payment_status' => 'paid',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.orders.receipt', $order->id))
        ->assertOk()
        ->assertSee('KEDAI SAMBEL BORJU')
        ->assertSee('Struk Pembayaran')
        ->assertSee('Jane Doe');
});
