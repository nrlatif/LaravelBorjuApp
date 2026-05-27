<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Kedai Sambel Borju - Sajian sambel otentik dengan cita rasa pedas yang menggugah selera. Nikmati pengalaman kuliner yang tak terlupakan.">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://kedaisambelborju.my.id/">
    <meta property="og:title" content="Kedai Sambel Borju - Pedas yang Menggugah Selera">
    <meta property="og:description"
        content="Sajian sambel otentik dengan cita rasa pedas yang menggugah selera. Nikmati pengalaman kuliner Nusantara tak terlupakan di Kedai Sambel Borju.">
    <meta property="og:image" content="{{ asset('images/logo-b.png') }}">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Kedai Sambel Borju - Pedas yang Menggugah Selera">
    <meta name="twitter:description" content="Sajian sambel otentik dengan cita rasa pedas yang menggugah selera. Nikmati pengalaman kuliner Nusantara tak terlupakan di Kedai Sambel Borju.">
    <meta name="twitter:image" content="{{ asset('images/logo-b.png') }}">

    <!-- Favicon / Page Tab Icon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo-b.png') }}?v=2">

    <!-- Schema Markup JSON-LD untuk Restoran -->
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "Restaurant",
      "name": "Kedai Sambel Borju",
      "image": "{{ asset('images/logo-b.png') }}",
      "@@id": "https://kedaisambelborju.my.id",
      "url": "https://kedaisambelborju.my.id",
      "telephone": "+6281234567890",
      "priceRange": "$$",
      "address": {
        "@@type": "PostalAddress",
        "streetAddress": "Jl. Sambel No. 88",
        "addressLocality": "Kota Anda",
        "addressRegion": "Indonesia",
        "postalCode": "12345",
        "addressCountry": "ID"
      },
      "openingHoursSpecification": [
        {
          "@@type": "OpeningHoursSpecification",
          "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday"],
          "opens": "11:00",
          "closes": "22:00"
        },
        {
          "@@type": "OpeningHoursSpecification",
          "dayOfWeek": ["Friday", "Saturday", "Sunday"],
          "opens": "11:00",
          "closes": "23:00"
        }
      ]
    }
    </script>

    <title>Kedai Sambel Borju - Pedas yang Menggugah Selera</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Montserrat:wght@600;700;800;900&family=Playfair+Display:ital,wght@0,700;1,700&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white text-gray-900 font-sans antialiased" x-data="landingApp()">

    {{-- Navbar --}}
    <nav class="fixed top-0 inset-x-0 z-50 transition-all duration-300 border-b border-transparent"
        :class="scrolled ? 'bg-borju-800/95 shadow-md border-borju-700/50' : 'bg-transparent border-transparent'"
        @scroll.window="scrolled = (window.scrollY > 60)">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 lg:h-20">
                <a href="#" class="flex items-center gap-3 group">
                    <div
                        class="w-10 h-10 rounded-xl bg-borju-600 text-white flex items-center justify-center font-black text-lg shadow-md shadow-borju-500/20">
                        B
                    </div>
                    <span class="font-extrabold text-xl tracking-tight text-white font-display">
                        Kedai Sambel <span class="text-borju-300">Borju</span>
                    </span>
                </a>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center gap-8 text-white/90">
                    <a href="#cerita"
                        class="text-sm font-semibold transition-colors duration-300 hover:text-borju-300">Cerita
                        Kami</a>
                    <a href="#menu"
                        class="text-sm font-semibold transition-colors duration-300 hover:text-borju-300">Menu</a>
                    <a href="#lokasi"
                        class="text-sm font-semibold transition-colors duration-300 hover:text-borju-300">Lokasi</a>
                    <a href="{{ route('login') }}"
                        class="bg-borju-600 hover:bg-borju-700 text-white font-bold text-sm px-5 py-2.5 rounded-xl transition-all duration-300 hover:shadow-lg hover:shadow-borju-500/30">
                        Login</a>
                </div>

                <!-- Mobile Toggle button using Flowbite properties -->
                <button data-collapse-toggle="navbar-menu" type="button"
                    class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm rounded-lg md:hidden text-white hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-borju-300"
                    aria-controls="navbar-menu" aria-expanded="false">
                    <span class="sr-only">Open main menu</span>
                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 17 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M1 1h15M1 7h15M1 13h15" />
                    </svg>
                </button>
            </div>

            <!-- Mobile Menu (using Flowbite Collapse) -->
            <div class="hidden w-full md:hidden transition-all duration-300 pb-4" id="navbar-menu">
                <ul
                    class="flex flex-col gap-2 mt-4 font-medium rounded-xl p-4 bg-borju-800/95 border border-borju-700 shadow-xl text-borju-100">
                    <li>
                        <a href="#cerita"
                            class="block py-2 px-3 hover:bg-borju-700 rounded-lg hover:text-white transition-colors">Cerita
                            Kami</a>
                    </li>
                    <li>
                        <a href="#menu"
                            class="block py-2 px-3 hover:bg-borju-700 rounded-lg hover:text-white transition-colors">Menu</a>
                    </li>
                    <li>
                        <a href="#lokasi"
                            class="block py-2 px-3 hover:bg-borju-700 rounded-lg hover:text-white transition-colors">Lokasi</a>
                    </li>
                    <li class="pt-2 border-t border-borju-700">
                        <a href="{{ route('login') }}"
                            class="block py-2 px-3 text-center font-bold text-white bg-borju-600 hover:bg-borju-700 rounded-lg transition-colors">Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- Hero Jumbotron --}}
    <section class="relative bg-center bg-no-repeat bg-cover bg-blend-multiply bg-borju-900"
        style="background-image: url('{{ $settings['hero_image'] }}')">
        <!-- Dark and Brand Red Overlay -->
        <div class="absolute inset-0 bg-gradient-to-b from-black/75 via-borju-900/60 to-white"></div>

        <!-- Jumbotron Content -->
        <div class="relative z-10 px-4 mx-auto max-w-screen-xl text-center py-32 sm:py-40 lg:py-48">
            <h1
                class="mb-6 font-display text-4xl sm:text-5xl lg:text-6xl font-black text-white leading-tight tracking-tight">
                {{ $settings['hero_title'] }}
            </h1>
            <p
                class="mb-10 text-base sm:text-lg lg:text-xl font-normal text-gray-200 lg:px-48 leading-relaxed max-w-3xl mx-auto">
                {{ $settings['hero_description'] }}
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="#menu"
                    class="inline-flex justify-center items-center gap-2 bg-borju-600 hover:bg-borju-700 text-white font-bold text-sm px-6 py-3.5 rounded-xl transition-all duration-300 hover:shadow-lg hover:shadow-borju-500/35 hover:-translate-y-0.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                    </svg>
                    Lihat Menu Pilihan
                </a>
                <a href="#cerita"
                    class="inline-flex justify-center items-center gap-2 bg-white/10 hover:bg-white/20 backdrop-blur text-white font-semibold text-sm px-6 py-3.5 rounded-xl border border-white/20 transition-all duration-300 hover:-translate-y-0.5">
                    Cerita Kami
                </a>
            </div>
        </div>
    </section>

    {{-- Story Section --}}
    <section id="cerita" class="py-24 lg:py-32 bg-gradient-to-b from-white to-borju-50/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24 items-center">
                <div class="space-y-6">
                    <h2 class="font-display text-4xl sm:text-5xl font-black text-gray-900 leading-tight">
                        {{ $settings['story_title'] }}
                    </h2>
                    <div class="w-20 h-1.5 bg-borju-600 rounded-full"></div>
                    <p class="text-gray-600 leading-relaxed text-base sm:text-lg">
                        {{ $settings['story_description_1'] }}
                    </p>
                    <p class="text-gray-600 leading-relaxed">
                        {{ $settings['story_description_2'] }}
                    </p>
                </div>
                <div class="relative lg:pl-10">
                    <div class="relative">
                        <!-- Decorative patterns behind image -->
                        <div
                            class="absolute -top-4 -left-4 w-72 h-72 bg-borju-200 rounded-3xl mix-blend-multiply filter blur-xl opacity-70 animate-blob">
                        </div>
                        <div
                            class="absolute -bottom-10 -right-4 w-72 h-72 bg-borju-300 rounded-3xl mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-2000">
                        </div>

                        <img src="{{ $settings['story_image'] }}" alt="Chef memasak sambel"
                            class="relative w-full h-[400px] lg:h-[520px] object-cover rounded-3xl shadow-2xl border-4 border-white/50">

                        <!-- Floating Stats Card -->
                        <div
                            class="absolute -bottom-6 -left-6 bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 p-6 rounded-2xl shadow-xl flex items-center gap-4 hover:shadow-2xl transition-all duration-300">
                            <div
                                class="w-12 h-12 rounded-xl bg-borju-100 dark:bg-borju-900/50 flex items-center justify-center text-borju-600 dark:text-borju-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M11.48 3.499c.172-.39.743-.39.915 0l2.547 5.753 6.13.587c.428.041.599.567.283.868l-4.57 4.354 1.34 6.07c.094.426-.37.763-.739.53L12 18.354 6.55 21.32c-.368.232-.833-.104-.739-.53l1.34-6.07-4.57-4.354c-.316-.301-.145-.827.283-.868l6.13-.587 2.547-5.753Z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-3xl font-black text-gray-900 dark:text-white">10+</p>
                                <p
                                    class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Tahun Melayani</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Featured Menu --}}
    <section id="menu" class="py-24 lg:py-32 bg-gradient-to-b from-borju-50/20 via-gray-50 to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 space-y-4">
                <h2 class="font-display text-3xl sm:text-4xl lg:text-5xl font-black text-gray-900">Sajian Unggulan</h2>
                <p class="text-gray-500 max-w-xl mx-auto text-base sm:text-lg">
                    Harmoni sempurna antara resep tradisional Nusantara dan kualitas bahan segar pilihan dalam setiap
                    hidangan.
                </p>
                <div class="w-24 h-1.5 bg-borju-600 rounded-full mx-auto"></div>
            </div>

            <div x-data="menuScroll()" @touchstart="pauseAutoplay()" @wheel="pauseAutoplay()"
                class="relative group/menu max-w-7xl mx-auto">
                <!-- Navigation Buttons (Desktop/Tablet) -->
                <button @click="prev(); pauseAutoplay()"
                    class="absolute -left-4 lg:-left-6 top-1/2 -translate-y-1/2 z-10 bg-white/95 text-borju-700 hover:bg-borju-600 hover:text-white w-12 h-12 rounded-full shadow-lg border border-gray-100 transition-all duration-300 opacity-0 group-hover/menu:opacity-100 hidden md:flex items-center justify-center focus:outline-none focus:ring-2 focus:ring-borju-400 cursor-pointer"
                    aria-label="Menu Sebelumnya">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                    </svg>
                </button>

                <!-- Cards Container -->
                <div x-ref="container"
                    class="flex overflow-x-auto gap-6 -mx-4 px-4 md:mx-0 md:px-0 -mt-4 pt-4 pb-8 snap-x snap-mandatory no-scrollbar scroll-smooth">
                    @foreach($featuredItems as $item)
                        <!-- Premium Flowbite Card -->
                        <div
                            class="group/card bg-white border border-gray-100 rounded-3xl overflow-hidden shadow-sm hover:shadow-2xl hover:border-borju-300 transition-all duration-300 hover:-translate-y-1 shrink-0 w-[290px] sm:w-[calc((100%-1.5rem)/2)] lg:w-[calc((100%-3rem)/3)] snap-start">
                            <div class="relative h-64 overflow-hidden">
                                <img src="{{ $item->image_url }}" alt="{{ $item->name }}"
                                    class="w-full h-full object-cover group-hover/card:scale-105 transition-transform duration-500"
                                    loading="lazy">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-0 group-hover/card:opacity-100 transition-opacity duration-300">
                                </div>

                                <!-- Category Badge -->
                                <div class="absolute top-4 left-4">
                                    <span
                                        class="bg-borju-100 text-borju-800 text-xs font-extrabold px-3 py-1.5 rounded-full shadow-sm uppercase tracking-wider">
                                        {{ $item->category->name ?? 'Menu' }}
                                    </span>
                                </div>

                                <!-- Hot / Specialty Badge -->
                                @if(isset($item->category))
                                    @if(str_contains(strtolower($item->category->name), 'minuman'))
                                        <div class="absolute bottom-4 right-4">
                                            <span
                                                class="bg-blue-600/90 backdrop-blur-sm text-white text-[10px] font-bold px-3 py-1 rounded-lg uppercase tracking-wider">
                                                Segar Pilihan
                                            </span>
                                        </div>
                                    @elseif(str_contains(strtolower($item->category->name), 'cemilan') || str_contains(strtolower($item->category->name), 'snack') || str_contains(strtolower($item->category->name), 'makanan ringan'))
                                        <div class="absolute bottom-4 right-4">
                                            <span
                                                class="bg-amber-600/90 backdrop-blur-sm text-white text-[10px] font-bold px-3 py-1 rounded-lg uppercase tracking-wider">
                                                Gurih Pilihan
                                            </span>
                                        </div>
                                    @else
                                        <div class="absolute bottom-4 right-4">
                                            <span
                                                class="bg-borju-600/90 backdrop-blur-sm text-white text-[10px] font-bold px-3 py-1 rounded-lg uppercase tracking-wider">
                                                Pedas Pilihan
                                            </span>
                                        </div>
                                    @endif
                                @endif
                            </div>
                            <div class="p-6 space-y-4">
                                <h3
                                    class="font-display font-bold text-gray-900 text-xl group-hover/card:text-borju-700 transition-colors duration-200">
                                    {{ $item->name }}
                                </h3>
                                @if($item->description)
                                    <p class="text-gray-500 text-sm leading-relaxed line-clamp-2 h-10">
                                        {{ $item->description }}
                                    </p>
                                @else
                                    <p class="text-gray-400 text-sm italic leading-relaxed line-clamp-2 h-10">
                                        Sajian istimewa dari Kedai Sambel Borju. Rasa mantap, lezat, dan pedas menggigit.
                                    </p>
                                @endif

                                <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                                    <span class="text-borju-700 font-extrabold text-2xl tracking-tight">
                                        {{ $item->formatted_price }}
                                    </span>
                                    <!-- Order Link -->
                                    <a href="#lokasi"
                                        class="text-white bg-borju-600 hover:bg-borju-700 focus:ring-4 focus:outline-none focus:ring-borju-200 font-bold rounded-xl text-xs px-4 py-2.5 text-center transition-all duration-200 flex items-center gap-1.5 shadow-md shadow-borju-500/10">
                                        Pesan Sekarang
                                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                            fill="none" viewBox="0 0 14 10">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2.5" d="M1 5h12m0 0L9 1m4 4L9 9" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Navigation Buttons (Desktop/Tablet) -->
                <button @click="next(); pauseAutoplay()"
                    class="absolute -right-4 lg:-right-6 top-1/2 -translate-y-1/2 z-10 bg-white/95 text-borju-700 hover:bg-borju-600 hover:text-white w-12 h-12 rounded-full shadow-lg border border-gray-100 transition-all duration-300 opacity-0 group-hover/menu:opacity-100 hidden md:flex items-center justify-center focus:outline-none focus:ring-2 focus:ring-borju-400 cursor-pointer"
                    aria-label="Menu Selanjutnya">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                    </svg>
                </button>
            </div>
        </div>
    </section>

    {{-- Ambience / Interior --}}
    <section class="relative py-20 lg:py-28 overflow-hidden bg-borju-950">

        <div class="absolute inset-0">
            <img src="{{ $settings['ambience_image'] }}" alt="Interior Kedai Sambel Borju"
                class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-borju-950/95 via-borju-900/90 to-black/80"></div>
        </div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center space-y-4 mb-16">
                <h2 class="font-display text-4xl sm:text-5xl font-black text-white leading-tight">
                    {{ $settings['ambience_title'] }}
                </h2>
                <p class="text-white/70 max-w-2xl mx-auto text-base sm:text-lg leading-relaxed">
                    {{ $settings['ambience_description'] }}
                </p>
                <div class="w-24 h-1 bg-borju-500 rounded-full mx-auto"></div>
            </div>

            <!-- Statistics Grid -->
            <div class="grid grid-cols-3 md:grid-cols-3 gap-6 max-w-4xl mx-auto">
                <div
                    class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-6 text-center hover:bg-white/10 transition-colors duration-300">
                    <p class="text-4xl lg:text-5xl font-black text-white">10+</p>
                    <p class="text-xs font-bold text-borju-300 uppercase tracking-widest mt-2">Menu Pilihan</p>
                </div>
                <div
                    class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-6 text-center hover:bg-white/10 transition-colors duration-300">
                    <p class="text-4xl lg:text-5xl font-black text-white">100%</p>
                    <p class="text-xs font-bold text-borju-300 uppercase tracking-widest mt-2">Bahan Segar</p>
                </div>
                <div
                    class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-6 text-center hover:bg-white/10 transition-colors duration-300">
                    <p class="text-4xl lg:text-5xl font-black text-white">4.8</p>
                    <p class="text-xs font-bold text-borju-300 uppercase tracking-widest mt-2">Rating Ulasan</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Location / Contact --}}
    <section id="lokasi" class="py-24 lg:py-32 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 space-y-4">
                <h2 class="font-display text-3xl sm:text-4xl lg:text-5xl font-black text-gray-900 font-sans">Lokasi &
                    Jam Operasional</h2>
                <div class="w-24 h-1.5 bg-borju-600 rounded-full mx-auto"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
                <!-- Location Card -->
                <a href="https://www.google.com/maps/search/?api=1&query=Jl.+Raya+Cigugur+No.30B%2C+Kuningan%2C+Kec.+Kuningan%2C+Kabupaten+Kuningan%2C+Jawa+Barat+45511"
                    target="_blank" rel="noopener noreferrer"
                    class="group bg-gray-50 border border-gray-100 rounded-3xl p-8 text-center hover:bg-white hover:shadow-xl hover:border-borju-200/50 transition-all duration-300 block">
                    <div
                        class="w-16 h-16 bg-borju-100 text-borju-700 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                    </div>
                    <h3 class="font-display font-bold text-gray-900 text-lg mb-3">Alamat</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">
                        Jl. Raya Cigugur No.30B, Kuningan<br>
                        Kec. Kuningan, Kabupaten Kuningan<br>
                        Jawa Barat 45511
                    </p>
                    <span
                        class="inline-flex items-center text-xs font-semibold text-borju-600 mt-4 group-hover:underline">
                        Buka di Google Maps
                        <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                        </svg>
                    </span>
                </a>

                <!-- Hours Card -->
                <div
                    class="group bg-gray-50 border border-gray-100 rounded-3xl p-8 text-center hover:bg-white hover:shadow-xl hover:border-borju-200/50 transition-all duration-300">
                    <div
                        class="w-16 h-16 bg-borju-100 text-borju-700 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                    <h3 class="font-display font-bold text-gray-900 text-lg mb-3">Jam Buka</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">
                        <span class="font-semibold text-gray-800">Setiap Hari:</span><br>
                        09.00 - 21.00 WIB
                    </p>
                </div>

                <!-- Contact Card -->
                <div
                    class="group bg-gray-50 border border-gray-100 rounded-3xl p-8 text-center hover:bg-white hover:shadow-xl hover:border-borju-200/50 transition-all duration-300">
                    <div
                        class="w-16 h-16 bg-borju-100 text-borju-700 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                        </svg>
                    </div>
                    <h3 class="font-display font-bold text-gray-900 text-lg mb-3">Kontak</h3>
                    <div class="space-y-3 flex flex-col items-start w-fit mx-auto mb-6">
                        <a href="https://wa.me/6283183659321" target="_blank" rel="noopener noreferrer"
                            class="flex items-center gap-3 text-gray-500 hover:text-borju-600 text-sm font-semibold transition-colors duration-200"
                            title="Hubungi WhatsApp">
                            <svg class="w-4 h-4 text-green-500 fill-current shrink-0" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.5-5.729-1.45L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.86-4.413 9.863-9.845.002-2.63-1.023-5.101-2.887-6.967C16.58 1.94 14.105.917 11.48.915c-5.438 0-9.863 4.414-9.865 9.848 0 1.66.442 3.284 1.285 4.725L1.874 20.15l4.773-1.255c.001 0-.001 0 0 0zm11.332-6.52c-.3-.15-1.771-.875-2.046-.975-.276-.1-.476-.15-.676.15-.2.3-.775.975-.95 1.175-.175.2-.35.225-.65.075-.3-.15-1.265-.467-2.41-1.485-.89-.794-1.49-1.775-1.665-2.075-.175-.3-.019-.463.13-.612.135-.135.3-.35.45-.525.15-.175.2-.3.3-.5.1-.2.05-.375-.025-.525-.075-.15-.676-1.625-.926-2.225-.244-.589-.493-.51-.676-.519-.174-.009-.374-.01-.574-.01-.2 0-.525.075-.8 1.075-.275 1-.95 2.1-1.075 2.3-.125.2-.025 4.3 2.775 6.7 1.8 1.54 3.23 2.03 4.3 2.19.98.15 1.87.1 2.58.01.78-.1 2.385-.975 2.724-1.925.34-.95.34-1.775.24-1.925-.1-.15-.3-.25-.6-.4z" />
                            </svg>
                            +62 831-8365-9321
                        </a>
                        <a href="https://www.instagram.com/kedaisambel.borju" target="_blank" rel="noopener noreferrer"
                            class="flex items-center gap-3 text-gray-500 hover:text-borju-600 text-sm font-semibold transition-colors duration-200"
                            title="Hubungi Instagram">
                            <svg class="w-4 h-4 text-pink-600 fill-current shrink-0" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.051.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z" />
                            </svg>
                            @kedaisambel.borju
                        </a>
                        <a href="mailto:kedaisambelborju57@gmail.com"
                            class="flex items-center gap-3 text-gray-500 hover:text-borju-600 text-sm font-semibold transition-colors duration-200 max-w-full truncate"
                            title="Kirim Email">
                            <svg class="w-4 h-4 text-borju-600 shrink-0" fill="none" stroke="currentColor"
                                stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                            </svg>
                            kedaisambelborju57@gmail.com
                        </a>
                    </div>
                    <div class="flex flex-wrap gap-2 justify-center">
                        <a href="https://wa.me/6283183659321" target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 px-4 py-2 bg-green-500 hover:bg-green-600 text-white text-xs font-bold rounded-full transition-colors shadow-sm">
                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.5-5.729-1.45L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.86-4.413 9.863-9.845.002-2.63-1.023-5.101-2.887-6.967C16.58 1.94 14.105.917 11.48.915c-5.438 0-9.863 4.414-9.865 9.848 0 1.66.442 3.284 1.285 4.725L1.874 20.15l4.773-1.255c.001 0-.001 0 0 0zm11.332-6.52c-.3-.15-1.771-.875-2.046-.975-.276-.1-.476-.15-.676.15-.2.3-.775.975-.95 1.175-.175.2-.35.225-.65.075-.3-.15-1.265-.467-2.41-1.485-.89-.794-1.49-1.775-1.665-2.075-.175-.3-.019-.463.13-.612.135-.135.3-.35.45-.525.15-.175.2-.3.3-.5.1-.2.05-.375-.025-.525-.075-.15-.676-1.625-.926-2.225-.244-.589-.493-.51-.676-.519-.174-.009-.374-.01-.574-.01-.2 0-.525.075-.8 1.075-.275 1-.95 2.1-1.075 2.3-.125.2-.025 4.3 2.775 6.7 1.8 1.54 3.23 2.03 4.3 2.19.98.15 1.87.1 2.58.01.78-.1 2.385-.975 2.724-1.925.34-.95.34-1.775.24-1.925-.1-.15-.3-.25-.6-.4z" />
                            </svg>
                            Hubungi WhatsApp
                        </a>
                        <a href="https://www.instagram.com/kedaisambel.borju" target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 px-4 py-2 bg-gradient-to-tr from-yellow-500 via-red-500 to-purple-600 hover:opacity-90 text-white text-xs font-bold rounded-full transition-all shadow-sm">
                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.051.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z" />
                            </svg>
                            Instagram
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="relative bg-borju-900 text-borju-100 pt-20 pb-16">
        <!-- SVG Curve Divider Top -->
        <div class="absolute top-0 inset-x-0 -mt-12 h-12 text-white fill-current z-10">
            <svg viewBox="0 0 1200 120" preserveAspectRatio="none" class="w-full h-full text-white fill-current">
                <path d="M0,120 C300,30 900,90 1200,120 L1200,0 L0,0 Z"></path>
            </svg>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-10 h-10 rounded-xl bg-borju-600 flex items-center justify-center font-black text-lg text-white shadow-md shadow-borju-500/25">
                            B</div>
                        <span class="font-display font-extrabold text-xl text-white">Kedai Sambel <span
                                class="text-borju-400">Borju</span></span>
                    </div>
                    <p class="text-borju-200 text-sm leading-relaxed">
                        Menyajikan kehangatan dan rasa pedas Nusantara dalam balutan modern yang menggugah selera Anda.
                    </p>
                </div>

                <div class="space-y-4">
                    <h4 class="font-display font-bold text-sm uppercase tracking-wider text-white">Navigasi</h4>
                    <ul class="space-y-2 text-sm text-borju-200">
                        <li><a href="#cerita"
                                class="hover:text-white hover:underline transition-colors duration-200">Cerita Kami</a>
                        </li>
                        <li><a href="#menu" class="hover:text-white hover:underline transition-colors duration-200">Menu
                                Pilihan</a></li>
                        <li><a href="#lokasi"
                                class="hover:text-white hover:underline transition-colors duration-200">Lokasi &
                                Kontak</a></li>
                    </ul>
                </div>

                <div class="space-y-4">
                    <h4 class="font-display font-bold text-sm uppercase tracking-wider text-white">Hubungi Kami</h4>
                    <ul class="space-y-3 text-sm text-borju-200">
                        <li class="flex items-start gap-3">
                            <!-- Map Pin Icon -->
                            <svg class="w-5 h-5 text-borju-400 mt-0.5 shrink-0" fill="none" stroke="currentColor"
                                stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                            </svg>
                            <a href="https://www.google.com/maps/search/?api=1&query=Jl.+Raya+Cigugur+No.30B%2C+Kuningan%2C+Kec.+Kuningan%2C+Kabupaten+Kuningan%2C+Jawa+Barat+45511"
                                target="_blank" rel="noopener noreferrer"
                                class="hover:text-white transition-colors duration-200">
                                Jl. Raya Cigugur No.30B, Kuningan, Kec. Kuningan, Kabupaten Kuningan, Jawa Barat 45511
                            </a>
                        </li>
                        <li class="flex items-center gap-3">
                            <!-- Envelope Icon -->
                            <svg class="w-5 h-5 text-borju-400 shrink-0" fill="none" stroke="currentColor"
                                stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                            </svg>
                            <a href="mailto:kedaisambelborju57@gmail.com"
                                class="hover:text-white transition-colors duration-200">
                                kedaisambelborju57@gmail.com
                            </a>
                        </li>
                        <li class="flex items-center gap-3">
                            <!-- Phone Icon -->
                            <svg class="w-5 h-5 text-borju-400 shrink-0" fill="none" stroke="currentColor"
                                stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                            </svg>
                            <a href="https://wa.me/6283183659321" target="_blank" rel="noopener noreferrer"
                                class="hover:text-white transition-colors duration-200">
                                +62 831-8365-9321
                            </a>
                        </li>
                        <li class="flex items-center gap-3">
                            <!-- Instagram Icon -->
                            <svg class="w-5 h-5 text-borju-400 shrink-0 fill-current" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.051.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z" />
                            </svg>
                            <a href="https://www.instagram.com/kedaisambel.borju" target="_blank"
                                rel="noopener noreferrer" class="hover:text-white transition-colors duration-200">
                                @kedaisambel.borju
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="space-y-4">
                    <h4 class="font-display font-bold text-sm uppercase tracking-wider text-white">Jam Buka</h4>
                    <ul class="space-y-2 text-sm text-borju-200">
                        <li><span class="font-medium text-white">Setiap Hari:</span></li>
                        <li>09.00 - 21.00 WIB</li>
                    </ul>
                </div>
            </div>

            <div
                class="mt-16 pt-8 border-t border-borju-800/60 flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-left">
                <p class="text-borju-300/60 text-xs">&copy; {{ date('Y') }} Kedai Sambel Borju. Hak Cipta Dilindungi.
                </p>
                <div class="flex gap-4 text-borju-300/60 text-xs">
                    <a href="#" class="hover:text-white transition-colors">Syarat & Ketentuan</a>
                    <span>&bull;</span>
                    <a href="#" class="hover:text-white transition-colors">Kebijakan Privasi</a>
                </div>
            </div>
        </div>
    </footer>

    <style>
        .font-serif {
            font-family: 'Playfair Display', serif;
        }

        .font-display {
            font-family: 'Montserrat', sans-serif;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Hide scrollbar for Chrome, Safari and Opera */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        /* Hide scrollbar for IE, Edge and Firefox */
        .no-scrollbar {
            -ms-overflow-style: none;
            /* IE and Edge */
            scrollbar-width: none;
            /* Firefox */
        }
    </style>

    <script>
        window.landingApp = function landingApp() {
            return {
                scrolled: false,
                init() {
                    // Initial check for scroll
                    this.scrolled = window.scrollY > 60;
                }
            }
        }

        window.menuScroll = function menuScroll() {
            return {
                autoplayInterval: null,
                resumeTimeout: null,
                init() {
                    this.startAutoplay();
                    // Pause autoplay on mouse hover (desktop)
                    this.$el.addEventListener('mouseenter', () => this.stopAutoplay());
                    this.$el.addEventListener('mouseleave', () => this.startAutoplay());
                },
                startAutoplay() {
                    if (this.autoplayInterval) return;
                    this.autoplayInterval = setInterval(() => {
                        this.next();
                    }, 4000);
                },
                stopAutoplay() {
                    clearInterval(this.autoplayInterval);
                    this.autoplayInterval = null;
                },
                next() {
                    const container = this.$refs.container;
                    if (!container) return;

                    const firstCard = container.firstElementChild;
                    if (!firstCard) return;

                    const style = window.getComputedStyle(container);
                    const gap = parseFloat(style.columnGap || style.gap) || 24;
                    const scrollAmount = firstCard.offsetWidth + gap;

                    const maxScrollLeft = container.scrollWidth - container.clientWidth;
                    if (container.scrollLeft >= maxScrollLeft - 10) {
                        container.scrollTo({ left: 0, behavior: 'smooth' });
                    } else {
                        container.scrollBy({ left: scrollAmount, behavior: 'smooth' });
                    }
                },
                prev() {
                    const container = this.$refs.container;
                    if (!container) return;

                    const firstCard = container.firstElementChild;
                    if (!firstCard) return;

                    const style = window.getComputedStyle(container);
                    const gap = parseFloat(style.columnGap || style.gap) || 24;
                    const scrollAmount = firstCard.offsetWidth + gap;

                    if (container.scrollLeft <= 10) {
                        container.scrollTo({ left: container.scrollWidth, behavior: 'smooth' });
                    } else {
                        container.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
                    }
                },
                pauseAutoplay() {
                    this.stopAutoplay();
                    clearTimeout(this.resumeTimeout);
                    this.resumeTimeout = setTimeout(() => {
                        this.startAutoplay();
                    }, 8000); // Resume after 8 seconds of inactivity
                }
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