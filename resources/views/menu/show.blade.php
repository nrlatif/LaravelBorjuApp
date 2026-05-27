<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $table->name }} - Kedai Sambel Borju</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Montserrat:wght@600;700;800&display=swap" rel="stylesheet">
    <!-- Favicon / Page Tab Icon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo-b.png') }}?v=2">

    <!-- SEO & Open Graph Meta Tags -->
    <meta property="og:title" content="{{ $table->name }} - Kedai Sambel Borju">
    <meta property="og:description" content="Pesan makanan dan minuman langsung dari meja Anda dengan mudah di Kedai Sambel Borju.">
    <meta property="og:image" content="{{ asset('images/logo-b.png') }}">
    <meta property="og:type" content="website">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $table->name }} - Kedai Sambel Borju">
    <meta name="twitter:description" content="Pesan makanan dan minuman langsung dari meja Anda dengan mudah di Kedai Sambel Borju.">
    <meta name="twitter:image" content="{{ asset('images/logo-b.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans bg-gray-50 min-h-screen" x-data="menuApp()">

    {{-- Header --}}
    <div class="bg-borju-800 text-white sticky top-0 z-40 shadow-lg">
        <div class="max-w-xl mx-auto px-4 py-3 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-borju-600 flex items-center justify-center font-black text-white text-lg">B</div>
                <div>
                    <h1 class="font-extrabold text-base leading-tight">Kedai Sambel Borju</h1>
                    <p class="text-borju-300 text-xs">{{ $table->name }}</p>
                </div>
            </div>
            {{-- Cart button --}}
            <button @click.stop="cartOpen = !cartOpen" class="relative inline-flex items-center justify-center text-white bg-borju-600 hover:bg-borju-500 focus:ring-4 focus:outline-none focus:ring-borju-300 rounded-lg p-2.5">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/></svg>
                <span x-show="cartCount > 0" x-text="cartCount"
                      class="absolute -top-1 -right-1 bg-white text-borju-700 text-xs font-bold w-5 h-5 rounded-full flex items-center justify-center"></span>
            </button>
        </div>

        {{-- Category Tabs --}}
        <div class="max-w-xl mx-auto flex gap-2 px-4 pb-3 overflow-x-auto no-scrollbar" x-ref="tabContainer">
            @foreach($categories as $cat)
                <button @click="setCategory('{{ $cat->slug }}')"
                        data-slug="{{ $cat->slug }}"
                        :class="activeCategory === '{{ $cat->slug }}' ? 'bg-white text-borju-700 font-bold shadow-sm' : 'text-borju-200 hover:text-white'"
                        class="shrink-0 px-4 py-1.5 rounded-lg text-sm font-semibold transition-all">
                    {{ $cat->name }}
                </button>
            @endforeach
            <button @click="setCategory('riwayat')"
                    data-slug="riwayat"
                    :class="activeCategory === 'riwayat' ? 'bg-white text-borju-700 font-bold shadow-sm' : 'text-borju-200 hover:text-white'"
                    class="shrink-0 px-4 py-1.5 rounded-lg text-sm font-semibold transition-all flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                </svg>
                Riwayat
            </button>
        </div>
    </div>
    </div>



    {{-- Menu Content --}}
    <div class="max-w-xl mx-auto py-4 pb-32 overflow-hidden"
         x-ref="viewpagerContainer"
         @touchstart="handleTouchStart($event)"
         @touchmove="handleTouchMove($event)"
         @touchend="handleTouchEnd($event)">
        <div class="flex items-start transition-transform duration-300 ease-out w-full"
             :style="{ transform: `translateX(-${categorySlugs.indexOf(activeCategory) * 100}%)` }">
            @foreach($categories as $cat)
                <div x-ref="cat_{{ $cat->slug }}"
                     :class="visibleCategories.includes('{{ $cat->slug }}') ? 'h-auto' : 'h-0 overflow-hidden'"
                     class="w-full shrink-0 snap-start px-4">
                    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden divide-y divide-gray-100">
                        @forelse($cat->availableMenuItems as $item)
                            <div class="flex p-3 gap-3">
                                {{-- Image --}}
                                <div class="w-24 h-24 shrink-0 rounded-lg overflow-hidden bg-borju-100">
                                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}"
                                         class="w-full h-full object-cover">
                                </div>
                                {{-- Info --}}
                                <div class="flex-1 flex flex-col justify-between py-0.5">
                                    <div>
                                        <h3 class="font-bold text-gray-900 text-sm leading-snug">{{ $item->name }}</h3>
                                        @if($item->description)
                                            <p class="text-xs text-gray-400 mt-0.5 line-clamp-2 leading-relaxed">{{ $item->description }}</p>
                                        @endif
                                    </div>
                                    <div class="flex items-center justify-between mt-1">
                                        <p class="font-extrabold text-borju-700 text-base">{{ $item->formatted_price }}</p>
                                        <button @click="openVariation(menuItems[{{ $item->id }}])"
                                                class="inline-flex items-center justify-center w-8 h-8 text-sm font-bold text-white bg-borju-600 rounded-lg hover:bg-borju-700 focus:ring-4 focus:outline-none focus:ring-borju-200 transition-colors shadow-sm">+</button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-12 px-4 text-gray-400 bg-white">
                                <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                </div>
                                <p class="text-sm font-medium text-gray-500">Belum ada menu di kategori ini</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            @endforeach

            {{-- History Content --}}
            <div x-ref="cat_riwayat"
                 :class="visibleCategories.includes('riwayat') ? 'h-auto' : 'h-0 overflow-hidden'"
                 class="w-full shrink-0 snap-start px-4">

            {{-- Loading State --}}
            <div x-show="historyLoading" class="space-y-4" role="status">
                <template x-for="i in [1, 2, 3]">
                    <div class="p-4 bg-white border border-gray-200 rounded-xl space-y-3 animate-pulse shadow-sm">
                        <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                            <div class="space-y-2">
                                <div class="h-2.5 bg-gray-200 rounded-full w-24"></div>
                                <div class="h-3 bg-gray-200 rounded-full w-32"></div>
                            </div>
                            <div class="h-5 bg-gray-200 rounded-full w-16"></div>
                        </div>
                        <div class="flex items-center justify-between pt-1">
                            <div class="h-3 bg-gray-200 rounded-full w-48"></div>
                            <div class="h-4 bg-gray-200 rounded-full w-20"></div>
                        </div>
                    </div>
                </template>
                <span class="sr-only">Loading...</span>
            </div>

            {{-- Empty State --}}
            <div x-show="!historyLoading && orderHistory.length === 0" class="text-center py-16 bg-white border border-gray-200 rounded-xl px-4 shadow-sm">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
                <p class="text-base font-bold text-gray-800">Belum ada pesanan</p>
                <p class="text-xs text-gray-400 mt-1 max-w-xs mx-auto">Pesanan yang Anda buat lewat perangkat ini di meja ini akan muncul di sini.</p>
                <button @click="setCategory('{{ $categories->first()?->slug }}')" class="mt-4 px-4 py-2 bg-borju-600 hover:bg-borju-700 text-white text-xs font-bold rounded-lg transition-colors shadow-sm">
                    Pesan Sekarang
                </button>
            </div>

            {{-- Order List --}}
            <div x-show="!historyLoading && orderHistory.length > 0" class="space-y-4">
                <template x-for="order in orderHistory" :key="order.id">
                    <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm hover:shadow transition-shadow">
                        {{-- Header kartu --}}
                        <div class="flex items-start justify-between mb-3">
                            <div>
                                <span class="text-xs text-gray-400 block" x-text="order.date"></span>
                                <span class="font-bold text-gray-900 text-sm" x-text="'ID: #' + order.id"></span>
                            </div>
                            {{-- Status Badge --}}
                            <span :class="{
                                'bg-orange-50 text-orange-700 border-orange-200': order.status === 'pending',
                                'bg-blue-50 text-blue-700 border-blue-200': order.status === 'confirmed',
                                'bg-yellow-50 text-yellow-700 border-yellow-200': order.status === 'cooking',
                                'bg-green-50 text-green-700 border-green-200': order.status === 'ready',
                                'bg-gray-50 text-gray-700 border-gray-200': order.status === 'completed',
                                'bg-red-50 text-red-700 border-red-200': order.status === 'cancelled',
                            }" class="text-xs font-bold px-2.5 py-1 rounded-full border" x-text="order.status_label"></span>
                        </div>

                        {{-- Item list summary --}}
                        <div class="border-t border-b border-gray-100 py-3 mb-3">
                            <p class="text-xs text-gray-500 font-medium leading-relaxed" x-text="order.items_summary"></p>
                        </div>

                        {{-- Footer kartu --}}
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-xs text-gray-400 block">Total Bayar</span>
                                <span class="font-extrabold text-borju-700 text-base" x-text="order.total"></span>
                            </div>
                            <div class="flex items-center gap-2">
                                <a :href="order.status_url" class="px-3.5 py-2 border border-gray-200 hover:border-gray-300 text-gray-700 hover:text-gray-800 text-xs font-bold rounded-lg transition-colors flex items-center gap-1 shadow-sm">
                                    Status
                                </a>
                                <a x-show="order.status === 'completed'" :href="order.receipt_url" class="px-3.5 py-2 bg-borju-600 hover:bg-borju-700 text-white text-xs font-bold rounded-lg transition-colors flex items-center gap-1 shadow-sm">
                                    Bukti
                                </a>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>

    {{-- Variation Modal --}}
    <div x-show="variationOpen" role="dialog" aria-modal="true" class="fixed inset-0 z-50 flex items-end sm:items-center justify-center w-full h-full p-0 pointer-events-none sm:p-4">
        <div x-show="variationOpen"
             x-transition:enter="transition-opacity ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="closeVariation()"
             class="absolute inset-0 bg-gray-900/70 pointer-events-auto"></div>
        <div x-show="variationOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="translate-y-full opacity-0 sm:translate-y-4"
             x-transition:enter-end="translate-y-0 opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="translate-y-0 opacity-100"
             x-transition:leave-end="translate-y-full opacity-0 sm:translate-y-4"
             @touchstart.passive="startSheetClose($event)"
             @touchmove.passive="moveSheetClose($event)"
             @touchend="finishSheetClose('variation')"
             @wheel.passive="closeOnWheelDown($event, 'variation')"
             class="relative w-full max-w-md max-h-[85vh] overflow-y-auto bg-white rounded-t-lg sm:rounded-lg shadow pointer-events-auto">
            <div class="p-5">
                <div class="w-12 h-1 mx-auto mb-4 rounded-full bg-gray-200 sm:hidden" aria-hidden="true"></div>
                <div class="flex items-center gap-3 mb-5">
                    <img :src="currentItem.image_url" class="w-16 h-16 rounded-lg object-cover bg-borju-100">
                    <div>
                        <h3 class="font-bold text-gray-900" x-text="currentItem.name"></h3>
                        <p class="text-borju-700 font-extrabold" x-text="'Rp ' + (currentTotal).toLocaleString('id-ID')"></p>
                    </div>
                </div>

                <div class="mb-5 space-y-2" data-accordion="collapse">
                    <template x-for="variation in currentItem.variations ?? []" :key="variation.id">
                        <div class="overflow-hidden border border-gray-200 rounded-lg bg-white">
                            <button type="button"
                                    @click="toggleVariationGroup(variation.id)"
                                    class="flex items-center justify-between w-full gap-3 p-3 text-left hover:bg-gray-50 focus:ring-4 focus:ring-gray-100"
                                    :aria-expanded="isVariationGroupOpen(variation.id).toString()">
                                <span class="flex flex-col gap-1 min-w-0">
                                    <span class="flex items-center gap-2">
                                        <span class="font-bold text-gray-900 text-sm truncate" x-text="variation.name"></span>
                                        <span x-show="variation.is_required" class="text-xs font-medium bg-borju-100 text-borju-700 px-2 py-0.5 rounded-sm">Wajib</span>
                                    </span>
                                    <span class="text-xs text-gray-500 truncate" x-text="variationSummary(variation)"></span>
                                </span>
                                <svg class="w-4 h-4 shrink-0 text-gray-500 transition-transform" :class="isVariationGroupOpen(variation.id) ? 'rotate-180' : ''" fill="none" viewBox="0 0 10 6">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                                </svg>
                            </button>

                            <div x-show="isVariationGroupOpen(variation.id)" class="p-3 pt-0 space-y-2 bg-white">
                                <template x-for="option in variation.options" :key="option.id">
                                    <label class="flex items-center justify-between p-3 border rounded-lg cursor-pointer transition-all"
                                           :class="isSelected(variation.id, option.id) ? 'border-borju-500 bg-borju-50' : 'border-gray-100 hover:border-borju-200'">
                                        <div class="flex items-center gap-3">
                                            <input :type="variation.type === 'radio' ? 'radio' : 'checkbox'"
                                                   :name="'var_' + variation.id"
                                                   :checked="isSelected(variation.id, option.id)"
                                                   @change="toggleOption(variation, option)"
                                                   class="w-4 h-4 text-borju-600 bg-gray-100 border-gray-300 focus:ring-borju-500 focus:ring-2">
                                            <span class="text-sm font-medium text-gray-800" x-text="option.label"></span>
                                        </div>
                                        <span x-show="option.price_addition > 0" class="text-xs text-borju-600 font-semibold"
                                              x-text="'+Rp ' + option.price_addition.toLocaleString('id-ID')"></span>
                                    </label>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="mb-4">
                    <label class="text-sm font-medium text-gray-700 block mb-1">Catatan (opsional)</label>
                    <input type="text" x-model="itemNote" placeholder="Mis. tanpa bawang goreng..."
                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-borju-500 focus:border-borju-500 block w-full p-2.5">
                </div>

                <div class="flex items-center gap-3 mb-4">
                    <button @click="qty = Math.max(1, qty-1)" class="inline-flex items-center justify-center w-10 h-10 text-sm font-bold text-gray-900 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-100">-</button>
                    <span class="flex-1 text-center font-bold text-xl" x-text="qty"></span>
                    <button @click="qty++" class="inline-flex items-center justify-center w-10 h-10 text-sm font-bold text-white bg-borju-600 rounded-lg hover:bg-borju-700 focus:ring-4 focus:outline-none focus:ring-borju-200">+</button>
                </div>

                <button @click="addToCart()" class="w-full text-white bg-borju-600 hover:bg-borju-700 focus:ring-4 focus:outline-none focus:ring-borju-200 font-bold rounded-lg text-sm px-5 py-4 text-center">
                    Tambah ke Keranjang - <span x-text="'Rp ' + (currentTotal * qty).toLocaleString('id-ID')"></span>
                </button>
            </div>
        </div>
    </div>

    {{-- QRIS Modal Customer --}}
    <div x-show="qrisModalOpen" role="dialog" aria-modal="true" class="fixed inset-0 z-[60] flex items-center justify-center w-full h-full p-4 pointer-events-none" style="display: none;">
        <div x-show="qrisModalOpen"
             x-transition:enter="transition-opacity ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="qrisModalOpen = false"
             class="absolute inset-0 bg-gray-900/60 pointer-events-auto"></div>
             
        <div x-show="qrisModalOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="translate-y-4 opacity-0"
             x-transition:enter-end="translate-y-0 opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="translate-y-0 opacity-100"
             x-transition:leave-end="translate-y-4 opacity-0"
             class="relative w-full max-w-md overflow-hidden bg-white rounded-xl shadow-xl pointer-events-auto z-[61] border border-gray-200">
            <div class="p-6 text-center">
                <h3 class="font-bold text-gray-900 text-base mb-2">Pembayaran QRIS</h3>
                <p class="text-xs text-gray-500 mb-4">Pindai kode QR di bawah untuk melakukan pembayaran sebesar</p>
                <div class="text-lg font-black text-borju-700 mb-4" x-text="'Rp ' + cartTotal.toLocaleString('id-ID')"></div>
                
                {{-- QRIS Code Image --}}
                <div class="w-72 h-72 mx-auto bg-gray-50 border border-gray-200 rounded-lg flex items-center justify-center p-2 mb-6 cursor-zoom-in" @click="qrisFullscreenOpen = true">
                    <template x-if="qrisImageUrl">
                        <img :src="qrisImageUrl" alt="QRIS Merchant" class="max-w-full max-h-full object-contain">
                    </template>
                    <template x-if="!qrisImageUrl">
                        <div class="text-gray-400 text-xs text-center p-4">
                            <svg class="w-10 h-10 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                            </svg>
                            QRIS belum diaktifkan oleh admin
                        </div>
                    </template>
                </div>
                
                <div class="space-y-2">
                    <button @click="qrisModalOpen = false; submitOrder();" :disabled="submitting"
                            class="w-full text-white bg-borju-600 hover:bg-borju-700 font-bold rounded-lg text-xs py-3 text-center transition-colors">
                        Saya Sudah Bayar / Kirim Pesanan
                    </button>
                    <button @click="qrisModalOpen = false" :disabled="submitting"
                            class="w-full border border-gray-300 hover:bg-gray-50 text-gray-700 font-bold rounded-lg text-xs py-3 text-center transition-colors">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- QRIS Fullscreen Lightbox --}}
    <div x-show="qrisFullscreenOpen" style="display: none;"
         x-transition:enter="transition-opacity ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="qrisFullscreenOpen = false"
         class="fixed inset-0 z-[100] bg-black/95 flex flex-col items-center justify-center p-4 cursor-zoom-out">
        <div class="absolute top-4 right-4 text-white text-sm font-bold flex items-center gap-1.5 bg-black/40 px-3 py-2 rounded-lg">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
            Tutup
        </div>
        <img :src="qrisImageUrl" class="max-w-full max-h-[85vh] object-contain rounded-lg shadow-2xl bg-white p-4" alt="QRIS Fullscreen">
        <p class="text-white text-xs mt-4 font-semibold opacity-80">Klik di mana saja untuk kembali</p>
    </div>



    {{-- Cart Bottom Sheet --}}
    <div x-show="cartOpen"
         class="fixed inset-0 z-50 pointer-events-none flex items-end justify-center">
         
        <!-- Backdrop -->
        <div x-show="cartOpen"
             x-transition:enter="transition-opacity ease-out duration-350"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="cartOpen = false"
             class="fixed inset-0 bg-gray-900/50 pointer-events-auto"></div>

        <!-- Sheet Panel -->
        <div x-show="cartOpen"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transition ease-in duration-250"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full"
             role="region" aria-label="Keranjang"
             class="relative flex flex-col w-full max-w-md max-h-[75vh] mx-auto overflow-y-auto bg-white border border-gray-200 border-b-0 rounded-t-2xl shadow-2xl pointer-events-auto z-10">
             <div class="p-5 flex-1 pb-safe">
                 <div class="w-12 h-1 mx-auto mb-4 rounded-full bg-gray-200" aria-hidden="true"></div>
                 <div class="flex items-center justify-between mb-4">
                     <h3 class="font-extrabold text-gray-900 text-lg">Keranjang Belanja</h3>
                     <button @click="cartOpen = false" class="text-gray-400 bg-transparent hover:bg-gray-100 hover:text-gray-900 rounded-lg text-sm px-3 py-1.5 font-semibold">Tutup</button>
                 </div>

                 <div x-show="cart.length === 0" class="text-center py-12 text-gray-400">
                     <p class="font-medium">Keranjang kamu masih kosong</p>
                 </div>

                 <div x-show="cart.length > 0" class="space-y-4">
                     {{-- 1. Data Pemesan (Identity First) --}}
                     <div class="p-4 bg-borju-50 border border-borju-200 rounded-xl">
                         <p class="text-sm font-bold text-borju-700 mb-2">Data Pemesan</p>
                         <div class="space-y-2">
                             <input type="text" x-model="customerName" placeholder="Nama kamu" maxlength="100"
                                    class="bg-white border border-gray-300 text-gray-900 text-sm font-medium rounded-lg focus:ring-borju-500 focus:border-borju-500 block w-full p-2.5">
                             <input type="tel" x-model="customerPhone" placeholder="Nomor HP (mis. 08123456789)" maxlength="20"
                                    class="bg-white border border-gray-300 text-gray-900 text-sm font-medium rounded-lg focus:ring-borju-500 focus:border-borju-500 block w-full p-2.5">
                         </div>
                     </div>

                     {{-- 2. Daftar Pesanan --}}
                     <div class="space-y-3">
                         <p class="text-sm font-bold text-gray-900">Menu yang Dipesan</p>
                         <template x-for="(item, idx) in cart" :key="idx">
                             <div class="flex items-start gap-3 p-3 border border-gray-200 bg-gray-50 rounded-lg">
                                 <div class="flex-1">
                                     <p class="font-semibold text-gray-900 text-sm" x-text="item.name"></p>
                                     <template x-for="v in item.selectedVariations" :key="v.label">
                                         <span class="inline-block text-xs font-medium bg-borju-100 text-borju-700 px-2.5 py-0.5 rounded-sm mr-1" x-text="v.label"></span>
                                     </template>
                                     <p x-show="item.note" class="text-xs text-gray-400 italic mt-0.5" x-text="item.note"></p>
                                     <p class="text-borju-700 font-bold text-sm mt-1" x-text="'Rp ' + (item.unitPrice * item.qty).toLocaleString('id-ID')"></p>
                                 </div>
                                 <div class="flex items-center gap-2">
                                     <button @click="updateCartQty(idx, -1)" class="inline-flex items-center justify-center w-7 h-7 text-sm font-bold text-gray-900 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-100">-</button>
                                     <span class="font-bold text-sm" x-text="item.qty"></span>
                                     <button @click="updateCartQty(idx, 1)" class="inline-flex items-center justify-center w-7 h-7 text-sm font-bold text-white bg-borju-600 rounded-lg hover:bg-borju-700 focus:ring-4 focus:outline-none focus:ring-borju-200">+</button>
                                 </div>
                             </div>
                         </template>
                     </div>

                     {{-- 3. Metode Pembayaran --}}
                     <div>
                         <label class="text-sm font-bold text-gray-900 block mb-2">Metode pembayaran</label>
                         <div class="grid grid-cols-2 gap-2">
                             <label class="cursor-pointer rounded-lg border p-3 text-sm font-semibold transition-colors text-center"
                                     :class="paymentMethod === 'cash' ? 'border-borju-500 bg-borju-50 text-borju-700' : 'border-gray-200 text-gray-600'">
                                 <input type="radio" value="cash" x-model="paymentMethod" class="sr-only">
                                 Tunai di Kasir
                             </label>
                             <label class="cursor-pointer rounded-lg border p-3 text-sm font-semibold transition-colors text-center"
                                     :class="paymentMethod === 'qris' ? 'border-borju-500 bg-borju-50 text-borju-700' : 'border-gray-200 text-gray-600'">
                                 <input type="radio" value="qris" x-model="paymentMethod" class="sr-only">
                                 QRIS
                             </label>
                         </div>
                     </div>

                     {{-- 4. Ringkasan & Submit --}}
                     <div class="flex justify-between items-center py-3 border-t border-gray-100">
                         <span class="font-bold text-gray-900">Total</span>
                         <span class="font-extrabold text-borju-700 text-xl" x-text="'Rp ' + cartTotal.toLocaleString('id-ID')"></span>
                     </div>
                     <button @click="handleOrderSubmit()" :disabled="submitting || !customerName.trim() || !customerPhone.trim()"
                             class="w-full text-white bg-borju-600 hover:bg-borju-700 focus:ring-4 focus:outline-none focus:ring-borju-200 disabled:opacity-50 font-bold rounded-lg text-sm px-5 py-4 text-center mb-6">
                         <span x-show="!submitting" x-text="(!customerName.trim() || !customerPhone.trim()) ? 'Isi data pemesan dulu' : 'Pesan Sekarang'"></span>
                         <span x-show="submitting">Mengirim pesanan...</span>
                     </button>
                 </div>
             </div>
        </div>
    </div>

    {{-- Floating cart bar --}}
    <div x-show="cart.length > 0 && !cartOpen" x-transition
         class="fixed bottom-0 left-0 right-0 z-40 p-4 pb-safe">
        <div class="max-w-lg mx-auto">
            <button @click.stop="cartOpen = true"
                    class="w-full text-white bg-borju-700 hover:bg-borju-600 focus:ring-4 focus:outline-none focus:ring-borju-200 font-bold rounded-lg text-sm px-5 py-4 flex items-center justify-between shadow-2xl">
                <div class="flex items-center gap-3">
                    <span class="bg-white text-borju-700 text-xs font-extrabold w-6 h-6 rounded-full flex items-center justify-center" x-text="cartCount"></span>
                    <span class="font-semibold">Lihat Keranjang</span>
                </div>
                <span class="font-extrabold" x-text="'Rp ' + cartTotal.toLocaleString('id-ID')"></span>
            </button>
        </div>
    </div>

    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .pb-safe { padding-bottom: max(1rem, env(safe-area-inset-bottom)); }
        .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    </style>
