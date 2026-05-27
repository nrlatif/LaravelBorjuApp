<?php

use App\Models\Order;
use App\Models\RestaurantTable;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->table = RestaurantTable::create([
        'number' => 1,
        'name' => 'Meja 1',
        'is_active' => true,
    ]);

    $this->order = Order::create([
        'table_id' => $this->table->id,
        'customer_name' => 'Budi',
        'customer_phone' => '08123456789',
        'total_amount' => 50000,
        'payment_method' => 'cash',
        'status' => 'pending',
    ]);
});

test('customer can view receipt page for their order', function () {
    $url = '/menu/'.$this->table->qr_token.'/receipt/'.$this->order->id;

    $this->get($url)
        ->assertOk()
        ->assertSee('Bukti Pesanan')
        ->assertSee('Budi')
        ->assertSee('Meja 1')
        ->assertSee('Cetak Bukti Pesanan')
        ->assertSee('Jl. Raya Cigugur No.30B, Kuningan');
});

test('customer cannot view receipt for order on different table', function () {
    $otherTable = RestaurantTable::create([
        'number' => 2,
        'name' => 'Meja 2',
        'is_active' => true,
    ]);

    $url = '/menu/'.$otherTable->qr_token.'/receipt/'.$this->order->id;

    $this->get($url)->assertForbidden();
});

test('status page shows print receipt button', function () {
    $url = '/menu/'.$this->table->qr_token.'/status/'.$this->order->id;

    $this->get($url)
        ->assertOk()
        ->assertSee('Cetak Bukti Pesanan');
});

test('menu page no longer shows identity modal', function () {
    $url = '/menu/'.$this->table->qr_token;

    $this->get($url)
        ->assertOk()
        ->assertDontSee('Selamat Datang')
        ->assertSee('Data Pemesan');
});
