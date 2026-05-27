@extends('admin.layout')
@section('title', 'Pesanan')
@section('page-title', 'Manajemen Pesanan')

@section('content')
<div class="relative overflow-hidden bg-white border border-gray-200 rounded-lg shadow-sm" x-data="ordersAdmin()">
    {{-- Filters --}}
    <div class="p-4 lg:p-6 border-b border-gray-100">
        <form class="flex flex-wrap items-center gap-3" @submit.prevent="applyFilter()">
            {{-- Flowbite / Alpine.js Dropdown for Status --}}
            <div class="relative">
                <input type="hidden" name="status" :value="status">
                <button @click="openStatusDropdown = !openStatusDropdown" type="button" class="inline-flex items-center justify-between min-w-[160px] text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 focus:ring-4 focus:outline-none focus:ring-gray-100 font-medium rounded-lg text-sm px-4 py-2 text-left">
                    <span x-text="labels[status] || 'Semua Status'"></span>
                    <svg class="w-2.5 h-2.5 ms-2.5 text-gray-500 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                    </svg>
                </button>
                <div x-show="openStatusDropdown" @click.outside="openStatusDropdown = false" x-transition class="absolute left-0 z-30 w-48 bg-white rounded-lg shadow-xl border border-gray-200 mt-1.5 py-1 text-sm text-gray-700">
                    <button type="button" @click="status = ''; openStatusDropdown = false; applyFilter()" class="w-full text-left px-4 py-2 hover:bg-gray-100 flex items-center justify-between" :class="status === '' ? 'bg-borju-50 text-borju-600 font-bold' : ''">
                        <span>Semua Status</span>
                        <svg x-show="status === ''" class="w-4 h-4 text-borju-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7"/></svg>
                    </button>
                    @foreach(['pending'=>'Menunggu','confirmed'=>'Dikonfirmasi','cooking'=>'Dimasak','ready'=>'Siap','completed'=>'Selesai','cancelled'=>'Dibatalkan'] as $val => $lbl)
                        <button type="button" @click="status = '{{ $val }}'; openStatusDropdown = false; applyFilter()" class="w-full text-left px-4 py-2 hover:bg-gray-100 flex items-center justify-between" :class="status === '{{ $val }}' ? 'bg-borju-50 text-borju-600 font-bold' : ''">
                            <span>{{ $lbl }}</span>
                            <svg x-show="status === '{{ $val }}'" class="w-4 h-4 text-borju-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7"/></svg>
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Date Input aligned with Dropdown - optional by default --}}
            <input type="date" name="date" x-model="date" @change="applyFilter()"
                   class="bg-white border border-gray-300 text-gray-700 text-sm rounded-lg focus:ring-borju-500 focus:border-borju-500 block px-4 py-2">
            
            {{-- Filter and Reset buttons with unified styles --}}
            <button type="submit" class="text-white bg-borju-600 hover:bg-borju-700 focus:ring-4 focus:outline-none focus:ring-borju-200 font-medium rounded-lg text-sm px-4 py-2 text-center transition-colors">Filter</button>
            <button type="button" @click="resetFilter()" class="text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 focus:ring-4 focus:outline-none focus:ring-gray-100 font-medium rounded-lg text-sm px-4 py-2 text-center transition-colors">Reset</button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wide">
                <tr>
                    <th class="px-6 py-3 text-left">#</th>
                    <th class="px-6 py-3 text-left">Pelanggan</th>
                    <th class="px-6 py-3 text-left">Meja</th>
                    <th class="px-6 py-3 text-left">Item</th>
                    <th class="px-6 py-3 text-left">Total</th>
                    <th class="px-6 py-3 text-left">Status</th>
                    <th class="px-6 py-3 text-left">Bayar</th>
                    <th class="px-6 py-3 text-left">Waktu</th>
                    <th class="px-6 py-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($orders as $order)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-3 text-gray-500 font-mono text-xs">#{{ $order->id }}</td>
                        <td class="px-6 py-3">
                            <p class="font-semibold text-gray-900">{{ $order->customer_name }}</p>
                            <p class="text-xs text-gray-400">{{ $order->customer_phone }}</p>
                        </td>
                        <td class="px-6 py-3 text-gray-600">{{ $order->table->name ?? '-' }}</td>
                        <td class="px-6 py-3 text-gray-600">{{ $order->items->count() }} item</td>
                        <td class="px-6 py-3 font-bold text-gray-900">{{ $order->formatted_total }}</td>
                        <td class="px-6 py-3">
                            @php
                                $colors = ['pending'=>'bg-amber-100 text-amber-700','confirmed'=>'bg-blue-100 text-blue-700','cooking'=>'bg-purple-100 text-purple-700','ready'=>'bg-green-100 text-green-700','completed'=>'bg-gray-100 text-gray-600','cancelled'=>'bg-red-100 text-red-700'];
                            @endphp
                            <span class="text-xs font-medium me-2 px-2.5 py-0.5 rounded-sm {{ $colors[$order->status] ?? 'bg-gray-100 text-gray-600' }}">{{ $order->status_label }}</span>
                        </td>
                        <td class="px-6 py-3">
                            <span class="text-xs font-medium me-2 px-2.5 py-0.5 rounded-sm {{ $order->payment_status==='paid' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $order->payment_status==='paid' ? 'Lunas' : 'Belum' }}
                            </span>
                        </td>
                        <td class="px-6 py-3 text-gray-400 text-xs">{{ $order->created_at->format('H:i') }}</td>
                        <td class="px-6 py-3">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-borju-600 hover:text-borju-700 font-medium text-xs">Detail</a>
                                @if($order->status === 'pending')
                                    <form method="POST" action="{{ route('admin.orders.confirm', $order) }}" @submit.prevent="confirmOrder({{ $order->id }}, $event)" data-spa-ignore="true">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="text-xs text-white bg-borju-600 hover:bg-borju-700 focus:ring-4 focus:outline-none focus:ring-borju-200 font-medium rounded-lg px-2.5 py-1">Konfirmasi</button>
                                    </form>
                                @endif
                                @if($order->status === 'ready' && $order->payment_status === 'unpaid')
                                    <a href="{{ route('admin.orders.show', $order) }}#payment" class="text-xs text-white bg-green-600 hover:bg-green-700 focus:ring-4 focus:outline-none focus:ring-green-200 font-medium rounded-lg px-2.5 py-1">Bayar</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="px-6 py-16 text-center text-gray-400">Tidak ada pesanan</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($orders->hasPages())
        <nav class="flex flex-col sm:flex-row items-center justify-between gap-4 px-6 py-4 border-t border-gray-100" aria-label="Table navigation">
            <span class="text-sm font-normal text-gray-500">
                Menampilkan <span class="font-semibold text-gray-900">{{ $orders->firstItem() ?? 0 }}-{{ $orders->lastItem() ?? 0 }}</span> dari <span class="font-semibold text-gray-900">{{ $orders->total() }}</span> pesanan
            </span>
            <ul class="inline-flex -space-x-px rtl:space-x-reverse text-sm h-8">
                {{-- Previous Page Link --}}
                @if ($orders->onFirstPage())
                    <li>
                        <span class="flex items-center justify-center px-3 h-8 ms-0 leading-tight text-gray-400 bg-white border border-gray-300 rounded-s-lg cursor-not-allowed">Sebelumnya</span>
                    </li>
                @else
                    <li>
                        <a href="{{ $orders->previousPageUrl() }}" class="flex items-center justify-center px-3 h-8 ms-0 leading-tight text-gray-500 bg-white border border-gray-300 rounded-s-lg hover:bg-gray-100 hover:text-gray-700 transition-colors">Sebelumnya</a>
                    </li>
                @endif

                {{-- Simple page numbers --}}
                @for ($i = 1; $i <= $orders->lastPage(); $i++)
                    @if ($i == $orders->currentPage())
                        <li>
                            <span aria-current="page" class="flex items-center justify-center px-3 h-8 text-borju-600 border border-gray-300 bg-borju-50 font-extrabold">{{ $i }}</span>
                        </li>
                    @else
                        <li>
                            <a href="{{ $orders->url($i) }}" class="flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700 transition-colors">{{ $i }}</a>
                        </li>
                    @endif
                @endfor

                {{-- Next Page Link --}}
                @if ($orders->hasMorePages())
                    <li>
                        <a href="{{ $orders->nextPageUrl() }}" class="flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 rounded-e-lg hover:bg-gray-100 hover:text-gray-700 transition-colors">Selanjutnya</a>
                    </li>
                @else
                    <li>
                        <span class="flex items-center justify-center px-3 h-8 leading-tight text-gray-400 bg-white border border-gray-300 rounded-e-lg cursor-not-allowed">Selanjutnya</span>
                    </li>
                @endif
            </ul>
        </nav>
    @endif
