<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pesanan #{{ $order->id }} - Kedai Sambel Borju</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&family=Montserrat:wght@600;700;800&display=swap" rel="stylesheet">
    <!-- Favicon / Page Tab Icon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo-b.png') }}?v=2">

    <!-- SEO & Open Graph Meta Tags -->
    <meta property="og:title" content="Status Pesanan #{{ $order->id }} - Kedai Sambel Borju">
    <meta property="og:description" content="Pantau status penyajian pesanan Anda secara real-time di Kedai Sambel Borju.">
    <meta property="og:image" content="{{ asset('images/logo-b.png') }}">
    <meta property="og:type" content="website">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Status Pesanan #{{ $order->id }} - Kedai Sambel Borju">
    <meta name="twitter:description" content="Pantau status penyajian pesanan Anda secara real-time di Kedai Sambel Borju.">
    <meta name="twitter:image" content="{{ asset('images/logo-b.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans bg-borju-50 min-h-screen" x-data="statusApp()">

    <div class="max-w-lg mx-auto px-4 py-8">
        {{-- Header --}}
        <div class="text-center mb-8">
        <div class="w-16 h-16 rounded-lg bg-borju-600 flex items-center justify-center font-black text-white text-3xl mx-auto mb-4">B</div>
        <h1 class="text-2xl font-extrabold text-gray-900 mt-3">Pesanan Diterima</h1>
            <p class="text-gray-500 mt-1">Halo, <strong>{{ $order->customer_name }}</strong>!</p>
        </div>

        {{-- Status Card --}}
        <div class="p-6 mb-4 bg-white border border-gray-200 rounded-lg shadow-sm">
            <div class="text-center mb-6">
                <p x-text="statusLabel" class="text-xl font-extrabold text-gray-900 transition-all duration-300"></p>
                <p class="text-gray-400 text-sm mt-1">{{ $table->name }} - #{{ $order->id }}</p>
                <p class="text-gray-500 text-sm mt-3">
                    Pembayaran:
                    <span class="text-xs font-medium me-2 px-2.5 py-0.5 rounded-sm bg-borju-100 text-borju-700">
                        {{ match ($order->payment_method) {
                            'qris' => 'QRIS',
                            'midtrans' => 'Midtrans Sandbox',
                            default => 'Tunai di Kasir',
                        } }}
                    </span>
                </p>
            </div>

            {{-- Progress Steps --}}
            <div class="flex items-center justify-between relative">
                <div class="absolute inset-x-0 top-3.5 h-1 bg-gray-100 -z-0"></div>
                <div class="absolute inset-x-0 top-3.5 h-1 bg-borju-500 -z-0 transition-all duration-700"
                     :style="'width: ' + progressPercent + '%'"></div>
                @php $steps = ['pending'=>'Menunggu','confirmed'=>'Dikonfirmasi','ready'=>'Siap'] @endphp
                @foreach($steps as $s => $lbl)
                    <div class="flex flex-col items-center gap-1 z-10">
                        <div class="w-7 h-7 rounded-full border-2 transition-all duration-300 flex items-center justify-center text-xs font-bold"
                             :class="isStepDone('{{ $s }}') ? 'bg-borju-600 border-borju-600 text-white' : 'bg-white border-gray-200 text-gray-300'">
                            <span x-show="isStepDone('{{ $s }}')" class="w-2 h-2 rounded-full bg-current"></span>
                        </div>
                        <span class="text-xs text-gray-500 font-medium whitespace-nowrap">{{ $lbl }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Order Items --}}
        <div class="mb-4 overflow-hidden bg-white border border-gray-200 rounded-lg shadow-sm">
            <div class="px-5 py-4 border-b border-gray-100">
                <h2 class="font-bold text-gray-900">Detail Pesanan</h2>
            </div>
            <div class="divide-y divide-gray-50">
                @foreach($order->items as $item)
                    <div class="px-5 py-3 flex justify-between items-start">
                        <div>
                            <p class="font-semibold text-gray-900 text-sm">{{ $item->menuItem->name ?? '-' }}</p>
                            @foreach($item->variations as $v)
                                <span class="inline-block text-xs font-medium bg-borju-100 text-borju-700 px-2.5 py-0.5 rounded-sm mt-0.5 mr-1">{{ $v->label }}</span>
                            @endforeach
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-gray-400">{{ $item->quantity }} x Rp {{ number_format($item->unit_price, 0, ',', '.') }}</p>
                            <p class="font-bold text-gray-900 text-sm">{{ $item->formatted_subtotal }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="px-5 py-3 bg-gray-50 flex justify-between">
                <span class="font-bold text-gray-700">Total</span>
                <span class="font-extrabold text-borju-700">{{ $order->formatted_total }}</span>
            </div>
        </div>

        <div class="space-y-3">
            <a href="{{ route('menu.receipt', [$table->qr_token, $order->id]) }}" class="block w-full text-center text-white bg-gray-700 hover:bg-gray-800 focus:ring-4 focus:outline-none focus:ring-gray-200 font-bold rounded-lg text-sm px-5 py-4">
                Cetak Bukti Pesanan
            </a>
            <a href="{{ route('menu.show', $table->qr_token) }}" class="block w-full text-center text-white bg-borju-600 hover:bg-borju-700 focus:ring-4 focus:outline-none focus:ring-borju-200 font-bold rounded-lg text-sm px-5 py-4">
                + Pesan Lagi
            </a>
            <a href="{{ route('menu.show', [$table->qr_token, 'category' => 'riwayat']) }}" class="block w-full text-center text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 focus:ring-4 focus:outline-none focus:ring-gray-100 font-bold rounded-lg text-sm px-5 py-4">
                Kembali ke Riwayat Pesanan
            </a>
        </div>
    </div>

    <script>
    window.statusApp = function statusApp() {
        const statusOrder = ['pending','confirmed','ready','completed','cancelled'];
        const labels = { pending:'Menunggu Konfirmasi', confirmed:'Pesanan Dikonfirmasi', ready:'Siap Disajikan', completed:'Selesai', cancelled:'Dibatalkan' };
        const doneSteps = { pending:[], confirmed:['pending'], ready:['pending','confirmed'] };

        return {
            currentStatus: '{{ $order->status }}',
            orderId: {{ $order->id }},
            token: '{{ $table->qr_token }}',
            
            get statusLabel() { return labels[this.currentStatus] ?? ''; },
            get progressPercent() {
                const idx = statusOrder.indexOf(this.currentStatus);
                return Math.min(100, (idx / 2) * 100);
            },
            isStepDone(step) {
                return (doneSteps[this.currentStatus] ?? []).includes(step) || this.currentStatus === step;
            },

            async fetchOrderStatus() {
                try {
                    const res = await fetch(`/menu/${this.token}/status/${this.orderId}`, {
                        headers: {
                            'Accept': 'text/html',
                            'X-Requested-With': 'XMLHttpRequest',
                        }
                    });
                    if (res.ok) {
                        const html = await res.text();
                        const parser = new DOMParser();
                        const newDoc = parser.parseFromString(html, 'text/html');
                        
                        const newContainer = newDoc.querySelector('.max-w-lg');
                        const currentContainer = document.querySelector('.max-w-lg');
                        if (newContainer && currentContainer) {
                            currentContainer.innerHTML = newContainer.innerHTML;
                        }
                        
                        const statusMatch = html.match(/currentStatus:\s*'([^']+)'/);
                        if (statusMatch && statusMatch[1] !== this.currentStatus) {
                            this.currentStatus = statusMatch[1];
                        }
                    }
                } catch (error) {
                    console.error('Error fetching order status:', error);
                }
            },

            init() {
                if (window.Echo) {
                    Echo.channel('order.{{ $order->id }}').listen('.OrderStatusUpdated', (e) => {
                        this.currentStatus = e.status;
                        this.fetchOrderStatus();
                        if (e.status === 'ready') {
                            if ('Notification' in window && Notification.permission === 'granted') {
                                new Notification('Pesanan siap!', { body: 'Pesanan kamu di {{ $table->name }} sudah siap disajikan!' });
                            }
                        }
                    });
                }

                // Fallback polling every 45 seconds in case WebSocket fails
                setInterval(() => this.fetchOrderStatus(), 45000);
            }
        }
    }

    // Clean up all script tags from DOM after page is fully loaded to hide them from Inspect Element
    window.addEventListener('load', () => {
        document.querySelectorAll('script').forEach(s => s.remove());
    });

    // Clean up this script tag from DOM after parsing
    if (document.currentScript) {
        document.currentScript.remove();
    }
    </script>
</body>
</html>
