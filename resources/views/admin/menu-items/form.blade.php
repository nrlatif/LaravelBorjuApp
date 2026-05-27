@extends('admin.layout')
@section('title', isset($menuItem) ? 'Edit Menu' : 'Tambah Menu')
@section('page-title', isset($menuItem) ? 'Edit Menu: '.$menuItem->name : 'Tambah Menu')
@section('topbar-actions')
    <a href="{{ route('admin.menu-items.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Kembali</a>
@endsection

@php
    $categoryDefaults = [];
    foreach($categories as $cat) {
        $nameLower = strtolower($cat->name);
        if (str_contains($nameLower, 'makanan')) {
            $categoryDefaults[$cat->id] = 'Nasi / Lauk hangat dengan bumbu tradisional dan rempah pilihan, disajikan segar.';
        } elseif (str_contains($nameLower, 'minuman')) {
            $categoryDefaults[$cat->id] = 'Minuman segar pelepas dahaga, dibuat dari bahan pilihan berkualitas.';
        } elseif (str_contains($nameLower, 'cemilan')) {
            $categoryDefaults[$cat->id] = 'Cemilan renyah dan gurih, cocok sebagai makanan pendamping.';
        } else {
            $categoryDefaults[$cat->id] = 'Menu lezat berkualitas tinggi khas Kedai Sambel Borju.';
        }
    }
@endphp