</div>
@endsection

@push('scripts')
<script>
    window.ordersAdmin = function ordersAdmin() {
        return {
            status: '{{ request('status', '') }}',
            date: '{{ request('date', '') }}',
            openStatusDropdown: false,
            labels: {
                '': 'Semua Status',
                'pending': 'Menunggu',
                'confirmed': 'Dikonfirmasi',
                'cooking': 'Dimasak',
                'ready': 'Siap',
                'completed': 'Selesai',
                'cancelled': 'Dibatalkan'
            },

            async applyFilter() {
                const params = new URLSearchParams(window.location.search);
                if (this.status) {
                    params.set('status', this.status);
                } else {
                    params.delete('status');
                }
                if (this.date) {
                    params.set('date', this.date);
                } else {
                    params.delete('date');
                }
                params.delete('page');

                const newUrl = `${window.location.pathname}?${params.toString()}`;
                window.history.pushState({}, '', newUrl);
                await this.fetchOrders();
            },

            async resetFilter() {
                this.status = '';
                this.date = '';
                window.history.pushState({}, '', window.location.pathname);
                await this.fetchOrders();
            },

            async confirmOrder(orderId, event) {
                event.preventDefault();
                try {
                    const res = await fetch(`/admin/orders/${orderId}/confirm`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({ _method: 'PATCH' })
                    });
                    if (res.ok) {
                        await this.fetchOrders();
                    } else {
                        console.error('Failed to confirm order');
                    }
                } catch (error) {
                    console.error('Error confirming order:', error);
                }
            },

            async fetchOrders() {
                try {
                    const params = new URLSearchParams(window.location.search);
                    const res = await fetch(`/admin/orders?${params}&ajax=1`, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        }
                    });
                    const html = await res.text();
                    const parser = new DOMParser();
                    const newDoc = parser.parseFromString(html, 'text/html');
                    const newTable = newDoc.querySelector('table tbody');
                    const currentTable = document.querySelector('table tbody');
                    if (newTable && currentTable) {
                        currentTable.innerHTML = newTable.innerHTML;
                    }
                    const newNav = newDoc.querySelector('nav[aria-label="Table navigation"]');
                    const currentNav = document.querySelector('nav[aria-label="Table navigation"]');
                    if (newNav && currentNav) {
                        currentNav.outerHTML = newNav.outerHTML;
                    } else if (newNav) {
                        const wrapper = document.querySelector('div.overflow-x-auto');
                        if (wrapper) wrapper.insertAdjacentHTML('afterend', newNav.outerHTML);
                    } else if (currentNav) {
                        currentNav.remove();
                    }
                } catch (error) {
                    console.error('Error fetching orders:', error);
                }
            },

            init() {
                // Intercept pagination clicks dynamically
                const paginationClickListener = async (e) => {
                    const link = e.target.closest('nav[aria-label="Table navigation"] ul li a');
                    if (link) {
                        e.preventDefault();
                        const href = link.getAttribute('href');
                        const url = new URL(href, window.location.origin);
                        window.history.pushState({}, '', url.pathname + url.search);
                        await this.fetchOrders();
                    }
                };
                document.addEventListener('click', paginationClickListener);
                if (window.spaEventListeners) {
                    window.spaEventListeners.push({ target: document, type: 'click', listener: paginationClickListener });
                }

                if (window.Echo) {
                    Echo.private('orders')
                        .listen('.OrderPlaced', (e) => {
                            this.fetchOrders();
                            const toast = document.createElement('div');
                            toast.className = 'fixed top-4 right-4 z-50 bg-borju-600 text-white px-5 py-3 rounded-xl shadow-xl font-medium animate-bounce';
                            toast.innerHTML = `Pesanan baru dari ${e.customer_name} (${e.table_name})!`;
                            document.body.appendChild(toast);
                            setTimeout(() => { 
                                toast.remove();
                            }, 3000);
                        })
                        .listen('.OrderStatusUpdated', () => this.fetchOrders());
                }

                const intervalId = setInterval(() => this.fetchOrders(), 45000);
                if (window.spaIntervals) {
                    window.spaIntervals.push(intervalId);
                }
            }
        }
    }
</script>
@endpush
