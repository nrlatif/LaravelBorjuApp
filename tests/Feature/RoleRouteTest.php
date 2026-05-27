<?php

use App\Models\User;

test('guests see landing page on root', function () {
    $response = $this->get('/');

    $response->assertOk();
});

test('admin dashboard entry redirects to admin dashboard', function () {
    $user = User::factory()->admin()->create();

    $response = $this->actingAs($user)->get('/dashboard');

    $response->assertRedirect(route('admin.dashboard', absolute: false));
});
