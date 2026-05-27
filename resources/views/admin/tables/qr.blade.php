@extends('admin.layout')
@section('title', 'QR Code - '.$table->name)
@section('page-title', 'QR Code - '.$table->name)
@section('topbar-actions')
    <a href="{{ route('admin.tables.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Kembali</a>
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
    tableName: '{{ $table->name }}',
    tableNumber: '{{ $table->number }}',
    qrUrl: '{{ $url }}',
    qrSvg: '',
    init() {
        const svgEl = this.$refs.qrSource.querySelector('svg');
        this.qrSvg = svgEl ? svgEl.outerHTML : this.$refs.qrSource.innerHTML;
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
    <!-- Screen View -->
    <div class="max-w-sm mx-auto text-center space-y-6">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8">
            <p class="text-lg font-bold text-gray-900 mb-1" x-text="tableName"></p>
            <p class="text-sm text-gray-400 mb-6">Scan QR ini untuk memesan</p>
            <div x-ref="qrSource" class="flex justify-center mb-6 p-4 bg-white rounded-2xl border border-gray-100 [&>svg]:w-full [&>svg]:h-full">
                {!! $qrCode !!}
            </div>
            <p class="text-xs text-gray-400 break-all" x-text="qrUrl"></p>
        </div>
        
        <div class="flex flex-col gap-2">
            <button @click="printQr()" class="w-full flex items-center justify-center gap-2 bg-borju-600 hover:bg-borju-700 text-white py-3 rounded-xl font-bold transition-colors">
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
            <a href="{{ $url }}" target="_blank" class="w-full text-center border border-gray-200 text-gray-700 py-2.5 rounded-xl font-semibold hover:bg-gray-50 transition-colors">
                Buka Link Menu
            </a>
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
