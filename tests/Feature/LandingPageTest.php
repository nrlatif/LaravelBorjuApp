<?php

use App\Models\User;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

test('guest sees landing page', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Kedai Sambel Borju')
        ->assertSee('Pedas')
        ->assertSee('Cerita Kami')
        ->assertSee('Sajian Unggulan');
});

test('authenticated admin redirects to dashboard', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)
        ->get('/')
        ->assertRedirect(route('dashboard'));
});
