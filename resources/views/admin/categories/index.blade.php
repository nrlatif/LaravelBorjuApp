@extends('admin.layout')
@section('title', 'Kategori')
@section('page-title', 'Manajemen Kategori')
@section('topbar-actions')
    <a href="{{ route('admin.categories.create') }}" class="text-white bg-borju-600 hover:bg-borju-700 focus:ring-4 focus:outline-none focus:ring-borju-200 font-medium rounded-lg text-sm px-4 py-2 text-center">+ Tambah Kategori</a>
@endsection
@section('content')
<div class="relative overflow-hidden bg-white border border-gray-200 rounded-lg shadow-sm">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wide">
            <tr>
                <th class="px-6 py-3 text-left">Nama</th>
                <th class="px-6 py-3 text-left">Slug</th>
                <th class="px-6 py-3 text-left">Urutan</th>
                <th class="px-6 py-3 text-left">Status</th>
                <th class="px-6 py-3 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($categories as $cat)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-3 font-semibold text-gray-900">{{ $cat->name }}</td>
                    <td class="px-6 py-3 text-gray-400 font-mono text-xs">{{ $cat->slug }}</td>
                    <td class="px-6 py-3 text-gray-600">{{ $cat->sort_order }}</td>
                    <td class="px-6 py-3">
                        <span class="text-xs font-medium me-2 px-2.5 py-0.5 rounded-sm {{ $cat->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">{{ $cat->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                    </td>
                    <td class="px-6 py-3 flex gap-3">
                        <a href="{{ route('admin.categories.edit', $cat) }}" class="text-borju-600 font-medium hover:text-borju-700">Edit</a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-600 font-medium">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-6 py-12 text-center text-gray-400">Belum ada kategori</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
