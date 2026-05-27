<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// Admin and kitchen private channels
Broadcast::channel('orders', function ($user) {
    return in_array($user->role, ['admin', 'kitchen']);
});

Broadcast::channel('kitchen', function ($user) {
    return in_array($user->role, ['admin', 'kitchen']);
});

// Public channel for customer to track their order status (no auth)
// Customer listens to this public channel
Broadcast::channel('order.{orderId}', function ($user, $orderId) {
    return true; // public readable — customer uses this to track status
});
