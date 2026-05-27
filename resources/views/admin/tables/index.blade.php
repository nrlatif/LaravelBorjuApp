@extends('admin.layout')
@section('title', 'Meja & QR Code')
@section('page-title', 'Meja & QR Code')
@section('topbar-actions')
    <a href="{{ route('admin.tables.create') }}" class="text-white bg-borju-600 hover:bg-borju-700 focus:ring-4 focus:outline-none focus:ring-borju-200 font-medium rounded-lg text-sm px-4 py-2 text-center">+ Tambah Meja</a>
@endsection

@section('content')
<!-- Custom print & screen styles for QR Code -->
<style>
    @media screen {
        .print-only {
            display: none !important;
        }
    }
    @media print {
        /* Hide everything */
        body * {
            visibility: hidden !important;
        }
        /* Show print area only */
        .print-only, .print-only * {
            visibility: visible !important;
        }
        .print-only {
            position: fixed !important;
            left: 0 !important;
            top: 0 !important;
            width: 100% !important;
            height: 100% !important;
            background: white !important;
            z-index: 9999999 !important;
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            justify-content: center !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .print-card {
            border: 2px dashed #9ca3af !important;
            padding: 40px !important;
            border-radius: 24px !important;
            background: white !important;
            width: 380px !important;
            text-align: center !important;
            box-shadow: none !important;
        }
        .print-card svg {
            width: 280px !important;
            height: 280px !important;
            margin: 0 auto !important;
        }
    }
</style>

<div x-data="{
    showModal: false,
    tableName: '',
    tableNumber: '',
    qrUrl: '',
    qrSvg: '',
    openModal(name, number, url, svgSourceId) {
        this.tableName = name;
        this.tableNumber = number;
        this.qrUrl = url;
        const sourceEl = document.getElementById(svgSourceId);
        if (sourceEl) {
            const svgEl = sourceEl.querySelector('svg');
            this.qrSvg = svgEl ? svgEl.outerHTML : sourceEl.innerHTML;
        }
        this.showModal = true;
    },
    printQr() {
        window.print();
    },
    downloadSVG() {
        // Create an SVG blob and download it
        const blob = new Blob([this.qrSvg], { type: 'image/svg+xml;charset=utf-8' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = `QR_Code_${this.tableName.replace(/\s+/g, '_')}.svg`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
    },
    downloadPNG() {
        const svgString = this.qrSvg;
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');
        const size = 1200; // High resolution
        canvas.width = size;
        canvas.height = size;
        
        const img = new Image();
        // Convert SVG markup to Base64 to safely load into image source
        const svg64 = btoa(unescape(encodeURIComponent(svgString)));
        img.src = 'data:image/svg+xml;base64,' + svg64;
        
        img.onload = () => {
            // Fill background with white (essential for scanning printed QR codes)
            ctx.fillStyle = '#FFFFFF';
            ctx.fillRect(0, 0, size, size);
            
            // Draw QR code centered with padding (10% padding on each side)
            const padding = size * 0.1;
            const drawSize = size - (padding * 2);
            ctx.drawImage(img, padding, padding, drawSize, drawSize);
            
            // Trigger download
            const url = canvas.toDataURL('image/png');
            const link = document.createElement('a');
            link.href = url;
            link.download = `QR_Code_${this.tableName.replace(/\s+/g, '_')}.png`;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        };
    }
}">
    <!-- Grid of Tables -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
        @forelse($tables as $table)
            @php
                $url = route('menu.show', $table->qr_token);
                // Pre-generate the QR Code SVG for each table
                $qrCodeSvg = SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
                    ->size(300)
                    ->errorCorrection('H')
                    ->generate($url);
            @endphp
            <!-- Source element holding the SVG -->
            <div id="qr-source-{{ $table->id }}" class="hidden">
                {!! $qrCodeSvg !!}
            </div>

            <div class="overflow-hidden bg-white border border-gray-200 rounded-lg shadow-sm">
                <div class="p-5">
                    <div class="flex items-start justify-between mb-3">
                        <div>
                            <p class="font-bold text-gray-900 text-lg">{{ $table->name }}</p>
                            <p class="text-xs text-gray-400">Meja #{{ $table->number }}</p>
                        </div>
                        <div class="flex items-center gap-1.5">
                            @if($table->active_orders_count > 0)
                                <span class="text-xs font-medium px-2.5 py-0.5 rounded-sm bg-amber-100 text-amber-700">{{ $table->active_orders_count }} aktif</span>
                            @endif
                            <span class="text-xs font-medium px-2.5 py-0.5 rounded-sm {{ $table->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $table->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-gray-400 font-mono break-all">
                        <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                        {{ substr($table->qr_token, 0, 16) }}...
                    </div>
                </div>
                <div class="px-5 pb-5 flex flex-col gap-2">
                    <button type="button"
                            @click="openModal('{{ $table->name }}', '{{ $table->number }}', '{{ $url }}', 'qr-source-{{ $table->id }}')"
                            class="w-full text-white bg-borju-600 hover:bg-borju-700 focus:ring-4 focus:outline-none focus:ring-borju-200 font-medium rounded-lg text-sm px-4 py-2 text-center transition-colors">
                        Lihat & Download QR
                    </button>
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('admin.tables.edit', $table) }}" class="text-center text-xs text-gray-900 bg-white border border-gray-300 hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-100 font-medium rounded-lg px-3 py-1.5 transition-colors">Edit</a>
                        <form method="POST" action="{{ route('admin.tables.destroy', $table) }}" onsubmit="return confirm('Hapus meja ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-full text-xs text-red-700 bg-white border border-red-200 hover:bg-red-50 focus:ring-4 focus:outline-none focus:ring-red-100 font-medium rounded-lg px-3 py-1.5 transition-colors">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-16 text-gray-400">Belum ada meja. Tambah meja untuk generate QR code.</div>
        @endforelse
    </div>

    <!-- QR Modal Overlay -->
    <div x-show="showModal"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
         style="display: none;">
        
        <!-- Modal Content Box -->
        <div x-show="showModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 translate-y-4"
             @click.outside="showModal = false"
             class="w-full max-w-md bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden">
            
            <!-- Header -->
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-gray-900" x-text="tableName"></h3>
                    <p class="text-xs text-gray-400 font-medium" x-text="'Meja #' + tableNumber"></p>
                </div>
                <button @click="showModal = false" class="text-gray-400 hover:text-gray-600 transition-colors p-1.5 hover:bg-gray-50 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            
            <!-- Body -->
            <div class="p-6 text-center space-y-6">
                <!-- QR Card Preview -->
                <div class="bg-gray-50 rounded-2xl border border-gray-100 p-6 flex flex-col items-center justify-center">
                    <div class="w-60 h-60 bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex items-center justify-center [&>svg]:w-full [&>svg]:h-full" x-html="qrSvg">
                    </div>
                    <p class="mt-4 text-xs text-gray-400 font-mono break-all max-w-[280px]" x-text="qrUrl"></p>
                </div>
                
                <!-- Action Buttons -->
                <div class="flex flex-col gap-2">
                    <button @click="printQr()" class="w-full flex items-center justify-center gap-2 bg-borju-600 hover:bg-borju-700 text-white py-3 rounded-xl font-bold transition-colors focus:ring-4 focus:ring-borju-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        Print QR Code
                    </button>
                    
                    <div class="grid grid-cols-2 gap-2">
                        <button @click="downloadPNG()" class="flex items-center justify-center gap-2 border border-gray-200 text-gray-700 py-2.5 rounded-xl font-semibold hover:bg-gray-50 transition-colors">
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            Download PNG
                        </button>
                        <button @click="downloadSVG()" class="flex items-center justify-center gap-2 border border-gray-200 text-gray-700 py-2.5 rounded-xl font-semibold hover:bg-gray-50 transition-colors">
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            Download SVG
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Print Only Element (Used dynamically by window.print()) -->
    <div id="print-area" class="print-only">
        <div class="print-card">
            <h2 style="font-size: 24px; font-weight: bold; margin-bottom: 2px; color: #111827;" x-text="tableName"></h2>
            <p style="font-size: 14px; color: #6b7280; margin-bottom: 24px;">Scan QR ini untuk memesan</p>
            <div style="display: flex; justify-content: center; margin-bottom: 24px;" x-html="qrSvg"></div>
            <p style="font-size: 10px; color: #9ca3af; word-break: break-all; max-width: 280px; margin: 0 auto; font-family: monospace;" x-text="qrUrl"></p>
        </div>
    </div>
</div>
@endsection
