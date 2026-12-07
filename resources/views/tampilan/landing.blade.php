<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>HQ Coffee & Bites — Pesan Lebih Mudah, Nikmati Lebih Nyaman</title>
        <link rel="icon" type="image/png" href="{{ asset('images/Logo_tittle.png') }}">
        <meta name="description" content="HQ Coffee & Bites memudahkan kamu memesan menu favorit tanpa antre. Cepat, praktis, dan nyaman.">

        <script>document.documentElement.classList.add('js');</script>

        @fonts

        {{-- Styles / Scripts --}}
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    @php
        // Link navigasi (dipakai di navbar desktop, navbar mobile, dan footer)
        $navLinks = [
            ['href' => '#beranda',   'label' => 'Beranda'],
            ['href' => '#profil',    'label' => 'Profil'],
            ['href' => '#menu',      'label' => 'Menu'],
            ['href' => '#lokasi',    'label' => 'Lokasi'],
        ];

        // Foto slider hero: taruh file di public/images/hero/
        $heroSlides = [
            ['src' => 'images/hero/slide_1.png', 'alt' => 'Suasana HQ Coffee & Bites'],
            ['src' => 'images/hero/slide_2.png', 'alt' => 'Menu kopi HQ Coffee & Bites'],
            ['src' => 'images/hero/slide_3.png', 'alt' => 'Interior HQ Coffee & Bites'],
        ];

        // Keunggulan
        $keunggulan = [
            [
                'title' => 'Pemesanan Mudah',
                'desc'  => 'Pesan menu favorit hanya dalam beberapa ketukan, langsung dari perangkatmu.',
                'icon'  => 'M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z',
            ],
            [
                'title' => 'Proses Cepat',
                'desc'  => 'Pesanan diproses secara real-time agar tidak perlu menunggu lama.',
                'icon'  => 'm3.75 13.5 10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z',
            ],
            [
                'title' => 'Menu Lengkap',
                'desc'  => 'Beragam pilihan makanan dan minuman yang selalu diperbarui.',
                'icon'  => 'M8.25 6.75h12M8.25 12h12M8.25 17.25h12M3.75 6.75h.007v.008H3.75V6.75Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0ZM3.75 12h.007v.008H3.75V12Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm-.375 5.25h.007v.008H3.75v-.008Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z',
            ],
            [
                'title' => 'Pembayaran Praktis',
                'desc'  => 'Beragam metode pembayaran yang aman dan nyaman sesuai pilihanmu.',
                'icon'  => 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z',
            ],
        ];

        // Lokasi (dipakai di peta & kartu informasi)
        $mapAddress = 'Jl. Dr. Sutomo No.92, Kubu Marapalam, Kec. Padang Tim., Kota Padang, Sumatera Barat 25125';
        $mapEmbedUrl = 'https://www.google.com/maps?q=' . urlencode($mapAddress) . '&output=embed';
    @endphp

    <body class="overflow-x-hidden bg-[#FAFAFC] font-sans text-slate-600 antialiased">
        {{-- ===================== NAVBAR ===================== --}}
        <header id="site-header" class="site-header sticky top-0 z-40 border-b border-transparent bg-white/90 backdrop-blur-lg transition-all duration-300">
            <nav class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-5 py-3 sm:px-6 lg:px-8" aria-label="Navigasi utama">

                {{-- Brand --}}
                <a href="#beranda" class="flex shrink-0 items-center gap-3 group">
                    <div class="relative h-10 w-10 shrink-0 overflow-hidden rounded-xl ring-2 ring-[#E9D9C7] transition group-hover:ring-[#B89A79]">
                        <img src="{{ asset('images/Logo_Cafe.png') }}"
                             alt="Logo HQ Coffee & Bites"
                             class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                    </div>
                    <div class="leading-none">
                        <span class="block text-[15px] font-bold tracking-tight text-[#3D2C1E]">HQ Coffee &amp; Bites</span>
                        <span class="block text-[10px] font-medium text-[#5E432D]/70 tracking-widest uppercase mt-0.5">Pesanara</span>
                    </div>
                </a>

                {{-- Desktop Nav Links --}}
                <ul class="hidden items-center gap-0.5 lg:flex" role="list">
                    @foreach ($navLinks as $link)
                        <li>
                            <a href="{{ $link['href'] }}"
                               class="nav-link relative rounded-full px-4 py-2 text-sm font-medium text-slate-600 transition-colors duration-200 hover:text-[#5E432D]">
                                {{ $link['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>

                {{-- CTA + Auth --}}
                <div class="flex items-center gap-2">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}"
                               class="hidden items-center gap-1.5 rounded-full border border-[#DBC7B0] px-4 py-2 text-sm font-medium text-[#3D2C1E] transition hover:border-[#B89A79] hover:bg-[#F4EBDF] sm:inline-flex">
                                <svg class="h-4 w-4 text-[#5E432D]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/></svg>
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                               class="hidden rounded-full px-4 py-2 text-sm font-medium text-slate-600 transition hover:text-[#5E432D] sm:block">
                                Masuk
                            </a>
                        @endauth
                    @endif

                    <a href="{{ route('pemesanan', ['meja' => 1]) }}"
                       class="inline-flex items-center gap-1.5 rounded-full bg-[#7C593C] px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-[#7C593C]/25 transition hover:bg-[#5E432D] hover:shadow-[#5E432D]/30 active:scale-95">
                        Mulai Pesan
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>

                    {{-- Hamburger --}}
                    <button
                        id="nav-toggle"
                        type="button"
                        class="grid h-10 w-10 place-items-center rounded-xl border border-[#E9D9C7] bg-white text-[#3D2C1E] transition hover:bg-[#F4EBDF] lg:hidden"
                        aria-controls="nav-mobile-menu"
                        aria-expanded="false"
                        aria-label="Buka menu navigasi"
                    >
                        <svg id="icon-menu" class="h-5 w-5 transition-all duration-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
                        </svg>
                        <svg id="icon-close" class="h-5 w-5 hidden transition-all duration-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </nav>

            {{-- Mobile menu --}}
            <div id="nav-mobile-menu" class="nav-mobile">
                <div class="border-t border-[#E9D9C7] bg-white/95 backdrop-blur-md shadow-lg">
                    <div class="mx-auto max-w-7xl px-5 py-5 sm:px-6">
                        <ul class="grid grid-cols-2 gap-1 sm:grid-cols-3" role="list">
                            @foreach ($navLinks as $link)
                                <li>
                                    <a href="{{ $link['href'] }}"
                                       class="flex items-center gap-2 rounded-xl px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-[#F4EBDF] hover:text-[#5E432D]">
                                        {{ $link['label'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>

                        <div class="mt-4 grid grid-cols-2 gap-2 border-t border-[#E9D9C7] pt-4">
                            @if (Route::has('login'))
                                @auth
                                    <a href="{{ url('/dashboard') }}"
                                       class="flex items-center justify-center gap-1.5 rounded-full border border-[#DBC7B0] px-4 py-2.5 text-sm font-medium text-[#3D2C1E] transition hover:bg-[#F4EBDF]">
                                        Dashboard
                                    </a>
                                @else
                                    <a href="{{ route('login') }}"
                                       class="flex items-center justify-center rounded-full border border-[#DBC7B0] px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-[#F4EBDF]">
                                        Masuk
                                    </a>
                                @endauth
                            @endif
                            <a href="{{ route('pemesanan', ['meja' => 1]) }}"
                               class="flex items-center justify-center gap-1.5 rounded-full bg-[#7C593C] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#5E432D]">
                                Mulai Pesan
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main>
        <main>
            {{-- ===================== HERO (SLIDER FOTO) ===================== --}}
            <section id="beranda" class="scroll-mt-20 px-4 pt-5 sm:px-6 sm:pt-7 lg:px-8">
                <div id="hero-slider"
                     class="relative min-h-[480px] overflow-hidden rounded-2xl bg-[#3D2C1E] sm:min-h-[540px] lg:min-h-[620px] lg:rounded-3xl">

                    {{-- Slides foto: crossfade bergantian --}}
                    @foreach ($heroSlides as $slide)
                        <div class="hero-slide absolute inset-0 transition-opacity duration-1000 ease-in-out {{ $loop->first ? 'opacity-100' : 'opacity-0' }}"
                             data-slide="{{ $loop->index }}">
                            <img src="{{ asset($slide['src']) }}"
                                 alt="{{ $slide['alt'] }}"
                                 class="h-full w-full object-cover object-center"
                                 draggable="false"
                                 @if (!$loop->first) loading="lazy" @endif>
                            {{-- Overlay gelap ke ungu per slide --}}
                            <div class="absolute inset-0" aria-hidden="true"
                                 style="background: linear-gradient(to right, rgba(61,44,30,0.78) 0%, rgba(94,67,45,0.65) 50%, rgba(61,44,30,0.45) 100%);"></div>
                        </div>
                    @endforeach

                    {{-- Konten Hero (di atas semua slide) --}}
                    <div class="relative z-10 flex h-full min-h-[480px] items-center sm:min-h-[540px] lg:min-h-[620px]">
                        <div class="mx-auto w-full max-w-7xl px-6 py-16 sm:px-10 sm:py-20 lg:px-16 lg:py-24">
                            <div class="max-w-xl lg:max-w-2xl">

                                {{-- Badge --}}
                                <div class="reveal">
    <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-1.5 text-xs font-semibold tracking-wide text-white backdrop-blur-sm">
        <span class="relative flex h-2 w-2">
            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-[#B89A79] opacity-75"></span>
            <span class="relative inline-flex h-2 w-2 rounded-full bg-[#B89A79]"></span>
        </span>
        Pesan online tanpa antre
    </span>
</div>

                                {{-- Heading --}}
                                <h1 class="reveal mt-5 text-[2.4rem] font-extrabold leading-[1.08] tracking-tight text-white sm:text-5xl lg:text-[3.5rem]"
                                    style="--reveal-delay: 80ms">
                                    Pesan Lebih Mudah,<br class="hidden sm:block">
                                    <span class="text-[]">Nikmati</span> Lebih Nyaman
                                </h1>

                                {{-- Deskripsi --}}
                               <p class="reveal mt-5 max-w-lg text-base leading-relaxed text-white sm:text-[17px]"
   style="--reveal-delay: 160ms">
    Pesan menu favoritmu lewat Pesanara — cepat, praktis, dan siap dinikmati tanpa harus mengantre.
</p>

                                {{-- CTA Buttons --}}
                                <div class="reveal mt-8 flex flex-wrap items-center gap-3 sm:gap-4"
                                     style="--reveal-delay: 240ms">
                                    <a href="{{ route('pemesanan', ['meja' => 1]) }}"
                                       class="inline-flex items-center gap-2 rounded-full bg-[#7C593C] px-7 py-3.5 text-sm font-semibold text-white shadow-xl shadow-[#7C593C]/40 ring-1 ring-white/10 transition hover:bg-[#5E432D] active:scale-95">
                                        Mulai Pesan
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                        </svg>
                                    </a>
                                    <a href="#menu"
                                       class="inline-flex items-center gap-2 rounded-full border border-white/30 bg-white/10 px-7 py-3.5 text-sm font-semibold text-white backdrop-blur-sm transition hover:bg-white/20">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M8.25 6.75h12M8.25 12h12M8.25 17.25h12M3.75 6.75h.007v.008H3.75V6.75Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0ZM3.75 12h.007v.008H3.75V12Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm-.375 5.25h.007v.008H3.75v-.008Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/>
                                        </svg>
                                        Lihat Menu
                                    </a>
                                </div>

                                {{-- Stats chips --}}
                                <div class="reveal mt-10 flex flex-wrap items-center gap-3" style="--reveal-delay: 320ms">
                                    <div class="flex items-center gap-2 rounded-full border border-white/15 bg-black/20 px-3.5 py-2 backdrop-blur-sm">
    <svg class="h-4 w-4 text-amber-400" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
    <span class="text-xs font-semibold text-white">Menu Berkualitas</span>
</div>
<div class="flex items-center gap-2 rounded-full border border-white/15 bg-black/20 px-3.5 py-2 backdrop-blur-sm">
    <svg class="h-4 w-4 text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"/><path d="m9 12 2 2 4-4"/></svg>
    <span class="text-xs font-semibold text-white">Proses Real-time</span>
</div>
<div class="flex items-center gap-2 rounded-full border border-white/15 bg-black/20 px-3.5 py-2 backdrop-blur-sm">
    <svg class="h-4 w-4 text-sky-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="14" x="2" y="5" rx="2"/><path d="M2 10h20"/></svg>
    <span class="text-xs font-semibold text-white">Bayar QRIS / Cash</span>
</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Tombol panah (prev / next) --}}
                    <button type="button" id="hero-prev" aria-label="Foto sebelumnya"
                            class="absolute left-4 top-1/2 z-20 hidden h-11 w-11 -translate-y-1/2 place-items-center rounded-full border border-white/25 bg-black/25 text-white backdrop-blur-sm transition hover:bg-black/40 sm:grid">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 19-7-7 7-7" /></svg>
                    </button>
                    <button type="button" id="hero-next" aria-label="Foto berikutnya"
                            class="absolute right-4 top-1/2 z-20 hidden h-11 w-11 -translate-y-1/2 place-items-center rounded-full border border-white/25 bg-black/25 text-white backdrop-blur-sm transition hover:bg-black/40 sm:grid">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 5 7 7-7 7" /></svg>
                    </button>

                    {{-- Dots indikator --}}
                    <div class="absolute bottom-6 left-1/2 z-20 flex -translate-x-1/2 items-center gap-2">
                        @foreach ($heroSlides as $slide)
                            <button type="button"
                                    data-index="{{ $loop->index }}"
                                    aria-label="Ke foto {{ $loop->iteration }}"
                                    class="hero-dot h-1.5 rounded-full bg-white/40 transition-all duration-300"></button>
                        @endforeach
                    </div>

                    {{-- Floating badge "Pesanan diproses" --}}
                   
                </div>
            </section>
            {{-- ===================== PROFIL & KEUNGGULAN ===================== --}}
            <section id="profil" class="scroll-mt-20 px-5 py-16 sm:px-6 sm:py-20 lg:px-8 lg:py-24">
                <div class="mx-auto max-w-6xl">
                    <div class="reveal mx-auto max-w-2xl text-center">
                        <span class="inline-flex items-center rounded-full bg-[#E9D9C7] px-4 py-1.5 text-xs font-semibold uppercase tracking-wider text-[#5E432D]">
                            Keunggulan
                        </span>
                        <h2 class="mt-4 text-3xl font-bold tracking-tight text-[#3D2C1E] sm:text-4xl">
                            Kenapa Memilih Pesanara?
                        </h2>
                        <p class="mt-4 text-base leading-relaxed text-slate-500 sm:text-lg">
                            Pesanara adalah platform pemesanan menu online yang memudahkan kamu menikmati menu favorit kapan saja — tanpa antre, tanpa ribet.
                        </p>
                    </div>

                    <div id="fasilitas" class="reveal stagger mt-12 grid scroll-mt-24 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($keunggulan as $item)
                            <article class="rounded-2xl border border-[#E9D9C7] bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-[0_16px_40px_rgba(61,44,30,0.10)]">
                                <span class="grid h-11 w-11 place-items-center rounded-xl bg-[#E9D9C7] text-[#5E432D]">
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="{{ $item['icon'] }}" />
                                    </svg>
                                </span>
                                <h3 class="mt-4 text-base font-semibold text-[#3D2C1E]">{{ $item['title'] }}</h3>
                                <p class="mt-2 text-sm leading-relaxed text-slate-500">{{ $item['desc'] }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- ===================== MENU FAVORIT ===================== --}}
            <section id="menu" class="scroll-mt-20 border-y border-[#E9D9C7] bg-white px-5 py-16 sm:px-6 sm:py-20 lg:px-8 lg:py-24">
                <div class="mx-auto max-w-6xl">
                    <div class="reveal mx-auto max-w-2xl text-center">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-[#E9D9C7] px-4 py-1.5 text-xs font-semibold uppercase tracking-wider text-[#5E432D]">
                            <svg class="h-3.5 w-3.5 text-orange-500" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 23c-4.97 0-9-4.03-9-9 0-4.08 2.76-7.53 6.55-8.62.48-.14.97.16 1.07.65.05.24-.01.5-.16.69-1.21 1.54-1.46 3.14-1.46 4.28 0 1.66 1.34 3 3 3s3-1.34 3-3c0-2.31-1.07-4.14-2.22-6.13-.23-.4-.11-.9.27-1.16.19-.13.43-.16.65-.08C17.65 5.2 21 9.17 21 14c0 4.97-4.03 9-9 9Z"/>
                            </svg>
                            Top 5 Favorit
                        </span>
                        <h2 class="mt-4 text-3xl font-bold tracking-tight text-[#3D2C1E] sm:text-4xl">
                            Menu Favorit Terlaris
                        </h2>
                        <p class="mt-4 text-base leading-relaxed text-slate-500 sm:text-lg">
                            5 menu paling favorit yang paling sering dipesan oleh pelanggan setia HQ Coffee &amp; Bites.
                        </p>
                    </div>

                    {{-- 5 Kartu Menu Terlaris --}}
                    <div class="reveal stagger mt-10 grid gap-5 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5">
                        @forelse ($favoriteMenus as $menu)
                            @php
                                $available = $menu->is_available && $menu->stock > 0;
                                $rank = $loop->iteration;
                                $soldCount = (int) ($menu->total_sold ?? 0);
                            @endphp

                            <article class="group relative flex flex-col overflow-hidden rounded-2xl border border-[#E9D9C7] bg-white shadow-sm transition duration-300 hover:-translate-y-1.5 hover:shadow-[0_16px_40px_rgba(61,44,30,0.12)]">
                                {{-- Badge Peringkat Terlaris --}}
                                <div class="absolute top-3 left-3 z-10">
                                    @if ($rank === 1)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-gradient-to-r from-amber-500 to-orange-500 px-2.5 py-1 text-[11px] font-extrabold text-white shadow-md shadow-orange-500/30">
                                            <svg class="h-3 w-3 text-amber-200" viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M5 16L3 5l5.5 5L12 4l3.5 6L21 5l-2 11H5m14 3c0 .6-.4 1-1 1H6c-.6 0-1-.4-1-1v-1h14v1Z"/>
                                            </svg>
                                            #1 Terlaris
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-[#3D2C1E]/80 backdrop-blur-sm px-2.5 py-1 text-[11px] font-bold text-white shadow-sm">
                                            #{{ $rank }} Terlaris
                                        </span>
                                    @endif
                                </div>

                                {{-- Foto Menu --}}
                                <div class="relative aspect-square w-full overflow-hidden bg-[#F4EBDF]">
                                    <img src="{{ $menu->image_url }}"
                                         alt="{{ $menu->name }}"
                                         loading="lazy"
                                         class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                                         onerror="this.onerror=null;this.src='{{ asset('images/no-image.png') }}'">

                                    @unless ($available)
                                        <div class="absolute inset-0 z-[5] grid place-items-center bg-black/45 backdrop-blur-[1px]">
                                            <span class="rounded-full bg-red-500 px-3 py-1 text-xs font-bold uppercase tracking-wider text-white shadow-md">
                                                Habis
                                            </span>
                                        </div>
                                    @endunless
                                </div>

                                <div class="flex flex-1 flex-col p-4 sm:p-5">
                                    <div class="flex items-start justify-between gap-2">
                                        <h3 class="text-base font-semibold text-[#3D2C1E] line-clamp-1" title="{{ $menu->name }}">{{ $menu->name }}</h3>
                                    </div>
                                    <p class="mt-1 text-sm font-bold text-[#5E432D]">Rp {{ number_format((float) $menu->price, 0, ',', '.') }}</p>
                                    <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-slate-500">{{ $menu->description ?: 'Menu favorit pilihan pelanggan setia.' }}</p>

                                    <div class="mt-3 flex flex-wrap items-center gap-1.5">
                                        <span class="rounded-full bg-[#F4EBDF] px-2 py-0.5 text-[10px] font-semibold text-[#5E432D]">{{ $menu->category?->name ?? 'Menu' }}</span>
                                        <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $available ? 'bg-[#ECFDF5] text-[#059669]' : 'bg-red-50 text-red-500' }}">
                                            {{ $available ? 'Tersedia' : 'Habis' }}
                                        </span>
                                        @if ($soldCount > 0)
                                            <span class="rounded-full bg-amber-50 px-2 py-0.5 text-[10px] font-medium text-amber-700">
                                                🔥 {{ $soldCount }} terjual
                                            </span>
                                        @endif
                                    </div>

                                    <div class="mt-auto pt-4">
                                        <a href="{{ route('pemesanan', ['meja' => 1]) }}" class="inline-flex w-full items-center justify-center gap-1.5 rounded-full bg-[#F4EBDF] px-3.5 py-2 text-xs sm:text-sm font-semibold text-[#5E432D] transition hover:bg-[#5E432D] hover:text-white shadow-sm">
                                            Pesan
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @empty
                            <p class="col-span-full rounded-2xl border border-dashed border-[#DBC7B0] bg-white p-8 text-center text-sm text-slate-500">
                                Belum ada menu yang tersedia.
                            </p>
                        @endforelse
                    </div>

                    {{-- CTA Pemesanan (Dine-In & Take Away) --}}
                    <div class="mt-12 rounded-2xl border border-[#E9D9C7] bg-gradient-to-r from-[#FAF4EB] via-white to-[#F4EBDF] p-6 sm:p-8 text-center shadow-sm">
                        <h3 class="text-lg font-bold text-[#3D2C1E] sm:text-xl">Ingin mencicipi menu lainnya?</h3>
                        <p class="mt-1 text-sm text-slate-500">Pesan langsung dari mejamu saat Dine In atau pesan praktis untuk Take Away.</p>
                        <div class="mt-5 flex flex-wrap items-center justify-center gap-3">
                            <a href="{{ route('pemesanan', ['meja' => 1]) }}" class="inline-flex items-center gap-2 rounded-full bg-[#7C593C] px-6 py-3 text-sm font-semibold text-white shadow-md shadow-[#7C593C]/20 transition hover:bg-[#5E432D]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11h18a9 9 0 0 1-9 9 9 9 0 0 1-9-9Z"/><path d="M6 8c0-1.5 1-2.5 2-3M11 7c0-1.5 1-2.5 2-3M16 8c0-1.5 1-2.5 2-3"/></svg>
                                Pesan Dine In (Di Tempat)
                            </a>
                            <a href="{{ route('pemesanan', ['tipe' => 'take_away']) }}" class="inline-flex items-center gap-2 rounded-full border border-[#B89A79] bg-white px-6 py-3 text-sm font-semibold text-[#5E432D] transition hover:bg-[#F4EBDF]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                                Pesan Take Away (Bungkus)
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            {{-- ===================== LOKASI & INFORMASI ===================== --}}
            <section id="lokasi" class="scroll-mt-20 px-5 py-16 sm:px-6 sm:py-20 lg:px-8 lg:py-24">
                <div class="mx-auto max-w-6xl">
                    <div class="reveal mx-auto max-w-2xl text-center">
                        <span class="inline-flex items-center rounded-full bg-[#E9D9C7] px-4 py-1.5 text-xs font-semibold uppercase tracking-wider text-[#5E432D]">
                            Lokasi
                        </span>
                        <h2 class="mt-4 text-3xl font-bold tracking-tight text-[#3D2C1E] sm:text-4xl">
                            Kunjungi Kami
                        </h2>
                        <p class="mt-4 text-base leading-relaxed text-slate-500 sm:text-lg">
                            Datang dan nikmati langsung pengalaman Pesanara di tempat.
                        </p>
                    </div>

                    <div class="reveal stagger mt-12 grid items-stretch gap-6 lg:grid-cols-2 lg:gap-8">
                        {{-- Peta lokasi (Google Maps) --}}
                        <div
                            class="relative min-h-[300px] overflow-hidden rounded-2xl border border-[#E9D9C7] bg-[#F4EBDF] shadow-sm sm:min-h-[360px] lg:min-h-[420px]"
                            style="background-image: radial-gradient(#CAB298 1px, transparent 1px); background-size: 18px 18px;"
                        >
                            {{-- Placeholder: terlihat sebentar sebelum peta termuat --}}
                            <div class="absolute inset-0 grid place-items-center p-6 text-center">
                                <div>
                                    <span class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-white text-[#5E432D] shadow-lg">
                                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            <path d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                        </svg>
                                    </span>
                                    <p class="mt-4 text-sm font-semibold text-[#3D2C1E]">Peta Lokasi Pesanara</p>
                                    <p class="mt-1 text-xs text-slate-500">Memuat peta…</p>
                                </div>
                            </div>

                            <iframe
                                class="absolute inset-0 h-full w-full border-0"
                                src="{{ $mapEmbedUrl }}"
                                loading="lazy"
                                allowfullscreen
                                referrerpolicy="no-referrer-when-downgrade"
                                title="Peta Lokasi HQ Coffee & Bites">
                            </iframe>
                        </div>

                        {{-- Informasi --}}
                        <div class="rounded-2xl border border-[#E9D9C7] bg-white p-6 shadow-sm sm:p-8">
                            <h3 class="text-lg font-bold text-[#3D2C1E]">Informasi Kunjungan</h3>

                            <dl class="mt-6 space-y-5">
                                <div class="flex gap-4">
                                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#E9D9C7] text-[#5E432D]">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            <path d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                        </svg>
                                    </span>
                                    <div>
                                        <dt class="text-sm font-semibold text-[#3D2C1E]">Alamat</dt>
                                        <dd class="mt-0.5 text-sm leading-relaxed text-slate-500">{{ $mapAddress }}</dd>
                                    </div>
                                </div>

                                <div class="flex gap-4">
                                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#E9D9C7] text-[#5E432D]">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="9" />
                                            <path d="M12 6.75V12l3.75 2.25" />
                                        </svg>
                                    </span>
                                    <div>
                                        <dt class="text-sm font-semibold text-[#3D2C1E]">Jam Operasional</dt>
                                        <dd class="mt-0.5 text-sm leading-relaxed text-slate-500">Senin – Minggu, 08.00 – 22.00 WIB</dd>
                                    </div>
                                </div>

                                <div class="flex gap-4">
                                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#E9D9C7] text-[#5E432D]">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                        </svg>
                                    </span>
                                    <div>
                                        <dt class="text-sm font-semibold text-[#3D2C1E]">Kontak</dt>
                                        <dd class="mt-0.5 text-sm leading-relaxed text-slate-500">
                                            <a href="mailto:halo@pesanara.id" class="transition hover:text-[#5E432D]">halo@pesanara.id</a>
                                            <span class="mx-1 text-slate-300">·</span>
                                            <a href="tel:+6281234567890" class="transition hover:text-[#5E432D]">+62 812-3456-7890</a>
                                        </dd>
                                    </div>
                                </div>
                            </dl>

                            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                                <a
                                    href="https://maps.google.com/?cid=4761024236505206109"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex flex-1 items-center justify-center gap-2 rounded-full bg-[#7C593C] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#5E432D]"
                                >
                                    Buka di Google Maps
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                    </svg>
                                </a>
                                <a href="#lokasi" class="inline-flex flex-1 items-center justify-center rounded-full border border-[#DBC7B0] px-6 py-3 text-sm font-semibold text-[#3D2C1E] transition hover:border-[#B89A79] hover:bg-[#F4EBDF]">
                                    Hubungi Kami
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        {{-- ===================== FOOTER ===================== --}}
        <footer class="bg-[#3D2C1E] text-[#E9D9C7]/70">
            <div class="reveal stagger mx-auto grid max-w-6xl gap-10 px-5 py-14 sm:px-6 md:grid-cols-2 lg:grid-cols-4 lg:px-8">
                <div>
                    <a href="#beranda" class="flex items-center gap-2.5">
                        <img src="{{ asset('images/Logo_Cafe.png') }}"
                             alt="Logo HQ Coffee & Bites"
                             class="h-10 w-10 shrink-0 rounded-full object-cover ring-1 ring-white/20">
                        <span class="text-lg font-bold tracking-tight text-white">HQ Coffee &amp; Bites</span>
                    </a>
                    <p class="mt-4 max-w-xs text-sm leading-relaxed">
                        Platform pemesanan menu online yang memudahkan kamu menikmati makanan dan minuman favorit tanpa antre.
                    </p>
                </div>

                <div>
                    <p class="text-sm font-semibold text-white">Navigasi</p>
                    <ul class="mt-4 space-y-2 text-sm">
                        @foreach ($navLinks as $link)
                            <li><a href="{{ $link['href'] }}" class="transition hover:text-white">{{ $link['label'] }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <p class="text-sm font-semibold text-white">Layanan</p>
                    <ul class="mt-4 space-y-2 text-sm">
                        <li><a href="#menu" class="transition hover:text-white">Pesan Online</a></li>
                        <li><a href="#fasilitas" class="transition hover:text-white">Fasilitas Tempat</a></li>
                        <li><a href="#lokasi" class="transition hover:text-white">Informasi Kontak</a></li>
                    </ul>
                </div>

                <div>
                    <p class="text-sm font-semibold text-white">Ikuti Kami</p>
                    <div class="mt-4 flex items-center gap-3">
                        <a href="https://www.instagram.com/hq_coffeeandeatery?utm_source=ig_web_button_share_sheet&xtok=ZDNlZDc0MzIxNw==" aria-label="Instagram" class="grid h-9 w-9 place-items-center rounded-full bg-white/10 text-[#E9D9C7] transition hover:bg-[#5E432D] hover:text-white">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="20" height="20" x="2" y="2" rx="5" ry="5"/>
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                                <line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <div class="border-t border-white/10 py-6 text-center text-xs text-[#E9D9C7]/70">
                <p>&copy; {{ date('Y') }} Pesanara. All rights reserved.</p>
            </div>
        </footer>

        {{-- Script: toggle menu mobile + navbar scroll --}}
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // Navbar scroll shadow + active link
                const header = document.getElementById('site-header');
                const navLinkEls = document.querySelectorAll('.nav-link');
                const sections = document.querySelectorAll('section[id]');

                function onScroll() {
                    const scrolled = window.scrollY > 20;
                    if (header) {
                        header.classList.toggle('shadow-sm', scrolled);
                        header.style.borderBottomColor = scrolled ? 'rgb(233 217 199)' : 'transparent';
                    }
                    let currentId = '';
                    sections.forEach(function (s) { if (s.getBoundingClientRect().top <= 100) currentId = s.id; });
                    navLinkEls.forEach(function (link) {
                        const isActive = link.getAttribute('href') === '#' + currentId;
                        link.classList.toggle('text-[#5E432D]', isActive);
                        link.classList.toggle('font-semibold', isActive);
                        link.classList.toggle('bg-[#F4EBDF]', isActive);
                        link.classList.toggle('text-slate-600', !isActive);
                    });
                }
                window.addEventListener('scroll', onScroll, { passive: true });
                onScroll();

                // Hamburger toggle
                const navToggle = document.getElementById('nav-toggle');
                const mobileMenu = document.getElementById('nav-mobile-menu');
                const iconMenu = document.getElementById('icon-menu');
                const iconClose = document.getElementById('icon-close');

                if (navToggle && mobileMenu) {
                    const setMenuOpen = function (open) {
                        navToggle.setAttribute('aria-expanded', String(open));
                        mobileMenu.classList.toggle('is-open', open);
                        if (iconMenu) iconMenu.classList.toggle('hidden', open);
                        if (iconClose) iconClose.classList.toggle('hidden', !open);
                    };
                    navToggle.addEventListener('click', function () {
                        setMenuOpen(navToggle.getAttribute('aria-expanded') !== 'true');
                    });
                    mobileMenu.querySelectorAll('a').forEach(function (link) {
                        link.addEventListener('click', function () { setMenuOpen(false); });
                    });
                }
            });
        </script>


        {{-- Script: slider foto hero (crossfade) --}}
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const slider    = document.getElementById('hero-slider');
                const slides    = slider ? slider.querySelectorAll('.hero-slide') : [];
                const dots      = slider ? slider.querySelectorAll('.hero-dot')   : [];
                const total     = slides.length;
                if (!slider || total === 0) return;

                const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                let index  = 0;
                let timer  = null;

                function render() {
                    slides.forEach(function (slide, i) {
                        slide.style.opacity = i === index ? '1' : '0';
                        slide.setAttribute('aria-hidden', i !== index ? 'true' : 'false');
                    });
                    dots.forEach(function (dot, i) {
                        const active = i === index;
                        dot.style.width           = active ? '1.75rem' : '0.375rem';
                        dot.style.backgroundColor = 'white';
                        dot.style.opacity         = active ? '1' : '0.4';
                    });
                }

                function goTo(i) { index = (i + total) % total; render(); }
                function stop()  { if (timer) clearInterval(timer); }
                function start() {
                    if (reduceMotion || total < 2) return;
                    stop();
                    timer = setInterval(function () { goTo(index + 1); }, 5000);
                }

                document.getElementById('hero-prev')?.addEventListener('click', function () { goTo(index - 1); start(); });
                document.getElementById('hero-next')?.addEventListener('click', function () { goTo(index + 1); start(); });
                dots.forEach(function (dot) {
                    dot.addEventListener('click', function () { goTo(Number(dot.dataset.index)); start(); });
                });

                slider.addEventListener('mouseenter', stop);
                slider.addEventListener('mouseleave', start);

                // Swipe gesture
                let startX = 0;
                slider.addEventListener('touchstart', function (e) { startX = e.touches[0].clientX; stop(); }, { passive: true });
                slider.addEventListener('touchend',   function (e) {
                    const diff = e.changedTouches[0].clientX - startX;
                    if (Math.abs(diff) > 50) goTo(diff < 0 ? index + 1 : index - 1);
                    start();
                });

                render();
                start();
            });
        </script>
        {{-- Script: filter kategori menu --}}
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const tabs = document.querySelectorAll('.menu-tab');
                const cards = document.querySelectorAll('.menu-card');
                const emptyState = document.getElementById('menu-empty');

                if (!tabs.length || !cards.length) return;

                function filterMenus() {
                    const activeTab = document.querySelector('.menu-tab.is-active');
                    const category = activeTab ? activeTab.dataset.category : 'all';
                    let visible = 0;

                    cards.forEach(function (card) {
                        const show = category === 'all' || card.dataset.category === category;
                        card.classList.toggle('hidden', !show);
                        if (show) visible++;
                    });

                    if (emptyState) emptyState.classList.toggle('hidden', visible > 0);
                }

                tabs.forEach(function (tab) {
                    tab.addEventListener('click', function () {
                        tabs.forEach(function (other) {
                            const isActive = other === tab;
                            other.classList.toggle('is-active', isActive);
                            other.classList.toggle('bg-[#7C593C]', isActive);
                            other.classList.toggle('text-white', isActive);
                            other.classList.toggle('border-transparent', isActive);
                            other.classList.toggle('shadow-sm', isActive);
                            other.classList.toggle('border-[#DBC7B0]', !isActive);
                            other.classList.toggle('bg-white', !isActive);
                            other.classList.toggle('text-slate-600', !isActive);
                            other.classList.toggle('font-semibold', isActive);
                            other.classList.toggle('font-medium', !isActive);
                            other.setAttribute('aria-selected', isActive ? 'true' : 'false');
                        });

                        filterMenus();
                    });
                });
            });
        </script>
    </body>
</html>