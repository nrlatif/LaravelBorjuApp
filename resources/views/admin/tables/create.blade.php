@extends('admin.layout')
@section('title', isset($table) ? 'Edit Meja' : 'Tambah Meja')
@section('page-title', isset($table) ? 'Edit Meja' : 'Tambah Meja')
@section('topbar-actions')
    <a href="{{ route('admin.tables.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Kembali</a>
@endsection
@section('content')
<div class="max-w-md">
    <form method="POST" action="{{ isset($table) ? route('admin.tables.update', $table) : route('admin.tables.store') }}" class="p-6 space-y-4 bg-white border border-gray-200 rounded-lg shadow-sm">
        @csrf
        @if(isset($table)) @method('PUT') @endif
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Meja</label>
            <input type="number" name="number" value="{{ old('number', $table->number ?? '') }}" required min="1"
                   class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-borju-500 focus:border-borju-500 block w-full p-2.5">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Meja</label>
            <input type="text" name="name" value="{{ old('name', $table->name ?? '') }}" required placeholder="Meja 1"
                   class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-borju-500 focus:border-borju-500 block w-full p-2.5">
        </div>
        <div class="flex items-center gap-3">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $table->is_active ?? true) ? 'checked' : '' }} class="w-4 h-4 text-borju-600 bg-gray-100 border-gray-300 rounded-sm focus:ring-borju-500 focus:ring-2">
            <label for="is_active" class="text-sm font-medium text-gray-700">Meja aktif</label>
        </div>
        <button type="submit" class="w-full text-white bg-borju-600 hover:bg-borju-700 focus:ring-4 focus:outline-none focus:ring-borju-200 font-bold rounded-lg text-sm px-5 py-3 text-center">
            {{ isset($table) ? 'Simpan' : 'Tambah Meja' }}
        </button>
    </form>
</div>
@endsection
