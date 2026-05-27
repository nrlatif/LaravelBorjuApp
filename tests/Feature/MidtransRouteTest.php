<?php

use App\Models\Order;
use App\Models\RestaurantTable;

function midtransSignature(string $orderId, string $statusCode, string $grossAmount, string $serverKey): string
{
    return hash('sha512', $orderId.$statusCode.$grossAmount.$serverKey);
}

test('midtrans callback routes exist', function () {
    expect(route('midtrans.notification', absolute: false))->toBe('/midtrans/notification')
        ->and(route('midtrans.finish', absolute: false))->toBe('/midtrans/finish')
        ->and(route('midtrans.unfinish', absolute: false))->toBe('/midtrans/unfinish')
        ->and(route('midtrans.error', absolute: false))->toBe('/midtrans/error');
});

test('midtrans notification marks order as paid with valid signature', function () {
    config(['services.midtrans.server_key' => 'SB-Mid-server-test']);

    $table = RestaurantTable::create([
        'number' => 1,
        'name' => 'Meja 1',
    ]);

    $order = Order::create([
        'table_id' => $table->id,
        'customer_name' => 'Budi',
        'customer_phone' => '08123456789',
        'total_amount' => 30000,
        'payment_method' => 'midtrans',
        'midtrans_order_id' => 'BORJU-'.$table->id.'-001',
    ]);

    $payload = [
        'order_id' => $order->midtrans_order_id,
        'status_code' => '200',
        'gross_amount' => '30000.00',
        'transaction_status' => 'settlement',
        'payment_type' => 'bank_transfer',
        'signature_key' => midtransSignature($order->midtrans_order_id, '200', '30000.00', 'SB-Mid-server-test'),
    ];

    $this->postJson(route('midtrans.notification'), $payload)
        ->assertSuccessful()
        ->assertJson(['success' => true]);

    $order->refresh();

    expect($order->payment_status)->toBe('paid')
        ->and($order->payment_method)->toBe('midtrans')
        ->and($order->status)->toBe('pending')
        ->and($order->paid_at)->not->toBeNull();
});

test('midtrans notification rejects invalid signature', function () {
    config(['services.midtrans.server_key' => 'SB-Mid-server-test']);

    $table = RestaurantTable::create([
        'number' => 1,
        'name' => 'Meja 1',
    ]);

    $order = Order::create([
        'table_id' => $table->id,
        'customer_name' => 'Budi',
        'customer_phone' => '08123456789',
        'total_amount' => 30000,
        'midtrans_order_id' => 'BORJU-'.$table->id.'-002',
    ]);

    $this->postJson(route('midtrans.notification'), [
        'order_id' => $order->midtrans_order_id,
        'status_code' => '200',
        'gross_amount' => '30000.00',
        'transaction_status' => 'settlement',
        'signature_key' => 'bad-signature',
    ])->assertForbidden();

    expect($order->refresh()->payment_status)->toBe('unpaid');
});

test('midtrans finish redirects back to customer order status', function () {
    $table = RestaurantTable::create([
        'number' => 1,
        'name' => 'Meja 1',
    ]);

    $order = Order::create([
        'table_id' => $table->id,
        'customer_name' => 'Budi',
        'customer_phone' => '08123456789',
        'total_amount' => 30000,
        'midtrans_order_id' => 'BORJU-'.$table->id.'-003',
    ]);

    $this->get(route('midtrans.finish', ['order_id' => $order->midtrans_order_id]))
        ->assertRedirect(route('menu.status', [$table->qr_token, $order->id], absolute: false));
});
