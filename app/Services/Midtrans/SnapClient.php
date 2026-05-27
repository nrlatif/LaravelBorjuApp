<?php

namespace App\Services\Midtrans;

use App\Models\Order;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class SnapClient
{
    /**
     * @return array{token: string, redirect_url: string}
     *
     * @throws RequestException
     */
    public function createTransaction(Order $order): array
    {
        $serverKey = (string) config('services.midtrans.server_key');

        if ($serverKey === '') {
            throw new RuntimeException('Midtrans server key is not configured.');
        }

        $order->loadMissing(['items.menuItem', 'table']);

        $response = Http::acceptJson()
            ->asJson()
            ->withBasicAuth($serverKey, '')
            ->connectTimeout(5)
            ->timeout(15)
            ->retry(2, 200)
            ->post($this->endpoint(), $this->payload($order))
            ->throw()
            ->json();

        return [
            'token' => (string) $response['token'],
            'redirect_url' => (string) $response['redirect_url'],
        ];
    }

    private function endpoint(): string
    {
        return config('services.midtrans.is_production')
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(Order $order): array
    {
        return [
            'transaction_details' => [
                'order_id' => $order->midtrans_order_id,
                'gross_amount' => (int) round((float) $order->total_amount),
            ],
            'customer_details' => [
                'first_name' => $order->customer_name,
                'phone' => $order->customer_phone,
            ],
            'item_details' => $order->items->map(fn ($item) => [
                'id' => (string) $item->menu_item_id,
                'price' => (int) round((float) $item->unit_price),
                'quantity' => $item->quantity,
                'name' => mb_substr($item->menuItem->name ?? 'Menu Borju', 0, 50),
            ])->values()->all(),
            'credit_card' => [
                'secure' => true,
            ],
            'callbacks' => [
                'finish' => route('midtrans.finish', ['order_id' => $order->midtrans_order_id]),
            ],
        ];
    }
}
