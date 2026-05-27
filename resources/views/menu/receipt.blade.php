<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pesanan #{{ $order->id }} - Kedai Sambel Borju</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Courier New', monospace; font-size: 13px; max-width: 340px; margin: 0 auto; padding: 20px 16px; background: #f9fafb; }
        .receipt { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 24px 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        .center { text-align: center; }
        .line { border-top: 1px dashed #d1d5db; margin: 10px 0; }
        .row { display: flex; justify-content: space-between; margin: 4px 0; }
        .bold { font-weight: bold; }
        .total { font-size: 15px; font-weight: bold; }
        .status-badge {
            display: inline-block; padding: 4px 12px; border-radius: 20px;
            font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;
        }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-confirmed { background: #dbeafe; color: #1e40af; }
        .status-cooking { background: #ede9fe; color: #6d28d9; }
        .status-ready { background: #d1fae5; color: #065f46; }
        .status-completed { background: #f3f4f6; color: #374151; }
        .status-cancelled { background: #fee2e2; color: #991b1b; }
        .btn { display: block; width: 100%; border: none; padding: 12px 20px; border-radius: 10px; cursor: pointer; font-size: 14px; font-weight: 600; font-family: 'Poppins', sans-serif; text-align: center; text-decoration: none; transition: opacity 0.2s; }
        .btn:hover { opacity: 0.9; }
        .btn-print { background: #C0392B; color: white; }
        .btn-back { background: #f3f4f6; color: #374151; margin-top: 8px; }
        .actions { margin-top: 16px; }
        @media print {
            body { background: white; padding: 0; }
            .receipt { box-shadow: none; border: none; border-radius: 0; padding: 16px; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="center bold" style="font-size: 16px;">KEDAI SAMBEL BORJU</div>
        <div class="center" style="margin-top: 2px; font-size: 11px; color: #6b7280; padding: 0 4px; line-height: 1.4;">Jl. Raya Cigugur No.30B, Kuningan, Kec. Kuningan, Kabupaten Kuningan, Jawa Barat 45511</div>
        <div class="center" style="margin-top: 4px; font-size: 12px; color: #6b7280;">Bukti Pesanan</div>
        <div class="line"></div>

        <div class="row"><span>#{{ $order->id }}</span><span>{{ $order->created_at->format('d/m/Y H:i') }}</span></div>
        <div class="row"><span>Meja</span><span>{{ $order->table->name }}</span></div>
        <div class="row"><span>Pelanggan</span><span>{{ $order->customer_name }}</span></div>
        @if($order->customer_phone)
            <div class="row"><span>HP</span><span>{{ $order->customer_phone }}</span></div>
        @endif
        <div class="row">
            <span>Status</span>
            <span class="status-badge status-{{ $order->status }}">{{ $order->status_label }}</span>
        </div>
        <div class="line"></div>

        @foreach($order->items as $item)
            <div style="margin: 6px 0;">
                <div class="row">
                    <span class="bold">{{ $item->menuItem->name ?? '(item dihapus)' }}</span>
                </div>
                <div class="row">
                    <span style="padding-left: 8px;">{{ $item->quantity }} x Rp {{ number_format($item->unit_price, 0, ',', '.') }}</span>
                    <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                </div>
                @foreach($item->variations as $v)
                    <div style="padding-left: 8px; color: #6b7280; font-size: 11px;">+ {{ $v->label }}</div>
                @endforeach
            </div>
        @endforeach

        <div class="line"></div>
        <div class="row total">
            <span>TOTAL</span>
            <span>{{ $order->formatted_total }}</span>
        </div>
        <div class="row">
            <span>Pembayaran</span>
            <span>{{ match($order->payment_method) { 'qris' => 'QRIS', 'midtrans' => 'Midtrans', default => 'Tunai' } }}</span>
        </div>

        @if($order->customer_note)
            <div class="line"></div>
            <div style="font-size: 11px; color: #6b7280;">
                <span class="bold">Catatan:</span> {{ $order->customer_note }}
            </div>
        @endif

        <div class="line"></div>
        <div class="center" style="margin-top: 8px; font-size: 11px; color: #9ca3af;">Terima kasih sudah makan di</div>
        <div class="center bold" style="font-size: 13px;">Kedai Sambel Borju!</div>
    </div>

    <div class="actions no-print">
        <button onclick="window.print()" class="btn btn-print">Cetak Bukti Pesanan</button>
        <a href="{{ route('menu.status', [$table->qr_token, $order->id]) }}" class="btn btn-back">Kembali ke Status</a>
        <a href="{{ route('menu.show', [$table->qr_token, 'category' => 'riwayat']) }}" class="btn btn-back">Kembali ke Riwayat</a>
    </div>
</body>
</html>
