@extends('admin.layout')
@section('title', isset($category) ? 'Edit Kategori' : 'Tambah Kategori')
@section('page-title', isset($category) ? 'Edit Kategori' : 'Tambah Kategori')
@section('topbar-actions')
    <a href="{{ route('admin.categories.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Kembali</a>
@endsection
@section('content')
<div class="max-w-md">
    <form method="POST" action="{{ isset($category) ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
          class="p-6 space-y-4 bg-white border border-gray-200 rounded-lg shadow-sm">
        @csrf
        @if(isset($category)) @method('PUT') @endif
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori</label>
            <input type="text" name="name" value="{{ old('name', $category->name ?? '') }}" required
                   class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-borju-500 focus:border-borju-500 block w-full p-2.5">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Urutan</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order ?? 0) }}" min="0"
                   class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-borju-500 focus:border-borju-500 block w-full p-2.5">
        </div>
        <div class="flex items-center gap-3">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }} class="w-4 h-4 text-borju-600 bg-gray-100 border-gray-300 rounded-sm focus:ring-borju-500 focus:ring-2">
            <label for="is_active" class="text-sm font-medium text-gray-700">Kategori aktif</label>
        </div>
        <button type="submit" class="w-full text-white bg-borju-600 hover:bg-borju-700 focus:ring-4 focus:outline-none focus:ring-borju-200 font-bold rounded-lg text-sm px-5 py-3 text-center">
            {{ isset($category) ? 'Simpan' : 'Tambah Kategori' }}
        </button>
    </form>
</div>
@endsection
