<?php

namespace App\Http\Controllers;

use App\Events\OrderStatusUpdated;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MidtransController extends Controller
{
    public function notification(Request $request): JsonResponse
    {
        $payload = $request->validate([
            'order_id' => ['required', 'string'],
            'status_code' => ['required', 'string'],
            'gross_amount' => ['required', 'string'],
            'signature_key' => ['required', 'string'],
            'transaction_status' => ['required', 'string'],
            'fraud_status' => ['nullable', 'string'],
            'payment_type' => ['nullable', 'string'],
        ]);

        abort_unless($this->signatureIsValid($payload), 403, 'Invalid Midtrans signature.');

        $order = $this->findOrder($payload['order_id']);

        abort_if($order === null, 404, 'Order not found.');

        $updates = [
            'midtrans_order_id' => $payload['order_id'],
            'payment_method' => 'midtrans',
        ];

        if ($this->isPaid($payload)) {
            $updates['payment_status'] = 'paid';
            $updates['paid_at'] = $order->paid_at ?? now();
        }

        if (in_array($payload['transaction_status'], ['cancel', 'deny', 'expire'], true)) {
            $updates['status'] = 'cancelled';
        }

        $order->update($updates);
        $order->load('table');

        try {
            broadcast(new OrderStatusUpdated($order))->toOthers();
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning('OrderStatusUpdated broadcast failed in Midtrans webhook: ' . $e->getMessage());
        }

        return response()->json(['success' => true]);
    }

    public function finish(Request $request): RedirectResponse
    {
        return $this->redirectToOrderStatus($request)
            ?? redirect('/')->with('success', 'Pembayaran berhasil diproses.');
    }

    public function unfinish(Request $request): RedirectResponse
    {
        return $this->redirectToOrderStatus($request)
            ?? redirect('/')->with('success', 'Pembayaran belum selesai.');
    }

    public function error(Request $request): RedirectResponse
    {
        return $this->redirectToOrderStatus($request)
            ?? redirect('/')->withErrors(['payment' => 'Pembayaran gagal diproses.']);
    }

    /**
     * @param  array{order_id: string, status_code: string, gross_amount: string, signature_key: string}  $payload
     */
    private function signatureIsValid(array $payload): bool
    {
        $serverKey = (string) config('services.midtrans.server_key');

        $signature = hash('sha512', $payload['order_id'].$payload['status_code'].$payload['gross_amount'].$serverKey);

        return hash_equals($signature, $payload['signature_key']);
    }

    /**
     * @param  array{transaction_status: string, fraud_status?: string|null}  $payload
     */
    private function isPaid(array $payload): bool
    {
        if ($payload['transaction_status'] === 'settlement') {
            return true;
        }

        return $payload['transaction_status'] === 'capture'
            && ($payload['fraud_status'] ?? null) === 'accept';
    }

    private function redirectToOrderStatus(Request $request): ?RedirectResponse
    {
        $midtransOrderId = $request->string('order_id')->toString();

        if ($midtransOrderId === '') {
            return null;
        }

        $order = $this->findOrder($midtransOrderId);

        if ($order === null || $order->table === null) {
            return null;
        }

        return redirect()->route('menu.status', [$order->table->qr_token, $order->id]);
    }

    private function findOrder(string $midtransOrderId): ?Order
    {
        return Order::with('table')
            ->where('midtrans_order_id', $midtransOrderId)
            ->first();
    }
}
