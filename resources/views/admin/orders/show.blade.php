@extends('admin.layout')
@section('title', 'Detail Pesanan #'.$order->id)
@section('page-title', 'Detail Pesanan #'.$order->id)
@section('topbar-actions')
    <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-borju-600 hover:text-borju-800 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
        Kembali
    </a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6" x-data="orderShowAdmin()">

    {{-- Order Items --}}
    <div class="lg:col-span-2 space-y-4">
        <div class="overflow-hidden bg-white border border-gray-200 rounded-lg shadow-sm">
            <div class="px-6 py-4 border-b border-gray-100">
                <h2 class="font-bold text-gray-900">Item Pesanan</h2>
            </div>
            <div class="divide-y divide-gray-50">
                @foreach($order->items as $item)
                    <div class="px-6 py-4">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <p class="font-semibold text-gray-900">{{ $item->menuItem->name ?? 'Item dihapus' }}</p>
                                @foreach($item->variations as $v)
                                    <span class="inline-block mt-1 mr-1 text-xs font-medium bg-borju-100 text-borju-700 px-2.5 py-0.5 rounded-sm">{{ $v->label }}</span>
                                @endforeach
                                @if($item->item_note)
                                    <p class="text-xs text-gray-400 mt-1 italic">Catatan: {{ $item->item_note }}</p>
                                @endif
                            </div>
                            <div class="text-right ml-4">
                                <p class="text-sm text-gray-500">{{ $item->quantity }} x Rp {{ number_format($item->unit_price, 0, ',', '.') }}</p>
                                <p class="font-bold text-gray-900">{{ $item->formatted_subtotal }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="px-6 py-4 bg-gray-50 flex justify-between items-center">
                <span class="font-bold text-gray-700">Total</span>
                <span class="text-xl font-extrabold text-borju-700">{{ $order->formatted_total }}</span>
            </div>
        </div>

        @if($order->customer_note)
            <div class="px-6 py-4 text-amber-800 border border-amber-200 rounded-lg bg-amber-50">
                <p class="text-xs font-semibold text-amber-700 uppercase tracking-wide mb-1">Catatan Pelanggan</p>
                <p class="text-gray-800">{{ $order->customer_note }}</p>
            </div>
        @endif
    </div>

    {{-- Sidebar: Info + Actions --}}
    <div class="space-y-4">
        {{-- Customer Info --}}
        <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm">
            <h3 class="font-bold text-gray-900 mb-4">Info Pelanggan</h3>
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between"><dt class="text-gray-500">Nama</dt><dd class="font-semibold text-gray-900">{{ $order->customer_name }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">HP</dt><dd class="font-semibold text-gray-900">{{ $order->customer_phone }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Meja</dt><dd class="font-semibold text-gray-900">{{ $order->table->name ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Waktu</dt><dd class="font-semibold text-gray-900">{{ $order->created_at->format('H:i d/m/Y') }}</dd></div>
            </dl>
        </div>

        {{-- Status Update --}}
        <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm" id="order-status-card">
            <h3 class="font-bold text-gray-900 mb-4">Update Status</h3>
            @php $colors = ['pending'=>'bg-amber-100 text-amber-700','confirmed'=>'bg-blue-100 text-blue-700','cooking'=>'bg-purple-100 text-purple-700','ready'=>'bg-green-100 text-green-700','completed'=>'bg-gray-100 text-gray-600','cancelled'=>'bg-red-100 text-red-700'] @endphp
            <span class="text-sm font-medium px-3 py-1.5 rounded-sm {{ $colors[$order->status] ?? 'bg-gray-100 text-gray-600' }}">{{ $order->status_label }}</span>

            <div class="mt-4 space-y-2">
                @if($order->status === 'pending')
                    <form method="POST" action="{{ route('admin.orders.confirm', $order) }}" @submit.prevent="submitAction($event)" data-spa-ignore="true">
                        @csrf @method('PATCH')
                        <button type="submit" class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-200 font-semibold rounded-lg text-sm px-5 py-2.5 text-center">Konfirmasi Pesanan</button>
                    </form>
                @endif
                @if($order->status === 'confirmed' || $order->status === 'cooking')
                    <form method="POST" action="{{ route('admin.orders.update', $order) }}" @submit.prevent="submitAction($event)" data-spa-ignore="true">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="ready">
                        <button type="submit" class="w-full text-white bg-green-600 hover:bg-green-700 focus:ring-4 focus:outline-none focus:ring-green-200 font-semibold rounded-lg text-sm px-5 py-2.5 text-center">Tandai Siap Disajikan</button>
                    </form>
                @endif
                @if(!in_array($order->status, ['completed','cancelled']))
                    <form method="POST" action="{{ route('admin.orders.cancel', $order) }}" @submit.prevent="if (confirm('Batalkan pesanan ini?')) submitAction($event)" data-spa-ignore="true">
                        @csrf @method('PATCH')
                        <button type="submit" class="w-full text-red-700 bg-white border border-red-300 hover:bg-red-50 focus:ring-4 focus:outline-none focus:ring-red-100 font-semibold rounded-lg text-sm px-5 py-2.5 text-center">Batalkan</button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Payment --}}
        <div id="order-payment-card">
        @if($order->payment_status === 'unpaid' && in_array($order->status, ['ready','completed']))
            <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm" id="payment">
                <h3 class="font-bold text-gray-900 mb-4">Proses Pembayaran</h3>
                <p class="text-2xl font-extrabold text-borju-700 mb-4">{{ $order->formatted_total }}</p>
                <form method="POST" action="{{ route('admin.orders.pay', $order) }}" @submit.prevent="submitAction($event)" data-spa-ignore="true">
                    @csrf @method('PATCH')
                    <div class="space-y-3 mb-4">
                        @foreach(['cash'=>'Tunai','qris'=>'QRIS','midtrans'=>'Transfer'] as $val => $lbl)
                            <label class="flex items-center gap-3 p-3 border border-gray-200 rounded-lg cursor-pointer hover:border-borju-400 has-[:checked]:border-borju-600 has-[:checked]:bg-borju-50 transition-all">
                                <input type="radio" name="payment_method" value="{{ $val }}" class="w-4 h-4 text-borju-600 bg-gray-100 border-gray-300 focus:ring-borju-500 focus:ring-2" {{ $val==='cash'?'checked':'' }}>
                                <span class="font-medium text-gray-800">{{ $lbl }}</span>
                            </label>
                        @endforeach
                    </div>
                    <button type="submit" class="w-full text-white bg-borju-600 hover:bg-borju-700 focus:ring-4 focus:outline-none focus:ring-borju-200 font-bold rounded-lg text-sm px-5 py-3 text-center">Konfirmasi Pembayaran</button>
                </form>
            </div>
        @elseif($order->payment_status === 'paid')
            <div class="p-6 border border-green-200 rounded-lg bg-green-50">
                <p class="text-green-700 font-bold">Lunas</p>
                <p class="text-sm text-green-600 mt-1">Via {{ ucfirst($order->payment_method) }}</p>
                <a href="{{ route('admin.orders.receipt', $order) }}" target="_blank" class="mt-3 inline-block text-sm text-borju-600 font-medium hover:underline">Cetak Struk</a>
            </div>
        @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    window.orderShowAdmin = function orderShowAdmin() {
        return {
            async fetchOrder() {
                try {
                    const res = await fetch(window.location.href, {
                        headers: {
                            'Accept': 'text/html',
                            'X-Requested-With': 'XMLHttpRequest',
                        }
                    });
                    const html = await res.text();
                    const parser = new DOMParser();
                    const newDoc = parser.parseFromString(html, 'text/html');

                    // Only swap the two dynamic regions — status card and payment card.
                    // Static sections (order items, customer info) are never touched → no flicker.
                    const regions = ['order-status-card', 'order-payment-card'];
                    regions.forEach(id => {
                        const newEl = newDoc.getElementById(id);
                        const curEl = document.getElementById(id);
                        if (newEl && curEl && newEl.innerHTML !== curEl.innerHTML) {
                            curEl.innerHTML = newEl.innerHTML;
                        }
                    });
                } catch (error) {
                    console.error('Error fetching order details:', error);
                }
            },
            async submitAction(event) {
                event.preventDefault();
                const form = event.target;
                const formData = new FormData(form);
                try {
                    const res = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        },
                        body: formData
                    });
                    if (res.ok) {
                        await this.fetchOrder();
                    } else {
                        console.error('Action failed');
                    }
                } catch (error) {
                    console.error('Error executing action:', error);
                }
            },
            init() {
                if (window.Echo) {
                    Echo.private('orders')
                        .listen('.OrderStatusUpdated', (e) => {
                            if (e.order_id === {{ $order->id }}) {
                                this.fetchOrder();
                            }
                        });
                }
                const intervalId = setInterval(() => this.fetchOrder(), 30000);
                if (window.spaIntervals) {
                    window.spaIntervals.push(intervalId);
                }
            }
        }
    }
</script>
@endpush
