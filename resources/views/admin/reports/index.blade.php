@extends('admin.layout')
@section('title', 'Laporan')
@section('page-title', 'Laporan')
@section('content')
<div class="space-y-6">
    <form class="flex flex-wrap gap-3">
        <div>
            <label class="block text-xs text-gray-500 mb-1">Tanggal</label>
            <input type="date" name="date" value="{{ $date }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-borju-500 focus:border-borju-500 block px-3 py-2">
        </div>
        <div class="self-end">
            <button type="submit" class="text-white bg-borju-600 hover:bg-borju-700 focus:ring-4 focus:outline-none focus:ring-borju-200 font-medium rounded-lg text-sm px-4 py-2 text-center">Filter</button>
        </div>
    </form>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm">
            <p class="text-xs text-gray-500 uppercase tracking-wide font-semibold mb-3">Hari Ini ({{ $date }})</p>
            <p class="text-3xl font-extrabold text-gray-900">Rp {{ number_format($dailyStats->total_revenue ?? 0, 0, ',', '.') }}</p>
            <p class="text-sm text-gray-500 mt-1">{{ $dailyStats->total_orders ?? 0 }} transaksi lunas</p>
        </div>
        <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm">
            <p class="text-xs text-gray-500 uppercase tracking-wide font-semibold mb-3">Bulan Ini</p>
            <p class="text-3xl font-extrabold text-gray-900">Rp {{ number_format($monthlyStats->total_revenue ?? 0, 0, ',', '.') }}</p>
            <p class="text-sm text-gray-500 mt-1">{{ $monthlyStats->total_orders ?? 0 }} transaksi lunas</p>
        </div>
    </div>

    @if($topItems->count() > 0)
        <div class="overflow-hidden bg-white border border-gray-200 rounded-lg shadow-sm">
            <div class="px-6 py-4 border-b border-gray-100">
                <h2 class="font-bold text-gray-900">Item Terlaris Hari Ini</h2>
            </div>
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wide">
                    <tr>
                        <th class="px-6 py-3 text-left">Menu</th>
                        <th class="px-6 py-3 text-right">Terjual</th>
                        <th class="px-6 py-3 text-right">Pendapatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($topItems as $i => $item)
                        <tr>
                            <td class="px-6 py-3 flex items-center gap-3">
                                <span class="text-lg font-bold text-gray-300">{{ $i+1 }}</span>
                                <span class="font-semibold text-gray-900">{{ $item->menuItem->name ?? '(dihapus)' }}</span>
                            </td>
                            <td class="px-6 py-3 text-right font-bold text-gray-900">{{ $item->total_qty }} pcs</td>
                            <td class="px-6 py-3 text-right font-bold text-borju-700">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
