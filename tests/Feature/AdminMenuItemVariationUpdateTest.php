<?php

use App\Models\Category;
use App\Models\ItemVariation;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderItemVariation;
use App\Models\RestaurantTable;
use App\Models\User;
use App\Models\VariationOption;
use Illuminate\Support\Str;

test('admin can update menu item attributes and options in-place when it has active orders', function () {
    $user = User::factory()->admin()->create();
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

    $variation = ItemVariation::create([
        'menu_item_id' => $menuItem->id,
        'name' => 'Level Pedas',
        'type' => 'radio',
        'is_required' => true,
        'sort_order' => 0,
    ]);

    $option1 = VariationOption::create([
        'item_variation_id' => $variation->id,
        'label' => 'Pedas',
        'price_addition' => 0,
        'sort_order' => 0,
    ]);

    $option2 = VariationOption::create([
        'item_variation_id' => $variation->id,
        'label' => 'Tidak Pedas',
        'price_addition' => 0,
        'sort_order' => 1,
    ]);

    $table = RestaurantTable::create([
        'number' => 1,
        'name' => 'Meja 1',
        'qr_token' => (string) Str::uuid(),
    ]);

    $order = Order::create([
        'table_id' => $table->id,
        'session_token' => (string) Str::uuid(),
        'customer_name' => 'Budi',
        'customer_phone' => '08123456789',
        'total_amount' => 15000,
        'status' => 'pending',
    ]);

    $orderItem = OrderItem::create([
        'order_id' => $order->id,
        'menu_item_id' => $menuItem->id,
        'quantity' => 1,
        'unit_price' => 15000,
        'subtotal' => 15000,
    ]);

    $orderItemVariation = OrderItemVariation::create([
        'order_item_id' => $orderItem->id,
        'variation_option_id' => $option1->id,
        'label' => 'Pedas',
        'price_addition' => 0,
    ]);

    // Perform PUT request to update the menu item name and price, but keeping variations (with their IDs)
    $response = $this
        ->actingAs($user)
        ->put(route('admin.menu-items.update', $menuItem), [
            'category_id' => $category->id,
            'name' => 'Nasi Goreng Super',
            'description' => 'Updated description',
            'price' => 17000,
            'is_available' => '1',
            'sort_order' => 1,
            'variations' => [
                [
                    'id' => $variation->id,
                    'name' => 'Level Pedas',
                    'type' => 'radio',
                    'is_required' => '1',
                    'options' => [
                        [
                            'id' => $option1->id,
                            'label' => 'Pedas Banget', // Rename option
                            'price_addition' => 1000, // Change price addition
                        ],
                        [
                            'id' => $option2->id,
                            'label' => 'Tidak Pedas',
                            'price_addition' => 0,
                        ],
                    ],
                ],
            ],
        ]);

    $response->assertSessionHasNoErrors();
    $response->assertRedirect(route('admin.menu-items.index'));

    $menuItem->refresh();
    expect($menuItem->name)->toBe('Nasi Goreng Super')
        ->and((float) $menuItem->price)->toBe(17000.0);

    // Verify option 1 was updated in-place (same ID, new label)
    $option1->refresh();
    expect($option1->label)->toBe('Pedas Banget')
        ->and((float) $option1->price_addition)->toBe(1000.0);
});

test('admin gets validation error when attempting to delete a variation option that is used in an active order', function () {
    $user = User::factory()->admin()->create();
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

    $variation = ItemVariation::create([
        'menu_item_id' => $menuItem->id,
        'name' => 'Level Pedas',
        'type' => 'radio',
        'is_required' => true,
        'sort_order' => 0,
    ]);

    $option1 = VariationOption::create([
        'item_variation_id' => $variation->id,
        'label' => 'Pedas',
        'price_addition' => 0,
        'sort_order' => 0,
    ]);

    $table = RestaurantTable::create([
        'number' => 1,
        'name' => 'Meja 1',
        'qr_token' => (string) Str::uuid(),
    ]);

    $order = Order::create([
        'table_id' => $table->id,
        'session_token' => (string) Str::uuid(),
        'customer_name' => 'Budi',
        'customer_phone' => '08123456789',
        'total_amount' => 15000,
        'status' => 'pending',
    ]);

    $orderItem = OrderItem::create([
        'order_id' => $order->id,
        'menu_item_id' => $menuItem->id,
        'quantity' => 1,
        'unit_price' => 15000,
        'subtotal' => 15000,
    ]);

    $orderItemVariation = OrderItemVariation::create([
        'order_item_id' => $orderItem->id,
        'variation_option_id' => $option1->id,
        'label' => 'Pedas',
        'price_addition' => 0,
    ]);

    // Try to update MenuItem but omitting the variation completely (which deletes it)
    $response = $this
        ->actingAs($user)
        ->from(route('admin.menu-items.edit', $menuItem))
        ->put(route('admin.menu-items.update', $menuItem), [
            'category_id' => $category->id,
            'name' => 'Nasi Goreng Super',
            'price' => 17000,
            'is_available' => '1',
            'sort_order' => 1,
            'variations' => [], // Empty variations, trying to delete $variation and $option1
        ]);

    $response->assertRedirect(route('admin.menu-items.edit', $menuItem));
    $response->assertSessionHasErrors(['variations']);
});

test('admin gets session error when attempting to delete a menu item that is used in an active order', function () {
    $user = User::factory()->admin()->create();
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

    $table = RestaurantTable::create([
        'number' => 1,
        'name' => 'Meja 1',
        'qr_token' => (string) Str::uuid(),
    ]);

    $order = Order::create([
        'table_id' => $table->id,
        'session_token' => (string) Str::uuid(),
        'customer_name' => 'Budi',
        'customer_phone' => '08123456789',
        'total_amount' => 15000,
        'status' => 'pending',
    ]);

    $orderItem = OrderItem::create([
        'order_id' => $order->id,
        'menu_item_id' => $menuItem->id,
        'quantity' => 1,
        'unit_price' => 15000,
        'subtotal' => 15000,
    ]);

    $response = $this
        ->actingAs($user)
        ->from(route('admin.menu-items.index'))
        ->delete(route('admin.menu-items.destroy', $menuItem));

    $response->assertRedirect(route('admin.menu-items.index'));
    $response->assertSessionHas('error');
    expect(MenuItem::find($menuItem->id))->not->toBeNull();
});

test('admin can delete the menu photo and revert to the default placeholder image', function () {
    Storage::fake('public');

    $user = User::factory()->admin()->create();
    $category = Category::create([
        'name' => 'Makanan',
        'sort_order' => 1,
    ]);

    $menuItem = MenuItem::create([
        'category_id' => $category->id,
        'name' => 'Nasi Goreng',
        'price' => 15000,
        'image_path' => 'menu/dummy-image.webp',
        'is_available' => true,
        'sort_order' => 1,
    ]);

    Storage::disk('public')->put('menu/dummy-image.webp', 'image content');

    $response = $this
        ->actingAs($user)
        ->put(route('admin.menu-items.update', $menuItem), [
            'category_id' => $category->id,
            'name' => 'Nasi Goreng',
            'price' => 15000,
            'is_available' => '1',
            'sort_order' => 1,
            'delete_image' => '1',
        ]);

    $response->assertSessionHasNoErrors();
    $response->assertRedirect(route('admin.menu-items.index'));

    $menuItem->refresh();
    expect($menuItem->image_path)->toBeNull();
    expect($menuItem->image_url)->toBe(asset('images/menu-placeholder.png'));
    Storage::disk('public')->assertMissing('menu/dummy-image.webp');
});
