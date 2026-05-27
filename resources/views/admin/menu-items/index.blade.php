@extends('admin.layout')
@section('title', 'Manajemen Menu')
@section('page-title', 'Manajemen Menu')
@section('topbar-actions')
    <a href="{{ route('admin.menu-items.create') }}" class="text-white bg-borju-600 hover:bg-borju-700 focus:ring-4 focus:outline-none focus:ring-borju-200 font-medium rounded-lg text-sm px-4 py-2 text-center">+ Tambah Menu</a>
@endsection

@section('content')
<div class="relative overflow-hidden bg-white border border-gray-200 rounded-lg shadow-sm" x-data="menuAdmin()" @click="handleTableClick($event)">
    {{-- Filters --}}
    <div class="p-4 lg:p-6 border-b border-gray-100 bg-white">
        <form class="flex items-center" @submit.prevent="applyFilter()">
            {{-- Flowbite / Alpine.js Dropdown for Category --}}
            <div class="relative">
                <input type="hidden" name="category_id" :value="categoryId">
                <button @click="openCategoryDropdown = !openCategoryDropdown" type="button" class="inline-flex items-center justify-between min-w-[200px] text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 focus:ring-4 focus:outline-none focus:ring-gray-100 font-medium rounded-lg text-sm px-4 py-2 text-left">
                    <span x-text="categoriesMap[categoryId] || 'Semua Kategori'"></span>
                    <svg class="w-2.5 h-2.5 ms-2.5 text-gray-500 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                    </svg>
                </button>
                <div x-show="openCategoryDropdown" @click.outside="openCategoryDropdown = false" x-transition class="absolute left-0 z-30 w-56 bg-white rounded-lg shadow-xl border border-gray-200 mt-1.5 py-1 text-sm text-gray-700">
                    <button type="button" @click="categoryId = ''; openCategoryDropdown = false; applyFilter()" class="w-full text-left px-4 py-2 hover:bg-gray-100 flex items-center justify-between" :class="categoryId === '' ? 'bg-borju-50 text-borju-600 font-bold' : ''">
                        <span>Semua Kategori</span>
                        <svg x-show="categoryId === ''" class="w-4 h-4 text-borju-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7"/></svg>
                    </button>
                    @foreach($categories as $cat)
                        <button type="button" @click="categoryId = '{{ $cat->id }}'; openCategoryDropdown = false; applyFilter()" class="w-full text-left px-4 py-2 hover:bg-gray-100 flex items-center justify-between" :class="categoryId === '{{ $cat->id }}' ? 'bg-borju-50 text-borju-600 font-bold' : ''">
                            <span>{{ $cat->name }}</span>
                            <svg x-show="categoryId === '{{ $cat->id }}'" class="w-4 h-4 text-borju-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7"/></svg>
                        </button>
                    @endforeach
                </div>
            </div>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wide">
                <tr>
                    <th class="px-6 py-3 text-left">Foto</th>
                    <th class="px-6 py-3 text-left">Nama</th>
                    <th class="px-6 py-3 text-left">Kategori</th>
                    <th class="px-6 py-3 text-left">Harga</th>
                    <th class="px-6 py-3 text-left">Variasi</th>
                    <th class="px-6 py-3 text-left">Status</th>
                    <th class="px-6 py-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($menuItems as $item)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-3">
                            <img src="{{ $item->image_url }}" alt="{{ $item->name }}"
                                 class="w-14 h-14 rounded-xl object-cover bg-gray-100">
                        </td>
                        <td class="px-6 py-3">
                            <p class="font-semibold text-gray-900">{{ $item->name }}</p>
                            @if($item->description)
                                <p class="text-xs text-gray-400 mt-0.5 truncate max-w-48">{{ $item->description }}</p>
                            @endif
                        </td>
                        <td class="px-6 py-3">
                            <span class="text-xs font-medium bg-borju-100 text-borju-700 px-2.5 py-0.5 rounded-sm">{{ $item->category->name }}</span>
                        </td>
                        <td class="px-6 py-3 font-bold text-gray-900">{{ $item->formatted_price }}</td>
                        <td class="px-6 py-3 text-gray-500">{{ $item->variations->count() }} variasi</td>
                        <td class="px-6 py-3">
                            <span class="text-xs font-medium me-2 px-2.5 py-0.5 rounded-sm {{ $item->is_available ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $item->is_available ? 'Tersedia' : 'Habis' }}
                            </span>
                        </td>
                        <td class="px-6 py-3">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.menu-items.edit', $item) }}" class="text-borju-600 hover:text-borju-700 font-medium text-xs">Edit</a>
                                <button type="button" 
                                        data-action="delete"
                                        data-name="{{ $item->name }}"
                                        data-url="{{ route('admin.menu-items.destroy', $item) }}"
                                        class="text-red-500 hover:text-red-600 font-medium text-xs">Hapus</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-6 py-16 text-center text-gray-400">Belum ada menu item</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Delete Confirm Modal (Flowbite style) -->
    <div x-show="deleteModalOpen" style="display: none;" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto overflow-x-hidden flex justify-center items-center bg-gray-900/50 backdrop-blur-sm">
        <div class="relative p-4 w-full max-w-md max-h-full" @click.outside="deleteModalOpen = false">
            <div class="relative bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                <!-- Close button -->
                <button type="button" @click="deleteModalOpen = false" class="absolute top-3 end-2.5 text-gray-400 bg-transparent hover:bg-gray-100 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 14 14"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/></svg>
                    <span class="sr-only">Tutup</span>
                </button>
                <div class="p-6 text-center">
                    <div class="mx-auto mb-4 w-12 h-12 rounded-full bg-red-50 flex items-center justify-center text-red-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <h3 class="mb-6 text-base font-bold text-gray-900 leading-snug">Apakah Anda yakin ingin menghapus menu <span class="text-red-600" x-text="deleteItemName"></span> secara permanen?</h3>
                    <div class="flex items-center justify-center gap-3">
                        <form :action="deleteActionUrl" method="POST" class="inline m-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:outline-none focus:ring-red-100 font-bold rounded-xl text-sm px-5 py-2.5 text-center shadow-md shadow-red-500/10">
                                Ya, Hapus
                            </button>
                        </form>
                        <button type="button" @click="deleteModalOpen = false" class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 border border-gray-200 text-sm font-bold px-5 py-2.5 rounded-xl">
                            Batal
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    window.menuAdmin = function menuAdmin() {
        return {
            categoryId: '{{ request('category_id', '') }}',
            openCategoryDropdown: false,
            deleteModalOpen: false,
            deleteItemName: '',
            deleteActionUrl: '',

            confirmDelete(name, url) {
                this.deleteItemName = name;
                this.deleteActionUrl = url;
                this.deleteModalOpen = true;
            },

            handleTableClick(e) {
                const deleteBtn = e.target.closest('[data-action="delete"]');
                if (deleteBtn) {
                    this.confirmDelete(deleteBtn.dataset.name, deleteBtn.dataset.url);
                }
            },
            categoriesMap: {
                '': 'Semua Kategori',
                @foreach($categories as $cat)
                '{{ $cat->id }}': '{{ $cat->name }}',
                @endforeach
            },

            async applyFilter() {
                const params = new URLSearchParams(window.location.search);
                if (this.categoryId) {
                    params.set('category_id', this.categoryId);
                } else {
                    params.delete('category_id');
                }

                const newUrl = `${window.location.pathname}?${params.toString()}`;
                window.history.pushState({}, '', newUrl);
                await this.fetchMenu();
            },

            async fetchMenu() {
                try {
                    const params = new URLSearchParams(window.location.search);
                    const res = await fetch(`/admin/menu-items?${params}&ajax=1`, {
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
                } catch (error) {
                    console.error('Error fetching menu items:', error);
                }
            }
        }
    }
</script>
@endpush