@section('content')
<form method="POST" action="{{ isset($menuItem) ? route('admin.menu-items.update', $menuItem) : route('admin.menu-items.store') }}"
      enctype="multipart/form-data" x-data="menuForm()" class="space-y-6">
    @csrf
    @if(isset($menuItem)) @method('PUT') @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Main fields --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="p-6 space-y-4 bg-white border border-gray-200 rounded-lg shadow-sm">
                <h2 class="font-bold text-gray-900">Informasi Menu</h2>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select name="category_id" required x-model="categoryId" @change="onCategoryChange()" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-borju-500 focus:border-borju-500 block w-full p-2.5">
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Menu</label>
                    <input type="text" name="name" value="{{ old('name', $menuItem->name ?? '') }}" required
                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-borju-500 focus:border-borju-500 block w-full p-2.5" placeholder="Nasi + Sambel Borju">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="description" x-model="description" rows="3" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-borju-500 focus:border-borju-500 block w-full p-2.5" placeholder="Deskripsi singkat..."></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                        <input type="number" name="price" value="{{ old('price', $menuItem->price ?? '') }}" required min="0"
                               class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-borju-500 focus:border-borju-500 block w-full p-2.5" placeholder="15000">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Urutan</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $menuItem->sort_order ?? 0) }}" min="0"
                               class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-borju-500 focus:border-borju-500 block w-full p-2.5">
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <input type="hidden" name="is_available" value="0">
                    <input type="checkbox" name="is_available" id="is_available" value="1"
                           {{ old('is_available', $menuItem->is_available ?? true) ? 'checked' : '' }}
                           class="w-4 h-4 text-borju-600 bg-gray-100 border-gray-300 rounded-sm focus:ring-borju-500 focus:ring-2">
                    <label for="is_available" class="text-sm font-medium text-gray-700">Menu tersedia</label>
                </div>
            </div>

            {{-- Variations --}}
            <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-gray-900">Variasi Menu</h2>
                    <button type="button" @click="addVariation()" class="text-sm text-borju-700 bg-borju-100 hover:bg-borju-200 focus:ring-4 focus:outline-none focus:ring-borju-100 font-medium rounded-lg px-3 py-1.5">+ Tambah Variasi</button>
                </div>

                <template x-if="variations.length === 0">
                    <p class="text-sm text-gray-400 text-center py-4">Belum ada variasi. Klik "+ Tambah Variasi" untuk menambahkan.</p>
                </template>

                <div class="space-y-3" data-accordion="collapse">
                    <template x-for="(variation, vi) in variations" :key="vi">
                        <div class="overflow-hidden border border-gray-200 rounded-lg bg-white">
                            <h3>
                                <button type="button"
                                        @click="toggleVariation(vi)"
                                        class="flex items-center justify-between w-full gap-3 p-4 font-medium text-left text-gray-700 border-b border-gray-200 hover:bg-gray-50 focus:ring-4 focus:ring-gray-100"
                                        :aria-expanded="isVariationOpen(vi).toString()">
                                    <span class="flex flex-col gap-1 min-w-0">
                                        <span class="text-sm font-bold text-gray-900 truncate" x-text="variation.name || `Variasi ${vi + 1}`"></span>
                                        <span class="flex flex-wrap items-center gap-2 text-xs text-gray-500">
                                            <span class="font-medium" x-text="variation.type === 'radio' ? 'Pilih 1' : 'Multi pilih'"></span>
                                            <span class="text-gray-300">/</span>
                                            <span x-text="`${variation.options.length} opsi`"></span>
                                            <span x-show="variation.is_required" class="bg-borju-100 text-borju-700 font-medium px-2 py-0.5 rounded-sm">Wajib</span>
                                        </span>
                                    </span>
                                    <svg class="w-4 h-4 shrink-0 transition-transform" :class="isVariationOpen(vi) ? 'rotate-180' : ''" fill="none" viewBox="0 0 10 6">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                                    </svg>
                                </button>
                            </h3>

                            <div x-show="isVariationOpen(vi)" class="p-4 space-y-4 bg-gray-50">
                                <input type="hidden" :name="`variations[${vi}][id]`" :value="variation.id">
                                <div class="grid grid-cols-1 md:grid-cols-[1fr_160px] gap-3">
                                    <div>
                                        <label class="block mb-1 text-xs font-medium text-gray-600">Nama variasi</label>
                                        <input type="text" :name="`variations[${vi}][name]`" x-model="variation.name" placeholder="Nama variasi (mis. Level Pedas)"
                                               class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-borju-500 focus:border-borju-500 block w-full px-3 py-2">
                                    </div>
                                    <div>
                                        <label class="block mb-1 text-xs font-medium text-gray-600">Tipe pilihan</label>
                                        <select :name="`variations[${vi}][type]`" x-model="variation.type"
                                                class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-borju-500 focus:border-borju-500 block w-full px-3 py-2">
                                            <option value="radio">Pilih 1</option>
                                            <option value="checkbox">Multi pilih</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between gap-3">
                                    <label class="flex items-center gap-2 text-sm text-gray-700">
                                        <input type="checkbox" :name="`variations[${vi}][is_required]`" value="1" x-model="variation.is_required" class="w-4 h-4 text-borju-600 bg-gray-100 border-gray-300 rounded-sm focus:ring-borju-500 focus:ring-2">
                                        Wajib dipilih pelanggan
                                    </label>
                                    <div class="flex items-center gap-3">
                                        <button type="button" @click="moveVariation(vi, 'up')" :disabled="vi === 0" class="text-xs font-medium text-gray-500 hover:text-borju-700 disabled:opacity-30">↑ Naik</button>
                                        <button type="button" @click="moveVariation(vi, 'down')" :disabled="vi === variations.length - 1" class="text-xs font-medium text-gray-500 hover:text-borju-700 disabled:opacity-30">↓ Turun</button>
                                        <button type="button" @click="removeVariation(vi)" class="text-sm font-medium text-red-600 hover:text-red-700">Hapus variasi</button>
                                    </div>
                                </div>

                                <div class="space-y-2">
                                    <div class="flex items-center justify-between">
                                        <p class="text-sm font-bold text-gray-900">Opsi variasi</p>
                                        <button type="button" @click="variation.options.push({label:'',price_addition:0})"
                                                class="text-xs text-borju-700 bg-borju-100 hover:bg-borju-200 focus:ring-4 focus:outline-none focus:ring-borju-100 font-medium rounded-lg px-3 py-1.5">+ Tambah Opsi</button>
                                    </div>
                                    <template x-for="(opt, oi) in variation.options" :key="oi">
                                        <div class="grid grid-cols-1 sm:grid-cols-[1fr_120px_auto_auto] gap-2 items-center">
                                            <input type="hidden" :name="`variations[${vi}][options][${oi}][id]`" :value="opt.id">
                                            <input type="text" :name="`variations[${vi}][options][${oi}][label]`" x-model="opt.label" placeholder="Opsi (mis. Pedas Level 1)"
                                                   class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-borju-500/20 focus:border-borju-500 block w-full px-3 py-1.5 font-semibold">
                                            <label class="flex items-center gap-1.5">
                                                <span class="text-xs text-gray-400">+Rp</span>
                                                <input type="number" :name="`variations[${vi}][options][${oi}][price_addition]`" x-model="opt.price_addition" min="0" placeholder="0"
                                                       class="w-full bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-borju-500 focus:border-borju-500 block px-2 py-1.5">
                                            </label>
                                            <div class="flex items-center gap-1 shrink-0 px-1">
                                                <button type="button" @click="moveOption(vi, oi, 'up')" :disabled="oi === 0" class="w-6 h-6 rounded bg-gray-100 hover:bg-gray-200 text-gray-500 disabled:opacity-30 text-xs font-bold transition-colors">▲</button>
                                                <button type="button" @click="moveOption(vi, oi, 'down')" :disabled="oi === variation.options.length - 1" class="w-6 h-6 rounded bg-gray-100 hover:bg-gray-200 text-gray-500 disabled:opacity-30 text-xs font-bold transition-colors">▼</button>
                                            </div>
                                            <button type="button" @click="variation.options.splice(oi, 1)" class="text-xs font-medium text-red-500 hover:text-red-600 sm:px-2">Hapus</button>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        {{-- Photo + Submit --}}
        <div class="space-y-4">
            <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm">
                <h2 class="font-bold text-gray-900 mb-4">Foto Menu</h2>
                @if(isset($menuItem) && $menuItem->image_path)
                    <img src="{{ $menuItem->image_url }}" class="w-full aspect-square object-cover rounded-xl mb-3">
                    <div class="flex items-center gap-2 mb-4">
                        <input type="checkbox" name="delete_image" id="delete_image" value="1"
                               class="w-4 h-4 text-borju-600 bg-gray-100 border-gray-300 rounded-sm focus:ring-borju-500">
                        <label for="delete_image" class="text-sm font-medium text-red-600 cursor-pointer">Hapus foto saat ini (kembali ke default)</label>
                    </div>
                @endif
                <label class="block">
                    <div class="flex flex-col items-center justify-center w-full p-6 text-center border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 hover:border-borju-400">
                        <p class="text-sm text-gray-500">Klik untuk upload foto</p>
                        <p class="text-xs text-gray-400 mt-1">JPG/PNG/WebP, maks 5MB</p>
                    </div>
                    <input type="file" name="image" accept="image/*" class="hidden" onchange="this.previousElementSibling.querySelector('p').textContent = this.files[0]?.name ?? 'Klik untuk upload'">
                </label>
            </div>

            <button type="submit" class="w-full text-white bg-borju-600 hover:bg-borju-700 focus:ring-4 focus:outline-none focus:ring-borju-200 font-bold rounded-lg text-sm px-5 py-3 text-center shadow-sm">
                {{ isset($menuItem) ? 'Simpan Perubahan' : 'Tambah Menu' }}
            </button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
