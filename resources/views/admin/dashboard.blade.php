@extends('admin.layout')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6" x-data="dashboardAdmin()">

    {{-- Stats Grid --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @php
            $statCards = [
                ['label' => 'Pesanan Hari Ini', 'value' => $stats['total_orders_today'],                                         'color' => 'bg-borju-100 text-borju-700'],
                ['label' => 'Omzet Hari Ini',   'value' => 'Rp '.number_format($stats['revenue_today'],0,',','.'),               'color' => 'bg-green-50 text-green-700'],
                ['label' => 'Menu Aktif',       'value' => $stats['active_menu_items'],                                          'color' => 'bg-amber-50 text-amber-700'],
                ['label' => 'Meja Aktif',       'value' => $stats['active_tables'],                                              'color' => 'bg-blue-50 text-blue-700'],
            ];
        @endphp
        @foreach($statCards as $card)
            <div class="block p-5 bg-white border border-gray-200 rounded-lg shadow-sm">
                <p class="text-xs text-gray-500 font-medium">{{ $card['label'] }}</p>
                <p class="text-2xl font-extrabold text-gray-900 mt-1">{{ $card['value'] }}</p>
            </div>
        @endforeach
    </div>

    {{-- Recent Orders --}}
    <div class="relative overflow-hidden bg-white border border-gray-200 rounded-lg shadow-sm">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <h2 class="font-bold text-gray-900">Pesanan Terbaru</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-sm text-borju-600 hover:text-borju-700 font-medium">Lihat Semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wide">
                    <tr>
                        <th class="px-6 py-3 text-left">#</th>
                        <th class="px-6 py-3 text-left">Pelanggan</th>
                        <th class="px-6 py-3 text-left">Meja</th>
                        <th class="px-6 py-3 text-left">Total</th>
                        <th class="px-6 py-3 text-left">Status</th>
                        <th class="px-6 py-3 text-left">Waktu</th>
                        <th class="px-6 py-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($recentOrders as $order)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-3 text-gray-500 font-mono">#{{ $order->id }}</td>
                            <td class="px-6 py-3">
                                <p class="font-semibold text-gray-900">{{ $order->customer_name }}</p>
                                <p class="text-xs text-gray-400">{{ $order->customer_phone }}</p>
                            </td>
                            <td class="px-6 py-3 text-gray-600">{{ $order->table->name ?? '-' }}</td>
                            <td class="px-6 py-3 font-semibold text-gray-900">{{ $order->formatted_total }}</td>
                            <td class="px-6 py-3">
                                @php
                                    $colors = ['pending'=>'bg-amber-100 text-amber-700','confirmed'=>'bg-blue-100 text-blue-700','cooking'=>'bg-purple-100 text-purple-700','ready'=>'bg-green-100 text-green-700','completed'=>'bg-gray-100 text-gray-600','cancelled'=>'bg-red-100 text-red-700'];
                                    $c = $colors[$order->status] ?? 'bg-gray-100 text-gray-600';
                                @endphp
                                <span class="text-xs font-medium me-2 px-2.5 py-0.5 rounded-sm {{ $c }}">{{ $order->status_label }}</span>
                            </td>
                            <td class="px-6 py-3 text-gray-400 text-xs">{{ $order->created_at->diffForHumans() }}</td>
                            <td class="px-6 py-3">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-borju-600 hover:text-borju-700 font-medium">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-6 py-12 text-center text-gray-400">Belum ada pesanan hari ini</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    window.dashboardAdmin = function dashboardAdmin() {
        return {
            async fetchDashboard() {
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
                    
                    const newStats = newDoc.querySelector('.grid.grid-cols-2');
                    const currentStats = document.querySelector('.grid.grid-cols-2');
                    if (newStats && currentStats) currentStats.innerHTML = newStats.innerHTML;

                    const newTable = newDoc.querySelector('table tbody');
                    const currentTable = document.querySelector('table tbody');
                    if (newTable && currentTable) currentTable.innerHTML = newTable.innerHTML;
                } catch (error) {
                    console.error('Error fetching dashboard:', error);
                }
            },
            init() {
                if (window.Echo) {
                    Echo.private('orders')
                        .listen('.OrderPlaced', () => this.fetchDashboard())
                        .listen('.OrderStatusUpdated', () => this.fetchDashboard());
                }
                const intervalId = setInterval(() => this.fetchDashboard(), 30000);
                if (window.spaIntervals) {
                    window.spaIntervals.push(intervalId);
                }
            }
        }
    }
</script>
@endpush
