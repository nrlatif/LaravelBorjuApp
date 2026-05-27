<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk #{{ $order->id }} - Kedai Sambel Borju</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Courier New', monospace; font-size: 12px; max-width: 300px; margin: 0 auto; padding: 16px; background: #fff; }
        .center { text-align: center; }
        .line { border-top: 1px dashed #000; margin: 8px 0; }
        .row { display: flex; justify-content: space-between; margin: 3px 0; }
        .bold { font-weight: bold; }
        .total { font-size: 14px; font-weight: bold; }
        @media print { body { max-width: 100%; padding: 0; margin: 0; } .no-print { display: none !important; } }
    </style>
</head>
<body>
    <div class="center bold" style="font-size:15px;">KEDAI SAMBEL BORJU</div>
    <div class="center" style="margin-top:2px; font-size:9px; color:#555; padding: 0 2px; line-height: 1.3;">Jl. Raya Cigugur No.30B, Kuningan, Kec. Kuningan, Kabupaten Kuningan, Jawa Barat 45511</div>
    <div class="center" style="margin-top:4px;">Struk Pembayaran</div>
    
    <div class="line"></div>
    <div class="row"><span>#{{ $order->id }}</span><span>{{ $order->created_at->format('d/m/Y H:i') }}</span></div>
    <div class="row"><span>Meja</span><span>{{ $order->table->name }}</span></div>
    <div class="row"><span>Kasir</span><span>{{ $order->servedBy->name ?? '-' }}</span></div>
    <div class="row"><span>Pelanggan</span><span>{{ $order->customer_name }}</span></div>
    
    <div class="line"></div>
    @foreach($order->items as $item)
        <div style="margin: 4px 0;">
            <div class="row">
                <span class="bold">{{ $item->menuItem->name ?? '(item dihapus)' }}</span>
            </div>
            <div class="row">
                <span style="padding-left:8px;">{{ $item->quantity }} x Rp {{ number_format($item->unit_price, 0, ',', '.') }}</span>
                <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
            </div>
            @foreach($item->variations as $v)
                <div style="padding-left:8px; color:#555; font-size: 11px;">+ {{ $v->label }}</div>
            @endforeach
        </div>
    @endforeach
    
    <div class="line"></div>
    <div class="row total">
        <span>TOTAL</span>
        <span>{{ $order->formatted_total }}</span>
    </div>
    <div class="row"><span>Metode</span><span>{{ strtoupper($order->payment_method) }}</span></div>
    
    <div class="line"></div>
    <div class="center" style="margin-top:8px; font-size: 11px; color:#555;">Terima kasih sudah makan di</div>
    <div class="center bold">Kedai Sambel Borju!</div>
    
    <div style="margin-top:16px; display: flex; flex-direction: column; gap: 8px;" class="no-print center">
        <button onclick="window.print()" style="background:#C0392B;color:white;border:none;padding:8px 20px;border-radius:6px;cursor:pointer;font-size:13px;width:100%;font-weight:bold;">Cetak Struk</button>
        <button onclick="if(window.opener || window.history.length === 1) { window.close(); } else { window.location.href='{{ route('admin.pos.index') }}'; }" style="display:block;background:#7f8c8d;color:white;border:none;padding:8px 20px;border-radius:6px;cursor:pointer;font-size:13px;text-align:center;width:100%;font-weight:bold;">Tutup / Kembali</button>
    </div>
    <script>
        if (window.self !== window.top) {
            const actions = document.querySelector('.no-print');
            if (actions) {
                actions.style.display = 'none';
            }
        }
    </script>
</body>
</html>