@php
    $variationsJson = isset($menuItem)
        ? $menuItem->variations->map(function ($v) {
            return [
                'id'          => $v->id,
                'name'        => $v->name,
                'type'        => $v->type,
                'is_required' => $v->is_required,
                'options'     => $v->options->map(function ($o) {
                    return [
                        'id'             => $o->id,
                        'label'          => $o->label,
                        'price_addition' => (float) $o->price_addition
                    ];
                })->toArray(),
            ];
        })->toArray()
        : [];
@endphp
function menuForm() {
    return {
        variations: {!! json_encode($variationsJson) !!},
        openVariations: {!! json_encode(empty($variationsJson) ? [] : [0]) !!},
        categoryDefaults: {!! json_encode($categoryDefaults) !!},
        categoryId: '{{ old('category_id', $menuItem->category_id ?? '') }}',
        description: {!! json_encode(old('description', $menuItem->description ?? '')) !!},
        onCategoryChange() {
            const currentDesc = this.description ? this.description.trim() : '';
            const isDefaultOrEmpty = !currentDesc || Object.values(this.categoryDefaults).includes(currentDesc);
            
            if (isDefaultOrEmpty && this.categoryDefaults[this.categoryId]) {
                this.description = this.categoryDefaults[this.categoryId];
            }
        },
        addVariation() {
            this.variations.push({ name: '', type: 'radio', is_required: false, options: [{label:'',price_addition:0}] });
            this.openVariations = [this.variations.length - 1];
        },
        isVariationOpen(index) {
            return this.openVariations.includes(index);
        },
        toggleVariation(index) {
            this.openVariations = this.isVariationOpen(index)
                ? this.openVariations.filter((item) => item !== index)
                : [...this.openVariations, index];
        },
        removeVariation(index) {
            this.variations.splice(index, 1);
            this.openVariations = this.openVariations
                .filter((item) => item !== index)
                .map((item) => item > index ? item - 1 : item);
        },
        moveOption(vi, oi, direction) {
            const options = this.variations[vi].options;
            if (direction === 'up' && oi > 0) {
                const temp = options[oi];
                options[oi] = options[oi - 1];
                options[oi - 1] = temp;
            } else if (direction === 'down' && oi < options.length - 1) {
                const temp = options[oi];
                options[oi] = options[oi + 1];
                options[oi + 1] = temp;
            }
            this.variations[vi].options = [...options];
        },
        moveVariation(vi, direction) {
            if (direction === 'up' && vi > 0) {
                const temp = this.variations[vi];
                this.variations[vi] = this.variations[vi - 1];
                this.variations[vi - 1] = temp;
                
                this.openVariations = this.openVariations.map(idx => {
                    if (idx === vi) return vi - 1;
                    if (idx === vi - 1) return vi;
                    return idx;
                });
            } else if (direction === 'down' && vi < this.variations.length - 1) {
                const temp = this.variations[vi];
                this.variations[vi] = this.variations[vi + 1];
                this.variations[vi + 1] = temp;
                
                this.openVariations = this.openVariations.map(idx => {
                    if (idx === vi) return vi + 1;
                    if (idx === vi + 1) return vi;
                    return idx;
                });
            }
            this.variations = [...this.variations];
        },
    }
}
</script>
@endpush