<script>
window.menuApp = function menuApp() {
    const STORAGE_KEY = 'borju_customer_{{ $table->qr_token }}';
    const saved = JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}');

    return {
        menuItems: @json($menuItems),
        categorySlugs: [
            @foreach($categories as $cat)
                '{{ $cat->slug }}',
            @endforeach
            'riwayat'
        ],
        activeCategory: (new URLSearchParams(window.location.search)).get('category') || '{{ $categories->first()?->slug }}',
        visibleCategories: [(new URLSearchParams(window.location.search)).get('category') || '{{ $categories->first()?->slug }}'],
        customerName: saved.name ?? '',
        customerPhone: saved.phone ?? '',
        cart: [],
        cartOpen: false,
        variationOpen: false,
        currentItem: {},
        selectedOptions: {},
        openVariationGroups: [],
        sheetTouchStartY: null,
        sheetTouchDeltaY: 0,
        sheetTouchCanClose: false,
        qty: 1,
        itemNote: '',
        orderNote: '',
        paymentMethod: 'cash',
        qrisImageUrl: '{{ $qrisImage ? Storage::disk('public')->url($qrisImage) : "" }}',
        qrisModalOpen: false,
        qrisFullscreenOpen: false,
        submitting: false,
        orderHistory: [],
        historyLoading: false,

        // Touch swipe state
        touchStartX: null,
        touchStartY: null,
        touchEndX: null,
        touchEndY: null,

        handleOrderSubmit() {
            if (this.paymentMethod === 'qris') {
                this.qrisModalOpen = true;
            } else {
                this.submitOrder();
            }
        },

        init() {
            if (this.activeCategory === 'riwayat') {
                this.fetchHistory();
            }
            this.$nextTick(() => {
                this.centerActiveTab(this.activeCategory);
            });
        },

        setCategory(slug) {
            if (this.activeCategory === slug) return;
            
            const prevSlug = this.activeCategory;
            
            // Set both old and new category to visible (h-auto) during transition
            this.visibleCategories = [prevSlug, slug];
            
            this.$nextTick(() => {
                requestAnimationFrame(() => {
                    this.activeCategory = slug;
                    if (slug === 'riwayat') {
                        this.fetchHistory();
                    }
                    this.centerActiveTab(slug);
                    
                    setTimeout(() => {
                        // Keep only the active category in visible list after transition
                        this.visibleCategories = [slug];
                    }, 300);
                });
            });
        },

        centerActiveTab(slug) {
            this.$nextTick(() => {
                const tabContainer = this.$refs.tabContainer;
                const activeTab = tabContainer?.querySelector(`[data-slug="${slug}"]`);
                if (tabContainer && activeTab) {
                    const containerWidth = tabContainer.offsetWidth;
                    const tabWidth = activeTab.offsetWidth;
                    const tabLeft = activeTab.offsetLeft;
                    tabContainer.scrollTo({
                        left: tabLeft - (containerWidth / 2) + (tabWidth / 2),
                        behavior: 'smooth'
                    });
                }
            });
        },

        handleTouchStart(e) {
            this.touchStartX = e.touches[0].clientX;
            this.touchStartY = e.touches[0].clientY;
        },

        handleTouchMove(e) {
            this.touchEndX = e.touches[0].clientX;
            this.touchEndY = e.touches[0].clientY;
        },

        handleTouchEnd(e) {
            if (this.touchStartX === null || this.touchEndX === null) return;
            
            const diffX = this.touchEndX - this.touchStartX;
            const diffY = this.touchEndY - this.touchStartY;
            
            if (Math.abs(diffX) > Math.abs(diffY) && Math.abs(diffX) > 60) {
                const currentIndex = this.categorySlugs.indexOf(this.activeCategory);
                if (diffX > 0) {
                    if (currentIndex > 0) {
                        this.setCategory(this.categorySlugs[currentIndex - 1]);
                    }
                } else {
                    if (currentIndex < this.categorySlugs.length - 1) {
                        this.setCategory(this.categorySlugs[currentIndex + 1]);
                    }
                }
            }
            
            this.touchStartX = null;
            this.touchStartY = null;
            this.touchEndX = null;
            this.touchEndY = null;
        },

        get cartCount() { return this.cart.reduce((s, i) => s + i.qty, 0); },
        get cartTotal() { return this.cart.reduce((s, i) => s + i.unitPrice * i.qty, 0); },
        get currentTotal() {
            let total = this.currentItem.price ?? 0;
            Object.values(this.selectedOptions).forEach(opts => {
                opts.forEach(o => total += o.price_addition);
            });
            return total;
        },

        saveCustomer() {
            if (this.customerName.trim() && this.customerPhone.trim()) {
                localStorage.setItem(STORAGE_KEY, JSON.stringify({ name: this.customerName, phone: this.customerPhone }));
            }
        },

        openVariation(item) {
            this.currentItem = item;
            this.selectedOptions = {};
            this.openVariationGroups = [];
            this.qty = 1;
            this.itemNote = '';
            // Auto-select first option for required radio
            item.variations?.forEach(v => {
                if (v.type === 'radio' && v.options.length > 0) {
                    this.selectedOptions[v.id] = [v.options[0]];
                }
            });
            this.openVariationGroups = item.variations
                ?.filter(v => v.is_required)
                .map(v => v.id) ?? [];
            this.variationOpen = true;
        },

        closeVariation() {
            this.variationOpen = false;
        },

        isSelected(varId, optId) {
            return (this.selectedOptions[varId] ?? []).some(o => o.id === optId);
        },

        toggleOption(variation, option) {
            if (variation.type === 'radio') {
                this.selectedOptions[variation.id] = [option];
            } else {
                const current = this.selectedOptions[variation.id] ?? [];
                const idx = current.findIndex(o => o.id === option.id);
                if (idx >= 0) current.splice(idx, 1);
                else current.push(option);
                this.selectedOptions[variation.id] = [...current];
            }
        },

        isVariationGroupOpen(variationId) {
            return this.openVariationGroups.includes(variationId);
        },

        toggleVariationGroup(variationId) {
            this.openVariationGroups = this.isVariationGroupOpen(variationId)
                ? this.openVariationGroups.filter(id => id !== variationId)
                : [...this.openVariationGroups, variationId];
        },

        variationSummary(variation) {
            const selected = this.selectedOptions[variation.id] ?? [];

            if (selected.length > 0) {
                return selected.map(option => option.label).join(', ');
            }

            return variation.type === 'radio' ? 'Pilih satu opsi' : 'Pilih jika perlu';
        },

        addToCart() {
            const allSelectedOptions = Object.values(this.selectedOptions).flat();
            this.cart.push({
                menu_item_id: this.currentItem.id,
                name: this.currentItem.name,
                unitPrice: this.currentTotal,
                qty: this.qty,
                note: this.itemNote,
                selectedVariations: allSelectedOptions,
                variation_option_ids: allSelectedOptions.map(o => o.id),
            });
            this.closeVariation();
        },

        updateCartQty(idx, delta) {
            this.cart[idx].qty += delta;
            if (this.cart[idx].qty <= 0) this.cart.splice(idx, 1);
        },

        startSheetClose(event) {
            this.sheetTouchStartY = event.touches[0].clientY;
            this.sheetTouchDeltaY = 0;
            this.sheetTouchCanClose = (event.currentTarget.scrollTop ?? 0) <= 0;
        },

        moveSheetClose(event) {
            if (this.sheetTouchStartY === null) return;
            if ((event.currentTarget.scrollTop ?? 0) > 0) {
                this.sheetTouchCanClose = false;

                return;
            }

            this.sheetTouchDeltaY = event.touches[0].clientY - this.sheetTouchStartY;
        },

        finishSheetClose(target) {
            if (this.sheetTouchCanClose && this.sheetTouchDeltaY > 90) {
                if (target === 'cart') {
                    this.cartOpen = false;
                } else {
                    this.closeVariation();
                }
            }

            this.sheetTouchStartY = null;
            this.sheetTouchDeltaY = 0;
            this.sheetTouchCanClose = false;
        },

        closeOnWheelDown(event, target) {
            if ((event.currentTarget.scrollTop ?? 0) > 0 || event.deltaY > -60) {
                return;
            }

            if (target === 'cart') {
                this.cartOpen = false;
            } else {
                this.closeVariation();
            }
        },

        async submitOrder() {
            if (!this.customerName.trim() || !this.customerPhone.trim()) return;
            this.saveCustomer();
            this.submitting = true;
            try {
                const res = await fetch('{{ route("menu.store", $table->qr_token) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        customer_name: this.customerName,
                        customer_phone: this.customerPhone,
                        customer_note: this.orderNote,
                        payment_method: this.paymentMethod,
                        items: this.cart.map(i => ({
                            menu_item_id: i.menu_item_id,
                            quantity: i.qty,
                            item_note: i.note,
                            variation_option_ids: i.variation_option_ids,
                        })),
                    })
                });
                if (res.redirected) {
                    this.saveOrderToHistoryFromUrl(res.url);
                    window.location.href = res.url;
                    return;
                }
                const data = await res.json();
                if (data.snap_token) {
                    this.saveOrderToHistoryFromUrl(data.status_url);
                    this.openSnapPayment(data);
                    return;
                }
                if (data.redirect) {
                    this.saveOrderToHistoryFromUrl(data.redirect);
                    window.location.href = data.redirect;
                }
            } catch (e) {
                alert('Gagal mengirim pesanan. Coba lagi.');
            }
            this.submitting = false;
        },

        openSnapPayment(data) {
            if (!window.snap) {
                this.saveOrderToHistoryFromUrl(data.status_url);
                window.location.href = data.redirect_url;

                return;
            }

            window.snap.pay(data.snap_token, {
                onSuccess: () => {
                    this.saveOrderToHistoryFromUrl(data.status_url);
                    window.location.href = data.status_url;
                },
                onPending: () => {
                    this.saveOrderToHistoryFromUrl(data.status_url);
                    window.location.href = data.status_url;
                },
                onError: () => {
                    this.saveOrderToHistoryFromUrl(data.status_url);
                    window.location.href = data.status_url;
                },
                onClose: () => {
                    this.saveOrderToHistoryFromUrl(data.status_url);
                    window.location.href = data.status_url;
                },
            });
        },

        saveOrderToHistoryFromUrl(url) {
            if (!url) return;
            const match = url.match(/\/status\/(\d+)/);
            if (match) {
                const orderId = parseInt(match[1]);
                this.saveOrderToHistory(orderId);
            }
        },

        saveOrderToHistory(orderId) {
            if (!orderId) return;
            let history = JSON.parse(localStorage.getItem('borju_order_history') || '[]');
            if (!history.includes(orderId)) {
                history.push(orderId);
                localStorage.setItem('borju_order_history', JSON.stringify(history));
            }
        },

        async fetchHistory() {
            const historyIds = JSON.parse(localStorage.getItem('borju_order_history') || '[]');
            if (historyIds.length === 0) {
                this.orderHistory = [];
                return;
            }
            this.historyLoading = true;
            try {
                const res = await fetch('{{ route("menu.history", $table->qr_token) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        order_ids: historyIds
                    })
                });
                if (res.ok) {
                    this.orderHistory = await res.json();
                } else {
                    console.error('Failed to fetch history');
                }
            } catch (e) {
                console.error(e);
            } finally {
                this.historyLoading = false;
            }
        },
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
