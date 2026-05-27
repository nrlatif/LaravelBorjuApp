<?php

namespace App\Events;

use App\Models\Order;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OrderPlaced implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Order $order) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('orders'),
            new PrivateChannel('kitchen'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'OrderPlaced';
    }

    public function broadcastWith(): array
    {
        return [
            'order_id' => $this->order->id,
            'table_name' => $this->order->table->name,
            'customer_name' => $this->order->customer_name,
            'status' => $this->order->status,
            'total_amount' => $this->order->total_amount,
            'formatted_total' => $this->order->formatted_total,
            'items_count' => $this->order->items->count(),
            'created_at' => $this->order->created_at->toISOString(),
        ];
    }
}
