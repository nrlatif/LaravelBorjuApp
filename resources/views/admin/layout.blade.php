<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Kedai Sambel Borju</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Montserrat:wght@600;700;800&display=swap" rel="stylesheet">
    <!-- Favicon / Page Tab Icon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo-b.png') }}?v=2">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="font-sans bg-gray-50 h-full" x-data="{ sidebarOpen: false, sidebarCollapsed: localStorage.getItem('sidebarCollapsed') === 'true' }">

    {{-- Mobile overlay --}}
    <div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false"
         class="fixed inset-0 z-40 bg-black/60 lg:hidden"></div>

    {{-- Sidebar --}}
    <aside class="fixed inset-y-0 left-0 z-50 w-64 bg-borju-800 flex flex-col transition-all duration-300"
           :class="{
               'translate-x-0': sidebarOpen,
               '-translate-x-full': !sidebarOpen,
               'lg:-translate-x-full': sidebarCollapsed,
               'lg:translate-x-0': !sidebarCollapsed
           }">

        {{-- Logo --}}
        <div class="flex items-center gap-3 px-6 py-5 border-b border-borju-700">
            <div class="w-10 h-10 rounded-xl bg-borju-600 flex items-center justify-center font-black text-white text-xl font-display">B</div>
            <div>
                <p class="text-white font-bold text-sm leading-tight">Sambel Borju</p>
                <p class="text-borju-300 text-xs">Admin Panel</p>
            </div>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto">
            @php
                $nav = [
                    ['route' => 'admin.dashboard',       'label' => 'Dashboard',   'match' => 'admin.dashboard'],
                    ['route' => 'admin.orders.index',    'label' => 'Pesanan',     'match' => 'admin.orders.*'],
                    ['route' => 'admin.categories.index','label' => 'Kategori',    'match' => 'admin.categories.*'],
                    ['route' => 'admin.menu-items.index','label' => 'Menu',        'match' => 'admin.menu-items.*'],
                    ['route' => 'admin.tables.index',    'label' => 'Meja & QR',   'match' => 'admin.tables.*'],
                    ['route' => 'admin.reports.index',   'label' => 'Laporan',     'match' => 'admin.reports.*'],
                    ['route' => 'admin.settings.edit',   'label' => 'Pengaturan Landing', 'match' => 'admin.settings.*'],
                    ['route' => 'admin.pos.index',       'label' => 'POS (Kasir)',   'match' => 'admin.pos.*'],
                ];
                $icons = [
                    'admin.dashboard'       => '<path d="M11.47 3.841a.75.75 0 0 1 1.06 0l8.69 8.69a.75.75 0 1 0 1.06-1.061l-8.689-8.69a2.25 2.25 0 0 0-3.182 0l-8.69 8.69a.75.75 0 1 0 1.061 1.06l8.69-8.689Z"/><path d="m12 5.432 8.159 8.159c.03.03.06.058.091.086v6.198c0 1.035-.84 1.875-1.875 1.875H15a.75.75 0 0 1-.75-.75v-4.5a.75.75 0 0 0-.75-.75h-3a.75.75 0 0 0-.75.75V21a.75.75 0 0 1-.75.75H5.625a1.875 1.875 0 0 1-1.875-1.875v-6.198a2.29 2.29 0 0 0 .091-.086L12 5.432Z"/>',
                    'admin.pos.index'       => '<path fill-rule="evenodd" d="M2.25 2.25a.75.75 0 0 0 0 1.5h1.386c.17 0 .318.114.362.278l2.58 9.58a3 3 0 0 0 2.896 2.192h8.002a3 3 0 0 0 2.896-2.192l2.58-9.58a.5.5 0 0 0-.13-.483c-.044-.164-.192-.278-.362-.278H5.688l-.382-1.425a1.5 1.5 0 0 0-1.448-1.11H2.25ZM6.907 5.25h11.186l-1.616 6H8.522l-1.615-6Zm.593 12a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3Zm10.5 0a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3Z" clip-rule="evenodd"/>',
                    'admin.orders.index'    => '<path fill-rule="evenodd" d="M7.502 6h7.128A3.375 3.375 0 0 1 18 9.375v9.375a3 3 0 0 0 3-3V6.108c0-1.505-1.125-2.811-2.664-2.94a48.972 48.972 0 0 0-.673-.05A3 3 0 0 0 15 1.5h-1.5a3 3 0 0 0-2.663 1.618c-.225.015-.45.032-.673.05C8.662 3.295 7.554 4.542 7.502 6ZM13.5 3A1.5 1.5 0 0 0 12 4.5h4.5A1.5 1.5 0 0 0 15 3h-1.5Z" clip-rule="evenodd"/><path fill-rule="evenodd" d="M3 9.375C3 8.339 3.84 7.5 4.875 7.5h9.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-9.75A1.875 1.875 0 0 1 3 20.625V9.375Zm9.586 4.594a.75.75 0 0 0-1.172-.938l-2.476 3.096-.908-.907a.75.75 0 0 0-1.06 1.06l1.5 1.5a.75.75 0 0 0 1.116-.062l3-3.75Z" clip-rule="evenodd"/>',
                    'admin.categories.index'=> '<path d="M19.5 21a3 3 0 0 0 3-3v-4.5a3 3 0 0 0-3-3h-15a3 3 0 0 0-3 3V18a3 3 0 0 0 3 3h15ZM1.5 10.146V6a3 3 0 0 1 3-3h5.379a2.25 2.25 0 0 1 1.59.659l2.122 2.121c.14.141.331.22.53.22H19.5a3 3 0 0 1 3 3v1.146A4.483 4.483 0 0 0 19.5 9h-15a4.483 4.483 0 0 0-3 1.146Z"/>',
                    'admin.menu-items.index'=> '<path d="M11.25 3v4.046a3 3 0 0 0-4.277 4.204H1.5v-6A2.25 2.25 0 0 1 3.75 3h7.5ZM12.75 3v4.011a3 3 0 0 1 4.239 4.239H22.5v-6A2.25 2.25 0 0 0 20.25 3h-7.5ZM22.5 12.75h-8.983a4.125 4.125 0 0 1-4.5 0H1.5v6A2.25 2.25 0 0 0 3.75 21h16.5a2.25 2.25 0 0 0 2.25-2.25v-6Z"/>',
                    'admin.tables.index'    => '<path d="M11.644 1.59a.75.75 0 0 1 .712 0l9.75 5.25a.75.75 0 0 1 0 1.32l-9.75 5.25a.75.75 0 0 1-.712 0l-9.75-5.25a.75.75 0 0 1 0-1.32l9.75-5.25Zm-5.085 10.56 5.085 2.737 5.085-2.737 1.37.74a.75.75 0 0 1 0 1.32l-9.75 5.25a.75.75 0 0 1-.71 0l-9.75-5.25a.75.75 0 0 1 0-1.32l1.37-.74Z"/>',
                    'admin.reports.index'   => '<path fill-rule="evenodd" d="M2.25 13.5a8.25 8.25 0 0 1 8.25-8.25.75.75 0 0 1 .75.75v6.75H18a.75.75 0 0 1 .75.75 8.25 8.25 0 0 1-16.5 0Z" clip-rule="evenodd"/><path fill-rule="evenodd" d="M12.75 3a.75.75 0 0 1 .75-.75 8.25 8.25 0 0 1 8.25 8.25.75.75 0 0 1-.75.75h-7.5a.75.75 0 0 1-.75-.75V3Z" clip-rule="evenodd"/>',
                    'admin.settings.edit'   => '<path fill-rule="evenodd" d="M11.078 2.25c-.288 0-.513.215-.56.5l-.265 1.59a9.72 9.72 0 0 0-1.745.713l-1.393-.836a.53.53 0 0 0-.686.155L5.13 6.223a.53.53 0 0 0 .13.687l1.248.882a9.71 9.71 0 0 0 0 1.956l-1.248.882a.53.53 0 0 0-.13.687L6.43 13.17a.53.53 0 0 0 .686.155l1.393-.836c.529.3 1.116.541 1.745.713l.265 1.59c.047.285.272.5.56.5h2.844c.288 0 .513-.215.56-.5l.265-1.59c.63-.172 1.216-.413 1.745-.713l1.393.836c.234.14.536.079.686-.155l1.3-2.25a.53.53 0 0 0-.13-.687l-1.248-.882a9.71 9.71 0 0 0 0-1.956l1.248-.882a.53.53 0 0 0 .13-.687l-1.3-2.25a.53.53 0 0 0-.686-.155l-1.393.836a9.72 9.72 0 0 0-1.745-.713l-.265-1.59a.53.53 0 0 0-.56-.5H11.078ZM12 11.25a2.25 2.25 0 1 0 0-4.5 2.25 2.25 0 0 0 0 4.5Z" clip-rule="evenodd"/>',
                ];
            @endphp

            @foreach($nav as $item)
                @php $active = request()->routeIs($item['match']) @endphp
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                          {{ $active ? 'bg-borju-600 text-white' : 'text-borju-200 hover:bg-borju-700 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 24 24">{!! $icons[$item['route']] !!}</svg>
                    {{ $item['label'] }}
                    @if($item['route'] === 'admin.orders.index')
                        @php $pending = \App\Models\Order::where('status','pending')->count() @endphp
                        @if($pending > 0)
                            <span class="ml-auto bg-white/20 text-white text-xs px-2 py-0.5 rounded-full font-bold">{{ $pending }}</span>
                        @endif
                    @endif
                </a>
            @endforeach
        </nav>

        {{-- User footer --}}
        <div class="px-4 py-3 border-t border-borju-700 flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-borju-600 flex items-center justify-center text-white font-bold text-sm shrink-0">
                {{ substr(auth()->user()->name, 0, 1) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-white text-xs font-semibold truncate">{{ auth()->user()->name }}</p>
                <p class="text-borju-300 text-xs truncate capitalize">{{ auth()->user()->role }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-borju-300 hover:text-white transition-colors" title="Logout">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M7.5 3.75A1.5 1.5 0 0 0 6 5.25v13.5a1.5 1.5 0 0 0 1.5 1.5h6a1.5 1.5 0 0 0 1.5-1.5V15a.75.75 0 0 1 1.5 0v3.75a3 3 0 0 1-3 3h-6a3 3 0 0 1-3-3V5.25a3 3 0 0 1 3-3h6a3 3 0 0 1 3 3V9A.75.75 0 0 1 15 9V5.25a1.5 1.5 0 0 0-1.5-1.5h-6Zm10.72 4.72a.75.75 0 0 1 1.06 0l3 3a.75.75 0 0 1 0 1.06l-3 3a.75.75 0 1 1-1.06-1.06l1.72-1.72H9a.75.75 0 0 1 0-1.5h10.94l-1.72-1.72a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/></svg>
                </button>
            </form>
        </div>
    </aside>

    {{-- Main --}}
    <div class="flex flex-col min-h-screen transition-all duration-300"
         :class="sidebarCollapsed ? 'lg:pl-0' : 'lg:pl-64'">
        <header class="sticky top-0 z-30 bg-white border-b border-gray-200 flex items-center gap-4 px-4 lg:px-8 h-16">
            <button @click="sidebarOpen = !sidebarOpen" class="inline-flex items-center justify-center p-2 text-sm text-gray-500 rounded-lg hover:bg-gray-100 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-200 lg:hidden">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
            </button>
            <button @click="sidebarCollapsed = !sidebarCollapsed; localStorage.setItem('sidebarCollapsed', sidebarCollapsed)" class="hidden lg:inline-flex items-center justify-center p-2 text-sm text-gray-500 rounded-lg hover:bg-gray-100 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-200" title="Buka/Tutup Sidebar">
                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                </svg>
            </button>
            <h1 class="text-base font-bold text-gray-900 flex-1">@yield('page-title', 'Dashboard')</h1>
            <div class="flex items-center gap-3">@yield('topbar-actions')</div>
        </header>

        <div id="spa-alert-success">
            @if(session('success'))
                <div role="alert" class="mx-4 lg:mx-8 mt-4 flex items-center gap-3 p-4 text-sm font-medium text-green-800 border border-green-200 rounded-lg bg-green-50"
                     x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" x-transition>
                    <svg class="w-5 h-5 text-green-500 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12Zm13.36-1.814a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd"/></svg>
                    {{ session('success') }}
                </div>
            @endif
        </div>

        <div id="spa-alert-error">
            @if(session('error'))
                <div role="alert" class="mx-4 lg:mx-8 mt-4 flex items-center gap-3 p-4 text-sm font-medium text-red-800 border border-red-200 rounded-lg bg-red-50"
                     x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)" x-transition>
                    <svg class="w-5 h-5 text-red-500 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm-1.72 6.97a.75.75 0 1 0-1.06 1.06L10.94 12l-1.72 1.72a.75.75 0 1 0 1.06 1.06L12 13.06l1.72 1.72a.75.75 0 1 0 1.06-1.06L13.06 12l1.72-1.72a.75.75 0 1 0-1.06-1.06L12 10.94l-1.72-1.72Z" clip-rule="evenodd"/></svg>
                    {{ session('error') }}
                </div>
            @endif
        </div>

        <div id="spa-alert-validation">
            @if($errors->any())
                <div role="alert" class="mx-4 lg:mx-8 mt-4 p-4 text-sm text-red-800 border border-red-200 rounded-lg bg-red-50">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif
        </div>

        <main class="flex-1 p-4 lg:p-8" id="admin-main">
            @yield('content')
        </main>
    </div>

    @stack('scripts')

    <script id="spa-layout-script">
    (function () {
        const ADMIN_PREFIX = '/admin';

        // SPA Resource Registries & Cleanup
        window.spaIntervals = window.spaIntervals || [];
        window.spaEventListeners = window.spaEventListeners || [];

        window.spaCleanup = window.spaCleanup || function () {
            // 1. Clear registered intervals
            if (window.spaIntervals.length > 0) {
                window.spaIntervals.forEach(id => {
                    try { clearInterval(id); } catch (e) {}
                });
                window.spaIntervals = [];
            }

            // 2. Remove registered event listeners
            if (window.spaEventListeners.length > 0) {
                window.spaEventListeners.forEach(({ target, type, listener, options }) => {
                    try { target.removeEventListener(type, listener, options); } catch (e) {}
                });
                window.spaEventListeners = [];
            }

            // 3. Leave Laravel Echo channels
            if (window.Echo) {
                try {
                    if (window.Echo.connector && window.Echo.connector.channels) {
                        Object.keys(window.Echo.connector.channels).forEach(channel => {
                            window.Echo.leave(channel);
                        });
                    }
                } catch (e) {}
            }
        };

        function isInternalAdminLink(href) {
            if (!href) return false;
            try {
                const url = new URL(href, window.location.origin);
                return url.origin === window.location.origin &&
                       url.pathname.startsWith(ADMIN_PREFIX) &&
                       !href.startsWith('#') &&
                       !href.includes('logout');
            } catch { return false; }
        }

        async function navigateTo(url) {
            try {
                if (typeof window.spaCleanup === 'function') {
                    window.spaCleanup();
                }
                const res = await fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'text/html',
                    }
                });
                if (!res.ok) { window.location.href = url; return; }

                const html = await res.text();
                const parser = new DOMParser();
                const newDoc = parser.parseFromString(html, 'text/html');

                // Swap <title>
                document.title = newDoc.title;

                // Swap page-title in header h1
                const newH1 = newDoc.querySelector('header h1');
                const curH1 = document.querySelector('header h1');
                if (newH1 && curH1) curH1.innerHTML = newH1.innerHTML;

                // Swap topbar actions
                const newActions = newDoc.querySelector('header .flex.items-center.gap-3');
                const curActions = document.querySelector('header .flex.items-center.gap-3');
                if (newActions && curActions) curActions.innerHTML = newActions.innerHTML;

                // Swap main content
                const newMain = newDoc.getElementById('admin-main');
                const curMain = document.getElementById('admin-main');
                if (newMain && curMain) curMain.innerHTML = newMain.innerHTML;

                // Swap alerts
                ['spa-alert-success', 'spa-alert-error', 'spa-alert-validation'].forEach(id => {
                    const newAlert = newDoc.getElementById(id);
                    const curAlert = document.getElementById(id);
                    if (newAlert && curAlert) {
                        curAlert.innerHTML = newAlert.innerHTML;
                    }
                });

                // Update active nav link
                document.querySelectorAll('aside nav a').forEach(a => {
                    const isActive = a.href === url || a.href === window.location.origin + new URL(url, window.location.origin).pathname;
                    a.className = a.className
                        .replace(/bg-borju-600 text-white|text-borju-200 hover:bg-borju-700 hover:text-white/g, '')
                        .trim();
                    a.classList.add(isActive ? 'bg-borju-600' : 'text-borju-200', isActive ? 'text-white' : 'hover:bg-borju-700', ...(isActive ? [] : ['hover:text-white']));
                });

                // Update URL
                window.history.pushState({ url }, '', url);

                // Re-run any inline @push('scripts') from the new page
                newDoc.querySelectorAll('script').forEach(s => {
                    if (s.src || s.id === 'spa-layout-script') return; // skip external and layout scripts
                    try { window.eval(s.textContent); } catch (e) { /* ignore */ }
                });

                // Clean up inline script tags inside swapped content to keep DOM clean in DevTools
                curMain.querySelectorAll('script').forEach(s => s.remove());

                // Re-init Alpine components inside swapped content
                if (window.Alpine) {
                    curMain.querySelectorAll('[x-data]').forEach(el => {
                        if (!el._x_dataStack) Alpine.initTree(el);
                    });
                }

            } catch (err) {
                console.error('SPA nav error:', err);
                window.location.href = url;
            }
        }

        window.spaNavigate = navigateTo;

        // Intercept clicks
        document.addEventListener('click', function (e) {
            const a = e.target.closest('a');
            if (!a) return;
            const href = a.getAttribute('href');
            if (!isInternalAdminLink(href)) return;
            // Allow new tab / ctrl+click
            if (e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
            if (a.target === '_blank') return;
            e.preventDefault();
            const fullUrl = new URL(href, window.location.origin).href;
            navigateTo(fullUrl);
        });

        // Intercept form submissions
        document.addEventListener('submit', async function (e) {
            const form = e.target.closest('form');
            if (!form || form.hasAttribute('data-spa-ignore')) return;
            const action = form.getAttribute('action') || window.location.href;
            if (!isInternalAdminLink(action)) return;

            // Skip logout
            if (action.includes('logout')) return;

            e.preventDefault();

            try {
                const formData = new FormData(form);
                const method = form.getAttribute('method') || 'POST';
                const methodOverride = form.querySelector('input[name="_method"]')?.value;
                const fetchMethod = methodOverride || method;

                const res = await fetch(action, {
                    method: fetchMethod === 'GET' ? 'GET' : 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'text/html',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    },
                    body: fetchMethod === 'GET' ? null : formData
                });

                if (!res.ok) {
                    form.submit();
                    return;
                }

                const html = await res.text();
                const finalUrl = res.url || action;

                // Call parser to update layout content
                const parser = new DOMParser();
                const newDoc = parser.parseFromString(html, 'text/html');

                document.title = newDoc.title;
                const newH1 = newDoc.querySelector('header h1');
                const curH1 = document.querySelector('header h1');
                if (newH1 && curH1) curH1.innerHTML = newH1.innerHTML;

                const newActions = newDoc.querySelector('header .flex.items-center.gap-3');
                const curActions = document.querySelector('header .flex.items-center.gap-3');
                if (newActions && curActions) curActions.innerHTML = newActions.innerHTML;

                if (typeof window.spaCleanup === 'function') {
                    window.spaCleanup();
                }
                const newMain = newDoc.getElementById('admin-main');
                const curMain = document.getElementById('admin-main');
                if (newMain && curMain) curMain.innerHTML = newMain.innerHTML;

                // Swap alerts
                ['spa-alert-success', 'spa-alert-error', 'spa-alert-validation'].forEach(id => {
                    const newAlert = newDoc.getElementById(id);
                    const curAlert = document.getElementById(id);
                    if (newAlert && curAlert) {
                        curAlert.innerHTML = newAlert.innerHTML;
                    }
                });

                // Update active nav link
                document.querySelectorAll('aside nav a').forEach(a => {
                    const isActive = a.href === finalUrl || a.href === window.location.origin + new URL(finalUrl, window.location.origin).pathname;
                    a.className = a.className
                        .replace(/bg-borju-600 text-white|text-borju-200 hover:bg-borju-700 hover:text-white/g, '')
                        .trim();
                    a.classList.add(isActive ? 'bg-borju-600' : 'text-borju-200', isActive ? 'text-white' : 'hover:bg-borju-700', ...(isActive ? [] : ['hover:text-white']));
                });

                // Update URL
                window.history.pushState({ url: finalUrl }, '', finalUrl);

                // Re-run any inline scripts from the new page
                newDoc.querySelectorAll('script').forEach(s => {
                    if (s.src || s.id === 'spa-layout-script') return;
                    try { window.eval(s.textContent); } catch (err) { /* ignore */ }
                });

                // Clean up inline script tags inside swapped content to keep DOM clean in DevTools
                curMain.querySelectorAll('script').forEach(s => s.remove());

                // Re-init Alpine components inside swapped content
                if (window.Alpine) {
                    curMain.querySelectorAll('[x-data]').forEach(el => {
                        if (!el._x_dataStack) Alpine.initTree(el);
                    });
                }
            } catch (err) {
                console.error('SPA form submit error:', err);
                form.submit();
            }
        });

        // Handle browser back/forward
        window.addEventListener('popstate', function (e) {
            if (e.state && e.state.url) navigateTo(e.state.url);
            else navigateTo(window.location.href);
        });

        // Seed initial state
        window.history.replaceState({ url: window.location.href }, '', window.location.href);

        // Clean up initial script tags from DOM
        document.querySelectorAll('#admin-main script').forEach(s => s.remove());

        // Clean up this SPA layout script itself to keep DOM clean
        document.getElementById('spa-layout-script')?.remove();
    })();
    </script>
</body>
</html>
