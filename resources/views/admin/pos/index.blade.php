@extends('admin.layout')
@section('title', 'POS (Kasir)')
@section('page-title', 'Point of Sale (Kasir)')

@section('content')
    <div class="h-[calc(100vh-7.5rem)] flex flex-col md:flex-row gap-4 lg:gap-6 -m-4 lg:-m-8 p-4 lg:p-8 relative"
        x-data="posApp()"
        @resize.window="isDesktop = window.innerWidth >= 1024">

        {{-- Left Panel: Menu Grid --}}
        <div :class="activePanel === 'menu' ? 'flex' : 'hidden md:flex'"
            class="flex-1 flex-col h-full overflow-hidden bg-white border border-gray-200 rounded-xl p-4 shadow-sm">
            {{-- Search & Categories --}}
            <div class="space-y-4 mb-4 shrink-0">
                <div class="flex gap-2">
                    <div class="relative flex-1">
                        <input type="text" x-model="searchQuery" placeholder="Cari menu..."
                            class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-borju-500 focus:border-borju-500 block p-3.5 pl-10">
                        <svg class="w-5 h-5 text-gray-400 absolute left-3 top-3.5" fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <button type="button" @click="activePanel = 'cart'"
                        class="md:hidden relative inline-flex items-center justify-center bg-borju-600 hover:bg-borju-700 text-white rounded-xl px-4 py-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 10.5V6a3.75 3.75 0 1,0-7.5 0v3.5m-3.354 0.125-1.556 10.07A2.25 2.25 0 0,0 5.615 22h12.77a2.25 2.25 0 0,0 2.23-2.305l-1.557-10.07a2.25 2.25 0 0,0-2.23-1.92H7.014A2.25 2.25 0 0,0 3.75 10.5h16.5" />
                        </svg>
                        <span x-show="cart.length > 0" x-text="cart.reduce((s, i) => s + i.qty, 0)"
                            class="absolute -top-1.5 -right-1.5 bg-red-600 text-white text-[10px] font-extrabold w-5 h-5 rounded-full flex items-center justify-center"></span>
                    </button>
                </div>

                {{-- Category tabs --}}
                <div class="flex gap-2 overflow-x-auto pb-1 no-scrollbar border-b border-gray-100">
                    <template x-for="cat in categories" :key="cat.id">
                        <button @click="activeCategorySlug = cat.slug; searchQuery = ''"
                            :class="activeCategorySlug === cat.slug && !searchQuery ? 'bg-borju-600 text-white font-bold' : 'bg-gray-50 text-gray-600 hover:bg-gray-100'"
                            class="px-4 py-2 rounded-lg text-xs font-semibold whitespace-nowrap transition-colors"
                            x-text="cat.name">
                        </button>
                    </template>
                </div>
            </div>

            {{-- Menu Grid Scrollable --}}
            <div class="flex-1 overflow-y-auto min-h-0 pr-1">
                {{-- Menu Items --}}
                <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-4">
                    <template x-for="item in filteredMenuItems" :key="item.id">
                        <div @click="selectMenuItem(item)"
                            class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm hover:shadow-md hover:border-borju-300 transition-all cursor-pointer flex flex-col h-full group">
                            {{-- Image --}}
                            <div class="w-full h-28 bg-gray-50 relative shrink-0">
                                <img :src="item.image_url" :alt="item.name"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            </div>
                            {{-- Details --}}
                            <div class="p-3 flex flex-col justify-between flex-1">
                                <div>
                                    <h4 class="font-bold text-gray-800 text-xs line-clamp-2 leading-tight"
                                        x-text="item.name"></h4>
                                </div>
                                <div class="flex items-center justify-between mt-2">
                                    <span class="font-black text-borju-700 text-sm"
                                        x-text="'Rp ' + parseFloat(item.price).toLocaleString('id-ID')"></span>
                                    <span
                                        class="w-6 h-6 rounded-lg bg-borju-50 text-borju-600 flex items-center justify-center font-bold text-sm hover:bg-borju-600 hover:text-white transition-colors">+</span>
                                </div>
                            </div>
                        </div>
                    </template>

                    {{-- Search Empty State --}}
                    <div x-show="filteredMenuItems.length === 0" class="col-span-full text-center py-12 text-gray-400">
                        <p class="font-medium">Menu tidak ditemukan</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Panel: Cart & Checkout --}}
        <div :class="activePanel === 'cart' ? 'flex' : 'hidden md:flex'"
            class="w-full md:w-[400px] lg:w-[760px] xl:w-[840px] flex-col h-full overflow-hidden bg-white border border-gray-200 rounded-xl p-4 shadow-sm">
            <h3
                class="font-bold text-gray-950 text-base border-b border-gray-100 pb-3 mb-3 shrink-0 flex items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-borju-600" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 10.5V6a3.75 3.75 0 1,0-7.5 0v3.5m-3.354 0.125-1.556 10.07A2.25 2.25 0 0,0 5.615 22h12.77a2.25 2.25 0 0,0 2.23-2.305l-1.557-10.07a2.25 2.25 0 0,0-2.23-1.92H7.014A2.25 2.25 0 0,0 3.75 10.5h16.5" />
                    </svg>
                    <span class="font-extrabold tracking-tight">Keranjang</span>
                    <span x-show="cart.length > 0"
                        class="bg-borju-100 text-borju-700 text-xs font-black px-2.5 py-0.5 rounded-full"
                        x-text="cart.reduce((s, i) => s + i.qty, 0)"></span>
                </div>
                {{-- Back button for mobile --}}
                <button type="button" @click="activePanel = 'menu'"
                    class="md:hidden text-xs bg-gray-100 hover:bg-gray-200 text-gray-700 font-extrabold px-3 py-1.5 rounded-lg transition-colors flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                    </svg>
                    Kembali
                </button>
            </h3>

            <div class="flex-1 flex flex-col lg:flex-row gap-4 lg:gap-6 min-h-0 overflow-hidden">
                {{-- STEP 1: Review Items --}}
                <div x-show="cartStep === 1 || isDesktop" class="flex-1 flex flex-col min-h-0">
                {{-- Cart list scrollable --}}
                <div class="flex-1 overflow-y-auto min-h-0 pr-1 space-y-3 mb-4">
                    <template x-for="(item, idx) in cart" :key="idx">
                        <div
                            class="bg-white border border-gray-200 rounded-xl p-3 hover:shadow-md hover:border-gray-300 transition-all flex flex-col gap-2 relative group">
                            <div class="flex gap-3 justify-between items-start">
                                {{-- Left: Item details & Note --}}
                                <div class="flex-1 min-w-0 space-y-1.5">
                                    <div>
                                        <p class="font-bold text-gray-900 text-xs sm:text-sm leading-snug" x-text="item.name"></p>
                                        {{-- Variations --}}
                                        <div class="flex flex-wrap gap-1 mt-1" x-show="item.selectedVariations.length > 0">
                                            <template x-for="v in item.selectedVariations" :key="v.id">
                                                <span
                                                    class="bg-borju-50 text-borju-700 text-[9px] font-bold px-1.5 py-0.5 rounded border border-borju-100/50"
                                                    x-text="v.label"></span>
                                            </template>
                                        </div>
                                    </div>

                                    {{-- Compact Note Input --}}
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-2 flex items-center pointer-events-none">
                                            <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                            </svg>
                                        </div>
                                        <input type="text" x-model="item.note" placeholder="Catatan item..."
                                            class="pl-7 w-full bg-gray-50 border border-gray-200 text-gray-800 text-[10px] rounded-lg p-1.5 focus:ring-1 focus:ring-borju-500 focus:border-borju-500 focus:outline-none placeholder-gray-400/80">
                                    </div>
                                </div>

                                {{-- Right: Delete button & Qty Controller --}}
                                <div class="flex flex-col items-end gap-2.5 shrink-0">
                                    <button @click="cart.splice(idx, 1)"
                                        class="text-gray-400 hover:text-red-650 hover:bg-red-50 p-1 rounded-lg transition-all"
                                        title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>

                                    {{-- Pill Qty Controller --}}
                                    <div class="flex items-center bg-gray-50 rounded-lg p-0.5 border border-gray-200">
                                        <button @click="updateCartQty(idx, -1)"
                                            class="w-5 h-5 rounded bg-white border border-gray-200 flex items-center justify-center text-gray-600 hover:bg-gray-100 active:bg-gray-200 transition-colors shadow-sm font-black text-xs">
                                            -
                                        </button>
                                        <span class="w-6 text-center font-bold text-xs text-gray-800" x-text="item.qty"></span>
                                        <button @click="updateCartQty(idx, 1)"
                                            class="w-5 h-5 rounded bg-borju-600 flex items-center justify-center text-white hover:bg-borju-700 active:bg-borju-800 transition-colors shadow-sm font-black text-xs">
                                            +
                                        </button>
                                    </div>
                                </div>
                            </div>

                            {{-- Bottom row: Pricing --}}
                            <div class="flex items-center justify-between pt-1.5 border-t border-gray-100/70">
                                <span class="text-[10px] text-gray-400 font-semibold"
                                    x-text="'Harga Satuan: Rp ' + parseFloat(item.unitPrice).toLocaleString('id-ID')"></span>
                                <p class="font-black text-borju-700 text-xs sm:text-sm"
                                    x-text="'Rp ' + (parseFloat(item.unitPrice) * item.qty).toLocaleString('id-ID')"></p>
                            </div>
                        </div>
                    </template>

                    {{-- Empty State --}}
                    <div x-show="cart.length === 0" class="flex flex-col items-center justify-center py-16 px-4 text-center">
                        <div
                            class="w-16 h-16 bg-gray-50 border border-gray-100 rounded-full flex items-center justify-center mb-3.5 shadow-inner">
                            <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.75 10.5V6a3.75 3.75 0 1,0-7.5 0v3.5m-3.354 0.125-1.556 10.07A2.25 2.25 0 0,0 5.615 22h12.77a2.25 2.25 0 0,0 2.23-2.305l-1.557-10.07a2.25 2.25 0 0,0-2.23-1.92H7.014A2.25 2.25 0 0,0 3.75 10.5H20.25" />
                            </svg>
                        </div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Keranjang Kosong</p>
                        <p class="text-[11px] text-gray-400 mt-1 max-w-[200px]">Silakan pilih menu makanan atau minuman untuk
                            memulai pesanan.</p>
                    </div>
                </div>

                {{-- Action Area Step 1 --}}
                <div x-show="!isDesktop" class="border-t border-gray-100 pt-3.5 space-y-3 shrink-0 bg-white">
                    {{-- Calculations / Total Card --}}
                    <div
                        class="bg-borju-50 border border-borju-100/70 rounded-xl p-3.5 flex justify-between items-center shadow-sm">
                        <div>
                            <span class="block text-[10px] font-bold text-borju-600 uppercase tracking-wider">Grand Total</span>
                            <span class="text-[11px] text-gray-500 font-semibold"
                                x-text="cart.reduce((s, i) => s + i.qty, 0) + ' item terpilih'"></span>
                        </div>
                        <span class="font-black text-borju-800 text-xl tracking-tight"
                            x-text="'Rp ' + cartTotal.toLocaleString('id-ID')"></span>
                    </div>

                    <div class="pt-1">
                        <button type="button" @click="cartStep = 2" :disabled="cart.length === 0"
                            class="w-full text-white bg-borju-600 hover:bg-borju-700 focus:ring-4 focus:outline-none focus:ring-borju-200 font-bold rounded-xl text-sm py-4 text-center disabled:opacity-50 disabled:cursor-not-allowed transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                            <span>Lanjut ke Pembayaran</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            {{-- STEP 2: Payment & Customer Details --}}
            <div x-show="cartStep === 2 || isDesktop" class="flex-1 flex flex-col min-h-0 lg:border-l lg:border-gray-100 lg:pl-6">
                {{-- Back button inside panel --}}
                <div x-show="!isDesktop" class="shrink-0 mb-3.5">
                    <button type="button" @click="cartStep = 1"
                        class="text-xs font-bold text-borju-600 hover:text-borju-750 transition-colors flex items-center gap-1.5 p-2 bg-borju-50 border border-borju-100 rounded-lg">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                        </svg>
                        Kembali ke Keranjang
                    </button>
                </div>

                {{-- Form fields scrollable --}}
                <div class="flex-1 overflow-y-auto min-h-0 pr-1 space-y-5 mb-4">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1.5">Nama
                                Pelanggan</label>
                            <input type="text" x-model="customerName" placeholder="Nama..."
                                class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-xs rounded-xl p-3 focus:ring-2 focus:ring-borju-500/20 focus:border-borju-600 focus:outline-none font-semibold transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1.5">Nomor
                                HP</label>
                            <input type="text" x-model="customerPhone" placeholder="Nomor HP..."
                                class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-xs rounded-xl p-3 focus:ring-2 focus:ring-borju-500/20 focus:border-borju-600 focus:outline-none font-semibold transition-all">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1.5">Tipe
                            Pesanan</label>
                        <div class="grid grid-cols-2 gap-2 bg-gray-50 p-1 border border-gray-200 rounded-xl">
                            <button type="button" @click="setOrderType('dine_in')"
                                :class="orderType === 'dine_in' ? 'bg-white text-borju-700 font-extrabold shadow-sm border border-gray-200/50' : 'text-gray-600 hover:text-gray-800'"
                                class="py-2.5 rounded-lg text-xs font-semibold text-center transition-all">
                                Makan Di Tempat
                            </button>
                            <button type="button" @click="setOrderType('takeaway')"
                                :class="orderType === 'takeaway' ? 'bg-white text-borju-700 font-extrabold shadow-sm border border-gray-200/50' : 'text-gray-600 hover:text-gray-800'"
                                class="py-2.5 rounded-lg text-xs font-semibold text-center transition-all">
                                Bungkus
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-1.5">Metode
                            Bayar</label>
                        <select x-model="paymentMethod"
                            class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-xs rounded-xl p-3 focus:ring-2 focus:ring-borju-500/20 focus:border-borju-600 focus:outline-none cursor-pointer font-semibold transition-all">
                            <option value="cash">Tunai (Cash)</option>
                            <option value="qris">QRIS Kasir</option>
                        </select>
                    </div>

                    {{-- Cash change return calculator --}}
                    <div x-show="paymentMethod === 'cash'"
                        class="p-4 bg-gray-50 border border-gray-200 rounded-xl space-y-3.5 transition-all">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold text-gray-600">Uang Diterima</span>
                            <div class="relative">
                                <span
                                    class="absolute inset-y-0 left-0 pl-2.5 flex items-center text-xs font-bold text-gray-400">Rp</span>
                                <input type="number" x-model.number="cashAmount" placeholder="0"
                                    class="w-36 pl-7 text-right bg-white border border-gray-200 text-gray-900 text-xs font-extrabold rounded-lg p-2 focus:ring-2 focus:ring-borju-500/20 focus:border-borju-600 focus:outline-none transition-all">
                            </div>
                        </div>

                        {{-- Quick Cash Buttons --}}
                        <div class="flex flex-wrap gap-1.5 justify-end">
                            <button type="button" @click="cashAmount = cartTotal"
                                class="text-[10px] font-bold px-2 py-1.5 bg-white border border-gray-200 text-gray-700 rounded-md hover:bg-gray-100 active:bg-gray-200 transition-all shadow-sm">
                                Uang Pas
                            </button>
                            <button type="button" @click="cashAmount = 20000" x-show="cartTotal <= 20000"
                                class="text-[10px] font-bold px-2 py-1.5 bg-white border border-gray-200 text-gray-700 rounded-md hover:bg-gray-100 active:bg-gray-200 transition-all shadow-sm">
                                20k
                            </button>
                            <button type="button" @click="cashAmount = 50000" x-show="cartTotal <= 50000"
                                class="text-[10px] font-bold px-2 py-1.5 bg-white border border-gray-200 text-gray-700 rounded-md hover:bg-gray-100 active:bg-gray-200 transition-all shadow-sm">
                                50k
                            </button>
                            <button type="button" @click="cashAmount = 100000" x-show="cartTotal <= 100000"
                                class="text-[10px] font-bold px-2 py-1.5 bg-white border border-gray-200 text-gray-700 rounded-md hover:bg-gray-100 active:bg-gray-200 transition-all shadow-sm">
                                100k
                            </button>
                            <button type="button" @click="cashAmount = Math.ceil(cartTotal / 50000) * 50000"
                                x-show="cartTotal > 100000"
                                class="text-[10px] font-bold px-2 py-1.5 bg-white border border-gray-200 text-gray-700 rounded-md hover:bg-gray-100 active:bg-gray-205 transition-all shadow-sm"
                                x-text="'Kelipatan 50k (' + (Math.ceil(cartTotal / 50000) * 50000 / 1000).toLocaleString('id-ID') + 'k)'">
                            </button>
                            <button type="button" @click="cashAmount = Math.ceil(cartTotal / 100000) * 100000"
                                x-show="cartTotal > 100000"
                                class="text-[10px] font-bold px-2 py-1.5 bg-white border border-gray-200 text-gray-700 rounded-md hover:bg-gray-100 active:bg-gray-205 transition-all shadow-sm"
                                x-text="'Kelipatan 100k (' + (Math.ceil(cartTotal / 100000) * 100000 / 1000).toLocaleString('id-ID') + 'k)'">
                            </button>
                        </div>

                        <div class="flex items-center justify-between border-t border-gray-200 pt-2.5 text-xs">
                            <span class="text-xs font-bold text-gray-600">Kembalian</span>
                            <span class="font-black text-sm text-green-700"
                                x-text="'Rp ' + changeAmount.toLocaleString('id-ID')"></span>
                        </div>
                    </div>
                </div>

                {{-- Action Area Step 2 --}}
                <div class="border-t border-gray-100 pt-4 pb-1 space-y-3.5 shrink-0 bg-white">
                    {{-- Calculations / Total Card --}}
                    <div
                        class="bg-borju-50 border border-borju-100/70 rounded-xl p-3.5 flex justify-between items-center shadow-sm">
                        <div>
                            <span class="block text-[10px] font-bold text-borju-600 uppercase tracking-wider">Grand Total</span>
                            <span class="text-[11px] text-gray-500 font-semibold"
                                x-text="cart.reduce((s, i) => s + i.qty, 0) + ' item terpilih'"></span>
                        </div>
                        <span class="font-black text-borju-800 text-xl tracking-tight"
                            x-text="'Rp ' + cartTotal.toLocaleString('id-ID')"></span>
                    </div>

                    {{-- Action buttons --}}
                    <div class="pt-1">
                        <button @click="handlePosSubmit()"
                            :disabled="submitting || cart.length === 0 || !customerName.trim() || (paymentMethod === 'cash' && (parseFloat(cashAmount || 0) < cartTotal))"
                            class="w-full text-white bg-borju-600 hover:bg-borju-700 focus:ring-4 focus:outline-none focus:ring-borju-200 font-bold rounded-xl text-sm py-4 text-center disabled:opacity-50 disabled:cursor-not-allowed transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                            </svg>
                            <span x-text="submitting ? 'Memproses...' : 'Proses & Bayar'"></span>
                        </button>
                    </div>
                </div>
            </div>
            </div>
        </div>

        {{-- Variation Modal --}}
        <div x-show="variationModalOpen" role="dialog" aria-modal="true"
            class="fixed inset-0 z-50 flex items-center justify-center w-full h-full p-4 pointer-events-none">
            <div x-show="variationModalOpen" x-transition:enter="transition-opacity ease-out duration-200"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity ease-in duration-150" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0" @click="closeVariation()"
                class="absolute inset-0 bg-gray-900/60 pointer-events-auto"></div>

            <div x-show="variationModalOpen" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="translate-y-4 opacity-0" x-transition:enter-end="translate-y-0 opacity-100"
                x-transition:leave="transition ease-in duration-150" x-transition:leave-start="translate-y-0 opacity-100"
                x-transition:leave-end="translate-y-4 opacity-0"
                class="relative w-full max-w-md max-h-[85vh] overflow-y-auto bg-white rounded-xl shadow-xl pointer-events-auto z-10 border border-gray-200">
                <div class="p-5">
                    <div class="flex items-center gap-3 mb-5">
                        <img :src="currentItem.image_url" class="w-14 h-14 rounded-lg object-cover bg-gray-100">
                        <div>
                            <h3 class="font-bold text-gray-900 text-sm" x-text="currentItem.name"></h3>
                            <p class="text-borju-700 font-extrabold text-sm"
                                x-text="'Rp ' + (currentTotal).toLocaleString('id-ID')"></p>
                        </div>
                    </div>

                    <div class="mb-5 space-y-3">
                        <template x-for="variation in currentItem.variations ?? []" :key="variation.id">
                            <div class="border border-gray-200 rounded-xl bg-white p-3">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="font-bold text-gray-900 text-xs" x-text="variation.name"></span>
                                    <span x-show="variation.is_required"
                                        class="text-[9px] font-bold bg-borju-100 text-borju-700 px-1.5 py-0.5 rounded">Wajib</span>
                                </div>
                                <div class="space-y-1.5">
                                    <template x-for="option in variation.options" :key="option.id">
                                        <label
                                            class="flex items-center justify-between p-2 border rounded-lg cursor-pointer text-xs transition-colors"
                                            :class="isSelected(variation.id, option.id) ? 'border-borju-500 bg-borju-50' : 'border-gray-100 hover:border-borju-200'">
                                            <div class="flex items-center gap-2">
                                                <input :type="variation.type === 'radio' ? 'radio' : 'checkbox'"
                                                    :name="'pos_var_' + variation.id"
                                                    :checked="isSelected(variation.id, option.id)"
                                                    @change="toggleOption(variation, option)"
                                                    class="w-3.5 h-3.5 text-borju-600 bg-gray-100 border-gray-300 focus:ring-borju-500">
                                                <span class="font-medium text-gray-800" x-text="option.label"></span>
                                            </div>
                                            <span x-show="parseFloat(option.price_addition || 0) > 0"
                                                class="text-[10px] text-borju-600 font-bold"
                                                x-text="'+Rp ' + parseFloat(option.price_addition || 0).toLocaleString('id-ID')"></span>
                                        </label>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="mb-4">
                        <label class="text-xs font-bold text-gray-700 block mb-1">Catatan Item</label>
                        <input type="text" x-model="itemNote" placeholder="Mis. tidak pedas..."
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-xs rounded-lg focus:ring-borju-500 focus:border-borju-500 block w-full p-2.5">
                    </div>

                    <div class="flex items-center gap-3 mb-4">
                        <button @click="qty = Math.max(1, qty-1)"
                            class="w-8 h-8 rounded border border-gray-300 flex items-center justify-center font-bold text-xs hover:bg-gray-100">-</button>
                        <span class="flex-1 text-center font-bold text-sm" x-text="qty"></span>
                        <button @click="qty++"
                            class="w-8 h-8 rounded bg-borju-600 text-white flex items-center justify-center font-bold text-xs hover:bg-borju-700">+</button>
                    </div>

                    <button @click="addToCart()"
                        class="w-full text-white bg-borju-600 hover:bg-borju-700 focus:ring-4 focus:outline-none focus:ring-borju-200 font-bold rounded-lg text-xs py-3 text-center">
                        Tambah - <span x-text="'Rp ' + (currentTotal * qty).toLocaleString('id-ID')"></span>
                    </button>
                </div>
            </div>
        </div>

        {{-- QRIS Modal POS --}}
        <div x-show="qrisModalOpen" role="dialog" aria-modal="true"
            class="fixed inset-0 z-50 flex items-center justify-center w-full h-full p-4 pointer-events-none"
            style="display: none;">
            <div x-show="qrisModalOpen" x-transition:enter="transition-opacity ease-out duration-200"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity ease-in duration-150" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0" @click="qrisModalOpen = false"
                class="absolute inset-0 bg-gray-900/60 pointer-events-auto"></div>

            <div x-show="qrisModalOpen" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="translate-y-4 opacity-0" x-transition:enter-end="translate-y-0 opacity-100"
                x-transition:leave="transition ease-in duration-150" x-transition:leave-start="translate-y-0 opacity-100"
                x-transition:leave-end="translate-y-4 opacity-0"
                class="relative w-full max-w-md overflow-hidden bg-white rounded-xl shadow-xl pointer-events-auto z-10 border border-gray-200">
                <div class="p-6 text-center">
                    <h3 class="font-bold text-gray-900 text-base mb-2">Pembayaran QRIS Kasir</h3>
                    <p class="text-xs text-gray-500 mb-4">Pindai kode QR di bawah untuk melakukan pembayaran sebesar</p>
                    <div class="text-lg font-black text-borju-700 mb-4" x-text="'Rp ' + cartTotal.toLocaleString('id-ID')">
                    </div>

                    {{-- QRIS Code Image --}}
                    <div class="w-72 h-72 mx-auto bg-gray-50 border border-gray-200 rounded-lg flex items-center justify-center p-2 mb-6 cursor-zoom-in"
                        @click="qrisFullscreenOpen = true">
                        <template x-if="qrisImageUrl">
                            <img :src="qrisImageUrl" alt="QRIS Merchant" class="max-w-full max-h-full object-contain">
                        </template>
                        <template x-if="!qrisImageUrl">
                            <div class="text-gray-400 text-xs text-center p-4">
                                <svg class="w-10 h-10 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor"
                                    stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                </svg>
                                QRIS belum diunggah di pengaturan admin
                            </div>
                        </template>
                    </div>

                    <div class="space-y-2">
                        <button @click="qrisModalOpen = false; submitOrder(true);" :disabled="submitting"
                            class="w-full text-white bg-borju-600 hover:bg-borju-700 font-bold rounded-lg text-xs py-3 text-center transition-colors">
                            Konfirmasi Pembayaran Selesai
                        </button>
                        <button @click="qrisModalOpen = false" :disabled="submitting"
                            class="w-full border border-gray-300 hover:bg-gray-50 text-gray-700 font-bold rounded-lg text-xs py-3 text-center transition-colors">
                            Batal
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Floating Cart Button for Mobile --}}
        <div x-show="activePanel === 'menu' && cart.length > 0" style="display: none;"
            class="md:hidden fixed bottom-4 left-4 right-4 z-40">
            <button @click="activePanel = 'cart'"
                class="w-full text-white bg-borju-700 hover:bg-borju-600 font-bold rounded-lg text-sm px-5 py-4 flex items-center justify-between shadow-2xl">
                <div class="flex items-center gap-3">
                    <span
                        class="bg-white text-borju-700 text-xs font-extrabold w-6 h-6 rounded-full flex items-center justify-center"
                        x-text="cart.reduce((s, i) => s + i.qty, 0)"></span>
                    <span>Lihat Keranjang Kasir</span>
                </div>
                <span class="font-extrabold" x-text="'Rp ' + cartTotal.toLocaleString('id-ID')"></span>
            </button>
        </div>

        {{-- QRIS Fullscreen Lightbox --}}
        <div x-show="qrisFullscreenOpen" style="display: none;"
            x-transition:enter="transition-opacity ease-out duration-200" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-in duration-150"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="qrisFullscreenOpen = false"
            class="fixed inset-0 z-[100] bg-black/95 flex flex-col items-center justify-center p-4 cursor-zoom-out">
            <div
                class="absolute top-4 right-4 text-white text-sm font-bold flex items-center gap-1.5 bg-black/40 px-3 py-2 rounded-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
                Tutup
            </div>
            <img :src="qrisImageUrl" class="max-w-full max-h-[85vh] object-contain rounded-lg shadow-2xl bg-white p-4"
                alt="QRIS Fullscreen">
            <p class="text-white text-xs mt-4 font-semibold opacity-80">Klik di mana saja untuk kembali</p>
        </div>

        {{-- Receipt Preview Modal POS --}}
        <div x-show="receiptModalOpen" role="dialog" aria-modal="true" class="fixed inset-0 z-50 flex items-center justify-center w-full h-full p-4 pointer-events-none" style="display: none;">
            <div x-show="receiptModalOpen"
                 x-transition:enter="transition-opacity ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="closeReceiptModal()"
                 class="absolute inset-0 bg-gray-900/60 pointer-events-auto"></div>
                 
            <div x-show="receiptModalOpen"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="translate-y-4 opacity-0"
                 x-transition:enter-end="translate-y-0 opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="translate-y-0 opacity-100"
                 x-transition:leave-end="translate-y-4 opacity-0"
                 class="relative w-full max-w-sm overflow-hidden bg-white rounded-xl shadow-xl pointer-events-auto z-10 border border-gray-200 flex flex-col max-h-[90vh]">
                
                {{-- Modal Header --}}
                <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between shrink-0 bg-gray-50">
                    <h3 class="font-extrabold text-gray-900 text-sm">Preview Struk Pembayaran</h3>
                    <button @click="closeReceiptModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                
                {{-- Receipt IFrame container --}}
                <div class="flex-1 min-h-0 bg-gray-50 p-4 flex justify-center">
                    <iframe id="receipt-iframe" :src="receiptUrl" class="w-full max-w-[300px] h-[55vh] border border-gray-200 rounded-lg bg-white shadow-inner"></iframe>
                </div>
                
                {{-- Modal Actions --}}
                <div class="p-4 border-t border-gray-100 bg-white space-y-2 shrink-0">
                    <button @click="printReceiptIframe()"
                            class="w-full text-white bg-borju-600 hover:bg-borju-700 font-bold rounded-xl text-xs py-3 text-center transition-colors shadow-sm flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.82l-.24-2.08A1.85 1.85 0 018.32 9.85h7.36a1.85 1.85 0 011.84 1.89l-.24 2.08m-10.64 0a1.78 1.78 0 00-1.72 1.85v3.13c0 .9.73 1.63 1.63 1.63h10.94c.9 0 1.63-.73 1.63-1.63v-3.13c0-.99-.78-1.8-1.72-1.85m-10.64 0h10.64M12 13.5v-3m0 0l-1.5 1.5M12 10.5l1.5 1.5" />
                        </svg>
                        Cetak Struk
                    </button>
                    <button @click="closeReceiptModal()"
                            class="w-full border border-gray-305 hover:bg-gray-50 text-gray-700 font-bold rounded-xl text-xs py-3 text-center transition-colors">
                        Selesai & Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <style>
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>

    <script>
        window.posApp = function posApp() {
            return {
                categories: @json($categories),
                tables: @json($tables),
                menuItems: @json($menuItems),
                searchQuery: '',
                activeCategorySlug: '{{ $categories->first()?->slug }}',

                cart: [],
                customerName: '',
                customerPhone: '',
                customerNote: '',
                tableId: null,
                orderType: 'dine_in',
                activePanel: 'menu',
                paymentMethod: 'cash',
                qrisImageUrl: '{{ $qrisImage ? Storage::disk('public')->url($qrisImage) : "" }}',
                qrisModalOpen: false,
                qrisFullscreenOpen: false,
                receiptModalOpen: false,
                receiptUrl: '',
                cartStep: 1,
                isDesktop: window.innerWidth >= 1024,
                cashAmount: null,
                submitting: false,

                handlePosSubmit() {
                    if (this.paymentMethod === 'qris') {
                        this.qrisModalOpen = true;
                    } else {
                        this.submitOrder(true);
                    }
                },

                variationModalOpen: false,
                currentItem: {},
                selectedOptions: {},
                qty: 1,
                itemNote: '',

                init() {
                    const dt = this.dineInTables;
                    if (dt.length > 0) {
                        this.tableId = dt[0].id;
                    }
                },

                get takeawayTable() {
                    return this.tables.find(t => t.number === 0 || t.name.toLowerCase().includes('takeaway') || t.name.toLowerCase().includes('bungkus'));
                },

                get dineInTables() {
                    return this.tables.filter(t => t.number !== 0 && !t.name.toLowerCase().includes('takeaway') && !t.name.toLowerCase().includes('bungkus'));
                },

                setOrderType(type) {
                    this.orderType = type;
                    if (type === 'takeaway') {
                        const tk = this.takeawayTable;
                        if (tk) this.tableId = tk.id;
                    } else {
                        const dt = this.dineInTables;
                        if (dt.length > 0) {
                            this.tableId = dt[0].id;
                        }
                    }
                },

                get filteredMenuItems() {
                    const query = this.searchQuery.trim().toLowerCase();
                    const items = Object.values(this.menuItems);
                    if (query) {
                        return items.filter(item => item.name.toLowerCase().includes(query));
                    }
                    return items.filter(item => {
                        const category = this.categories.find(c => c.slug === this.activeCategorySlug);
                        return category ? item.category_id === category.id : false;
                    });
                },

                get cartTotal() {
                    return this.cart.reduce((sum, item) => sum + (item.unitPrice * item.qty), 0);
                },

                get changeAmount() {
                    const paid = parseFloat(this.cashAmount) || 0;
                    if (paid < this.cartTotal) return 0;
                    return paid - this.cartTotal;
                },

                get currentTotal() {
                    let total = parseFloat(this.currentItem.price ?? 0);
                    Object.values(this.selectedOptions).forEach(opts => {
                        opts.forEach(o => total += parseFloat(o.price_addition ?? 0));
                    });
                    return total;
                },

                selectMenuItem(item) {
                    if (!item.variations || item.variations.length === 0) {
                        // Instantly add to cart or increment quantity if duplicate
                        const existingIdx = this.cart.findIndex(i =>
                            i.menu_item_id === item.id &&
                            (!i.variation_option_ids || i.variation_option_ids.length === 0) &&
                            !i.note
                        );
                        if (existingIdx >= 0) {
                            this.cart[existingIdx].qty += 1;
                        } else {
                            this.cart.push({
                                menu_item_id: item.id,
                                name: item.name,
                                unitPrice: parseFloat(item.price || 0),
                                qty: 1,
                                note: '',
                                selectedVariations: [],
                                variation_option_ids: [],
                            });
                        }
                    } else {
                        this.openVariation(item);
                    }
                },

                openVariation(item) {
                    this.currentItem = item;
                    this.selectedOptions = {};
                    this.qty = 1;
                    this.itemNote = '';

                    // Auto-select first option for required variations
                    item.variations?.forEach(v => {
                        if (v.type === 'radio' && v.options.length > 0) {
                            this.selectedOptions[v.id] = [v.options[0]];
                        }
                    });
                    this.variationModalOpen = true;
                },

                closeVariation() {
                    this.variationModalOpen = false;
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

                addToCart() {
                    const allSelectedOptions = Object.values(this.selectedOptions).flat();
                    const varIds = allSelectedOptions.map(o => o.id).sort().join(',');

                    const existingIdx = this.cart.findIndex(i => {
                        const iVarIds = (i.variation_option_ids ?? []).slice().sort().join(',');
                        return i.menu_item_id === this.currentItem.id && iVarIds === varIds && i.note === this.itemNote;
                    });

                    if (existingIdx >= 0) {
                        this.cart[existingIdx].qty += this.qty;
                    } else {
                        this.cart.push({
                            menu_item_id: this.currentItem.id,
                            name: this.currentItem.name,
                            unitPrice: parseFloat(this.currentTotal || 0),
                            qty: this.qty,
                            note: this.itemNote,
                            selectedVariations: allSelectedOptions,
                            variation_option_ids: allSelectedOptions.map(o => o.id),
                        });
                    }
                    this.closeVariation();
                },

                updateCartQty(idx, delta) {
                    this.cart[idx].qty += delta;
                    if (this.cart[idx].qty <= 0) this.cart.splice(idx, 1);
                },

                async submitOrder(processPayment) {
                    if (this.cart.length === 0 || !this.customerName.trim()) return;
                    this.submitting = true;
                    try {
                        const res = await fetch('{{ route("admin.pos.store") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                            body: JSON.stringify({
                                table_id: this.tableId,
                                customer_name: this.customerName,
                                customer_phone: this.customerPhone || null,
                                customer_note: this.customerNote || null,
                                payment_method: this.paymentMethod,
                                process_payment: processPayment,
                                items: this.cart.map(i => ({
                                    menu_item_id: i.menu_item_id,
                                    quantity: i.qty,
                                    item_note: i.note,
                                    variation_option_ids: i.variation_option_ids,
                                })),
                            })
                        });

                        const data = await res.json();
                        if (data.success && data.redirect_url) {
                            if (data.redirect_url.includes('/receipt')) {
                                this.receiptUrl = data.redirect_url;
                                this.receiptModalOpen = true;

                                // Reset POS state
                                this.cart = [];
                                this.customerName = '';
                                this.customerPhone = '';
                                this.customerNote = '';
                                this.cartStep = 1;
                                this.cashAmount = null;
                                this.setOrderType('dine_in');
                            } else {
                                if (window.spaNavigate) {
                                    window.spaNavigate(data.redirect_url);
                                } else {
                                    window.location.href = data.redirect_url;
                                }
                            }
                        } else {
                            alert('Gagal memproses pesanan.');
                        }
                    } catch (e) {
                        console.error(e);
                        alert('Terjadi kesalahan jaringan.');
                    }
                    this.submitting = false;
                },

                closeReceiptModal() {
                    this.receiptModalOpen = false;
                    this.receiptUrl = '';
                },

                printReceiptIframe() {
                    const iframe = document.getElementById('receipt-iframe');
                    if (iframe) {
                        iframe.contentWindow.focus();
                        iframe.contentWindow.print();
                    }
                }
            }
        }
    </script>
@endsection