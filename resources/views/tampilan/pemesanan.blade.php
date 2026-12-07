@php
    $orderType = $orderType ?? 'dine_in';
    $isTakeaway = $orderType === 'take_away';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Self-Order — HQ Coffee | Pesanara</title>
        <meta name="description" content="Pesan menu HQ Coffee langsung dari meja kamu. Self-order cepat, bayar QRIS, tanpa antre.">

        <script>document.documentElement.classList.add('js');</script>

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="bg-[#FAFAFC] font-sans text-slate-600 antialiased">
        <a href="javascript:history.back()"
           class="fixed top-4 left-4 z-50 inline-flex items-center gap-2 rounded-xl border border-[#DBC7B0] bg-white px-3 py-2 text-sm font-medium text-slate-600 shadow-sm hover:bg-[#F4EBDF] transition">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M19 12H5M12 19l-7-7 7-7" />
            </svg>
            Kembali
        </a>
        {{-- ===================== TOP BAR ===================== --}}
        <header class="site-header sticky top-0 z-40 border-b border-[#E9D9C7] bg-white/90 backdrop-blur-md">
            <div class="mx-auto flex max-w-7xl flex-col gap-3 px-4 py-3.5 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:gap-5 lg:px-8">
                {{-- Logo / Nomor Meja / Take Away --}}
                <div class="flex items-center gap-3">
                    @if ($isTakeaway)
                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-amber-500 text-[11px] font-extrabold leading-tight tracking-wide text-white shadow-md shadow-amber-500/30">
                            TAKE<br>AWAY
                        </span>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h1 class="text-base font-bold tracking-tight text-[#3D2C1E] sm:text-lg">Take Away HQ Coffee</h1>
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-[11px] font-semibold text-amber-700">
                                    <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-amber-500"></span>
                                    Bawa Pulang / Bungkus
                                </span>
                            </div>
                            <p class="mt-0.5 text-xs text-slate-500">Pesan langsung dari web, ambil di counter kasir</p>
                        </div>
                    @else
                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-[#7C593C] text-xs font-bold leading-none tracking-wide text-white shadow-md shadow-[#7C593C]/30">
                            MEJA<br>{{ str_pad((string) $tableNumber, 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h1 class="text-base font-bold tracking-tight text-[#3D2C1E] sm:text-lg">Self-Order HQ Coffee</h1>
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#ECFDF5] px-2.5 py-1 text-[11px] font-semibold text-[#059669]">
                                    <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-[#10B981]"></span>
                                    Dine-In Aktif
                                </span>
                            </div>
                            <p class="mt-0.5 text-xs text-slate-500">Pesan langsung dari meja, tanpa antre</p>
                        </div>
                    @endif
                </div>

                {{-- Search Bar & Info Estimasi --}}
                <div class="flex items-center gap-3">
                    <div class="relative flex-1 lg:w-80 lg:flex-none">
                        <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m20 20-3.5-3.5" />
                        </svg>
                        <input
                            id="menu-search"
                            type="search"
                            placeholder="Cari menu favoritmu..."
                            class="w-full rounded-full border border-[#DBC7B0] bg-white py-2.5 pl-10 pr-4 text-sm text-[#3D2C1E] placeholder:text-slate-400 focus:border-[#7C593C] focus:outline-none focus:ring-2 focus:ring-[#7C593C]/20"
                            aria-label="Cari menu"
                        >
                    </div>
                    <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full border border-[#E9D9C7] bg-[#F4EBDF] px-3.5 py-2 text-xs font-semibold text-[#5E432D]">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 7v5l3 2" />
                        </svg>
                        Estimasi: 10–15 Menit
                    </span>
                </div>
            </div>
        </header>

        <main class="mx-auto flex max-w-7xl flex-col gap-6 px-4 py-6 sm:px-6 lg:flex-row lg:items-start lg:gap-7 lg:px-8">
            {{-- ================================================================== --}}
            {{-- KOLOM KIRI — KATEGORI & KATALOG MENU                                --}}
            {{-- ================================================================== --}}
            <div class="min-w-0 flex-1 lg:w-2/3">
                {{-- Kategori Filter (Tabs) --}}
                <div class="-mx-4 px-4 pb-1 sm:mx-0 sm:px-0">
                    <div class="flex w-full flex-wrap items-center gap-2 pb-2" role="tablist" aria-label="Filter kategori menu">
                        @foreach ($categories as $category)
                            <button type="button" class="category-tab {{ $category->slug === 'coffee-based' ? 'is-active bg-[#7C593C] text-white border-transparent shadow-sm font-semibold' : '' }} whitespace-nowrap rounded-full border border-[#DBC7B0] bg-white px-4 py-2 text-sm font-medium {{ $category->slug === 'coffee-based' ? 'text-white' : 'text-slate-600' }} transition hover:border-[#B89A79] hover:bg-[#F4EBDF] hover:text-[#5E432D]" data-category="{{ $category->slug }}" role="tab" aria-selected="{{ $category->slug === 'coffee-based' ? 'true' : 'false' }}">
                                {{ $category->name }}
                                <span class="ml-1 text-xs opacity-70">{{ $category->menus_count }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <section class="reveal relative mt-5 overflow-hidden rounded-3xl bg-gradient-to-br from-[#5E432D] to-[#3D2C1E] p-6 text-white shadow-lg shadow-[#7C593C]/25 sm:p-7">
                    <div class="absolute -right-10 -top-12 h-44 w-44 rounded-full bg-white/10 blur-2xl" aria-hidden="true"></div>
                    <div class="absolute -bottom-14 left-16 h-40 w-40 rounded-full bg-white/10 blur-2xl" aria-hidden="true"></div>

                    <div class="relative">
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-white/25 bg-white/15 px-3 py-1 text-[11px] font-bold uppercase tracking-widest">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m12 3 2.4 4.9 5.4.8-3.9 3.8.9 5.4L12 15.4 7.2 17.9l.9-5.4L4.2 8.7l5.4-.8L12 3Z" />
                            </svg>
                            Combo Hemat Meja
                        </span>

                        <h2 class="mt-4 max-w-xl text-xl font-bold leading-snug tracking-tight sm:text-2xl">
                            Paket Siang: HQ Latte (Aren) + Chicken Teriyaki
                        </h2>
                        <p class="mt-2 max-w-lg text-sm leading-relaxed text-white/75">
                            Hemat <span class="font-semibold text-white">Rp 5.000</span> khusus {{ $isTakeaway ? 'take away' : 'dine-in meja kamu' }} — sudah termasuk satu HQ Latte (Aren) dan Chicken Teriyaki.
                        </p>

                        <button
                            type="button"
                            id="combo-button"
                            class="mt-5 inline-flex items-center gap-2 rounded-full bg-white px-5 py-3 text-sm font-bold text-[#5E432D] shadow-md transition hover:bg-[#F4EBDF] active:scale-[0.98]"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 5v14M5 12h14" />
                            </svg>
                            Tambah Combo (Rp 42.000)
                        </button>
                    </div>
                </section>

                {{-- Grid Kartu Produk --}}
                <div id="product-grid" class="reveal stagger mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2">
                    @forelse ($menus as $menu)
                        @php
                            $available = $menu->is_available && $menu->stock > 0;
                        @endphp

                        <article
                            class="product-card group flex flex-col overflow-hidden rounded-2xl border border-[#E9D9C7] bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-[0_16px_40px_rgba(61,44,30,0.10)]"
                            data-category="{{ $menu->category?->slug ?? '' }}"
                            data-name="{{ strtolower($menu->name) }}"
                        >
                            {{-- Foto Produk --}}
                            <div class="relative aspect-square w-full overflow-hidden bg-[#F4EBDF]">
                                <img src="{{ $menu->image_url }}"
                                     alt="{{ $menu->name }}"
                                     loading="lazy"
                                     class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                                     onerror="this.onerror=null;this.src='{{ asset('images/no-image.png') }}'">

                                @unless ($available)
                                    <div class="absolute inset-0 grid place-items-center bg-black/45 backdrop-blur-[1px]">
                                        <span class="rounded-full bg-red-500 px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-white shadow-md">
                                            Habis
                                        </span>
                                    </div>
                                @endunless
                            </div>

                            <div class="flex flex-1 flex-col p-4">
                                <div class="flex items-start justify-between gap-3">
                                    <h3 class="text-sm font-bold text-[#3D2C1E] sm:text-base">{{ $menu->name }}</h3>
                                    <span class="mt-0.5 shrink-0 rounded-full bg-[#F4EBDF] px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#5E432D]">
                                        {{ $menu->category?->name ?? 'Menu' }}
                                    </span>
                                </div>
                                <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-slate-500 sm:text-sm">{{ $menu->description ?: 'Menu pilihan HQ Coffee & Bites.' }}</p>

                                <div class="mt-auto flex items-center justify-between gap-3 pt-4">
                                    <div>
                                        <p class="text-base font-extrabold tracking-tight text-[#3D2C1E]">
                                            Rp {{ number_format((float) $menu->price, 0, ',', '.') }}
                                        </p>
                                        <p class="mt-0.5 text-[11px] font-medium {{ $available ? 'text-[#059669]' : 'text-red-500' }}">
                                            {{ $available ? 'Stok '.$menu->stock : 'Stok habis' }}
                                        </p>
                                    </div>
                                    <button
                                        type="button"
                                        class="add-to-cart inline-flex items-center gap-1 rounded-full bg-[#7C593C] px-4 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-[#5E432D] active:scale-95 disabled:cursor-not-allowed disabled:bg-slate-300 disabled:hover:bg-slate-300 sm:text-sm"
                                        data-id="{{ $menu->id }}"
                                        data-name="{{ $menu->name }}"
                                        data-price="{{ $menu->price }}"
                                        data-image="{{ $menu->image_url }}"
                                        @disabled(! $available)
                                    >
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 5v14M5 12h14" />
                                        </svg>
                                        Tambah
                                    </button>
                                </div>
                            </div>
                        </article>
                    @empty
                        <p class="col-span-full rounded-2xl border border-dashed border-[#DBC7B0] bg-white p-8 text-center text-sm text-slate-500">
                            Belum ada menu yang tersedia.
                        </p>
                    @endforelse
                </div>

                <p id="product-empty" class="mt-8 hidden rounded-2xl border border-dashed border-[#DBC7B0] bg-white p-8 text-center text-sm text-slate-500">
                    Menu tidak ditemukan. Coba kata kunci atau kategori lain.
                </p>
            </div>

            {{-- ================================================================== --}}
            {{-- KOLOM KANAN — SIDEBAR RINGKASAN PESANAN                             --}}
            {{-- ================================================================== --}}
            <aside class="w-full lg:sticky lg:top-28 lg:h-fit lg:w-1/3">
                <div class="rounded-3xl border border-[#E9D9C7] bg-white p-5 shadow-[0_10px_40px_rgba(61,44,30,0.06)] sm:p-6">
                    {{-- Header Pesanan --}}
                    <div class="flex items-start justify-between gap-3 border-b border-[#E9D9C7] pb-4">
                        <div>
                            <h2 class="text-lg font-bold tracking-tight text-[#3D2C1E]">Pesanan Kamu</h2>
                            <p class="mt-0.5 text-xs font-medium text-slate-500">
                                @if (!$isTakeaway)
                                    Meja {{ $tableNumber }} • Dine In
                                @else
                                    Take Away
                                @endif
                            </p>
                        </div>
                        <span id="item-count-badge" class="shrink-0 rounded-full bg-[#7C593C] px-3 py-1 text-xs font-bold text-white">3 Item</span>
                    </div>

                    {{-- Daftar Item Pesanan --}}
                    <div id="cart-items" class="mt-4 space-y-3"></div>

                    <p id="cart-empty" class="mt-4 hidden rounded-2xl border border-dashed border-[#DBC7B0] bg-[#FAFAFC] p-6 text-center text-sm text-slate-500">
                        Keranjang masih kosong. Pilih menu favoritmu di samping.
                    </p>

                    {{-- Catatan Barista / Dapur --}}
                    <div class="mt-5">
                        <label for="order-note" class="text-xs font-bold uppercase tracking-wider text-slate-500">Catatan Barista / Dapur</label>
                        <textarea
                            id="order-note"
                            rows="2"
                            placeholder="Contoh: Tolong sediakan sendok tambahan..."
                            class="mt-2 w-full resize-none rounded-2xl border border-[#DBC7B0] bg-[#FAFAFC] px-4 py-3 text-sm text-[#3D2C1E] placeholder:text-slate-400 focus:border-[#7C593C] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#7C593C]/20"
                        ></textarea>
                    </div>

                    {{-- Pilihan Metode Pembayaran --}}
                    <div class="mt-5">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Metode Pembayaran</p>
                        <div class="mt-2 grid grid-cols-2 gap-3">
                            <button
                                type="button"
                                class="payment-method is-active flex flex-col items-start gap-1 rounded-2xl border-2 border-[#7C593C] bg-[#F4EBDF] px-4 py-3 text-left transition"
                                data-method="qris"
                            >
                                <span class="flex items-center gap-1.5 text-sm font-bold text-[#5E432D]">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="3" width="7" height="7" rx="1" />
                                        <rect x="14" y="3" width="7" height="7" rx="1" />
                                        <rect x="3" y="14" width="7" height="7" rx="1" />
                                        <path d="M14 14h3v3h-3zM20 14h1M14 20h3M20 17v4" />
                                    </svg>
                                    QRIS Meja
                                </span>
                                <span class="text-[11px] font-medium text-[#5E432D]/70">Scan di meja</span>
                            </button>

                            <button
                                type="button"
                                class="payment-method flex flex-col items-start gap-1 rounded-2xl border-2 border-[#DBC7B0] bg-white px-4 py-3 text-left transition hover:border-[#B89A79]"
                                data-method="kasir"
                            >
                                <span class="flex items-center gap-1.5 text-sm font-bold text-slate-600">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M2 7h20v3a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V7Z" />
                                        <path d="M4 12v7a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-7" />
                                        <path d="M9 16h.01M15 16h.01" />
                                    </svg>
                                    Bayar Kasir
                                </span>
                                <span class="text-[11px] font-medium text-slate-400">Ke depan kasir</span>
                            </button>
                        </div>
                    </div>

                    {{-- Rincian Ringkasan Harga --}}
                    <dl class="mt-5 space-y-2.5 border-t border-[#E9D9C7] pt-5 text-sm">
                        <div class="flex items-center justify-between">
                            <dt class="text-slate-500">Subtotal (<span id="summary-count">3</span> item)</dt>
                            <dd id="summary-subtotal" class="font-semibold text-[#3D2C1E]">Rp 81.000</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-slate-500">Pajak Restoran PB1 (10%)</dt>
                            <dd id="summary-tax" class="font-semibold text-[#3D2C1E]">Rp 8.100</dd>
                        </div>

                        <div class="mt-3 flex items-end justify-between gap-3 rounded-2xl bg-[#F4EBDF] px-4 py-3.5">
                            <div>
                                <dt class="text-xs font-bold uppercase tracking-wider text-[#5E432D]">Total Pembayaran</dt>
                                <dd class="mt-1 inline-flex items-center gap-1.5 rounded-full bg-white px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#5E432D] shadow-sm">
                                    Termasuk PPN
                                </dd>
                            </div>
                            <dd id="summary-total" class="text-2xl font-extrabold tracking-tight text-[#3D2C1E]">Rp 79.200</dd>
                        </div>
                    </dl>

                    {{-- Tombol Aksi Utama --}}
                    <button
                        type="button"
                        id="checkout-button"
                        class="mt-5 flex w-full items-center justify-center gap-2 rounded-2xl bg-[#7C593C] px-5 py-4 text-sm font-bold text-white shadow-lg shadow-[#7C593C]/30 transition hover:bg-[#5E432D] active:scale-[0.99] sm:text-base"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="3" width="7" height="7" rx="1" />
                            <rect x="14" y="3" width="7" height="7" rx="1" />
                            <rect x="3" y="14" width="7" height="7" rx="1" />
                            <path d="M14 14h3v3h-3zM20 14h1M14 20h3M20 17v4" />
                        </svg>
                        <span id="checkout-label">Lanjut Pembayaran QRIS</span>
                    </button>
                    <p class="mt-2.5 text-center text-xs leading-relaxed text-slate-500">
                        Pesanan langsung diteruskan ke barista meja {{ $tableNumber }}
                    </p>

                    {{-- Card Bantuan Staff --}}
                    <div class="mt-5 flex items-center justify-between gap-3 rounded-2xl border border-[#E9D9C7] bg-[#F4EBDF] p-4">
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-[#3D2C1E]">Butuh Bantuan Staff?</p>
                            <p class="mt-0.5 text-xs text-slate-500">Panggil pelayan ke Meja {{ $tableNumber }}</p>
                        </div>
                        <button
                            type="button"
                            id="call-staff"
                            class="shrink-0 rounded-full bg-[#7C593C] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#5E432D] active:scale-95"
                        >
                            Panggil
                        </button>
                    </div>
                </div>
            </aside>
        </main>

        {{-- Form tersembunyi: nomor meja diambil dari server, bukan dari input pelanggan. --}}
        <form id="order-form" method="POST" action="{{ route('orders.store') }}" class="hidden" novalidate>
            @csrf
            <input type="hidden" name="table_number" id="table-number-input" value="{{ $tableNumber }}">
            <input type="hidden" name="payment_method" id="payment-method-input" value="qris">
            <input type="hidden" name="note" id="order-note-input" value="">
            <input type="hidden" name="items" id="order-items-input" value="[]">
        </form>

        {{-- ===================== SCRIPT INTERAKTIVITAS ===================== --}}
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const formatRupiah = (value) => 'Rp ' + Math.round(value).toLocaleString('id-ID');
                const FALLBACK_IMAGE = @json(asset('images/no-image.png'));
                const escapeHtml = (value) => String(value).replace(/[&<>"']/g, (character) => ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;',
                }[character]));

                const cartItemsWrap = document.getElementById('cart-items');
                const cartEmpty = document.getElementById('cart-empty');
                const itemCountBadge = document.getElementById('item-count-badge');
                const summaryCount = document.getElementById('summary-count');
                const summarySubtotal = document.getElementById('summary-subtotal');
                    const summaryTax = document.getElementById('summary-tax');
                    const summaryTotal = document.getElementById('summary-total');
                const checkoutLabel = document.getElementById('checkout-label');

                const orderForm = document.getElementById('order-form');
                const tableNumberInput = document.getElementById('table-number-input');
                const paymentMethodInput = document.getElementById('payment-method-input');
                const orderNoteInput = document.getElementById('order-note-input');
                const orderItemsInput = document.getElementById('order-items-input');
                const checkoutButton = document.getElementById('checkout-button');
                const TABLE_COUNT = {{ (int) config('cafe.table_count', 19) }};
                const TABLE_NUMBER = parseInt(tableNumberInput ? tableNumberInput.value : '', 10);
                const catalogUrl = @json(route('api.catalog'));

                const orderType = '{{ $orderType }}';
                let paymentMethod = 'qris';

                // Validasi sisi klien sebagai lapisan tambahan (server tetap validasi ulang).
                function readTableFromUrl() {
                    const raw = new URLSearchParams(window.location.search).get('meja');
                    if (raw === null || !/^\d+$/.test(raw)) return null;

                    const value = Number(raw);

                    return Number.isInteger(value) && value >= 1 && value <= TABLE_COUNT ? value : null;
                }

                if (orderType === 'dine_in' && (!Number.isInteger(TABLE_NUMBER) || TABLE_NUMBER < 1 || TABLE_NUMBER > TABLE_COUNT || readTableFromUrl() !== TABLE_NUMBER)) {
                    checkoutButton.disabled = true;
                    checkoutButton.classList.add('cursor-not-allowed', 'opacity-50');
                    checkoutLabel.textContent = 'Nomor meja tidak valid';
                }

                function recalcTotals() {
                    const items = cartItemsWrap.querySelectorAll('.cart-item');
                    let subtotal = 0;
                    let totalQty = 0;

                    items.forEach((item) => {
                        const price = parseFloat(item.dataset.price);
                        const qty = parseInt(item.querySelector('.qty').textContent, 10);
                        subtotal += price * qty;
                        totalQty += qty;
                        item.querySelector('.item-price').textContent = formatRupiah(price * qty);
                    });

                    subtotal = Math.round(subtotal * 100) / 100;
                    const isEmpty = items.length === 0;
                    const tax = Math.round((subtotal * 0.1) * 100) / 100;
                    const total = Math.round((subtotal + tax) * 100) / 100;

                    cartEmpty.classList.toggle('hidden', !isEmpty);
                    itemCountBadge.classList.toggle('hidden', isEmpty);
                    itemCountBadge.textContent = items.length + ' Item';
                    summaryCount.textContent = totalQty;
                    summarySubtotal.textContent = formatRupiah(subtotal);
                    summaryTax.textContent = formatRupiah(tax);
                    summaryTotal.textContent = formatRupiah(total);

                    const methodLabel = paymentMethod === 'qris' ? 'Lanjut Pembayaran QRIS' : 'Lanjut ke Kasir';
                    checkoutLabel.textContent = isEmpty ? 'Keranjang Kosong' : methodLabel + ' (' + formatRupiah(total) + ')';

                    return total;
                }

                // Buka / tutup counter jumlah item pesanan
                cartItemsWrap.addEventListener('click', function (event) {
                    const toggle = event.target.closest('.cart-item-toggle');
                    if (toggle) {
                        const controls = toggle.closest('.cart-item').querySelector('.item-controls');
                        const isOpen = toggle.getAttribute('aria-expanded') === 'true';
                        toggle.setAttribute('aria-expanded', !isOpen);
                        controls.classList.toggle('hidden', isOpen);
                        return;
                    }

                    const item = event.target.closest('.cart-item');
                    if (!item) return;

                    const qtyEl = item.querySelector('.qty');
                    let qty = parseInt(qtyEl.textContent, 10);

                    if (event.target.closest('.qty-inc')) {
                        qtyEl.textContent = qty + 1;
                        recalcTotals();
                    } else if (event.target.closest('.qty-dec')) {
                        if (qty > 1) {
                            qtyEl.textContent = qty - 1;
                filterProducts();
                recalcTotals();
                        }
                    } else if (event.target.closest('.remove-item')) {
                        item.remove();
                        recalcTotals();
                    }
                });

                // Toggle pilihan metode pembayaran
                document.querySelectorAll('.payment-method').forEach((button) => {
                    button.addEventListener('click', function () {
                        paymentMethod = button.dataset.method;
                        paymentMethodInput.value = paymentMethod;

                        document.querySelectorAll('.payment-method').forEach((other) => {
                            const isActive = other === button;
                            other.classList.toggle('is-active', isActive);
                            other.classList.toggle('border-[#7C593C]', isActive);
                            other.classList.toggle('bg-[#F4EBDF]', isActive);
                            other.classList.toggle('border-[#DBC7B0]', !isActive);
                            other.classList.toggle('bg-white', !isActive);

                            const title = other.querySelector('span');
                            const subtitle = other.querySelectorAll('span')[1];
                            title.classList.toggle('text-[#5E432D]', isActive);
                            title.classList.toggle('text-slate-600', !isActive);
                            subtitle.classList.toggle('text-[#5E432D]/70', isActive);
                            subtitle.classList.toggle('text-slate-400', !isActive);
                        });

                        recalcTotals();
                    });
                });

                // Filter kategori (tabs)
                const tabs = document.querySelectorAll('.category-tab');
                const tabList = document.querySelector('[role="tablist"]');
                const productGrid = document.getElementById('product-grid');
                const cards = () => document.querySelectorAll('.product-card');
                const emptyFilter = document.getElementById('product-empty');
                const searchInput = document.getElementById('menu-search');

                // Pastikan kategori dari kartu menu tetap muncul meski daftar kategori server kosong.
                const categoryCounts = new Map();
                cards().forEach((card) => {
                    const slug = card.dataset.category;
                    const name = card.querySelector('.category-name')?.textContent.trim();
                    if (!slug || !name) return;
                    const current = categoryCounts.get(slug) || { name, count: 0 };
                    current.count++;
                    categoryCounts.set(slug, current);
                });
                categoryCounts.forEach((category, slug) => {
                    if (Array.from(tabList.querySelectorAll('.category-tab')).some((tab) => tab.dataset.category === slug)) return;
                    const tab = document.createElement('button');
                    tab.type = 'button';
                    tab.className = 'category-tab whitespace-nowrap rounded-full border border-[#DBC7B0] bg-white px-4 py-2 text-sm font-medium text-slate-600 transition hover:border-[#B89A79] hover:bg-[#F4EBDF] hover:text-[#5E432D]';
                    tab.dataset.category = slug;
                    tab.setAttribute('role', 'tab');
                    tab.setAttribute('aria-selected', 'false');
                    tab.append(document.createTextNode(category.name + ' '));
                    const count = document.createElement('span');
                    count.className = 'ml-1 text-xs opacity-70';
                    count.textContent = category.count;
                    tab.appendChild(count);
                    tabList.appendChild(tab);
                });

                function filterProducts() {
                    const activeTab = document.querySelector('.category-tab.is-active');
                    const category = activeTab ? activeTab.dataset.category : 'all';
                    const query = (searchInput.value || '').trim().toLowerCase();
                    let visible = 0;

                    cards().forEach((card) => {
                        // Saat mencari, cari di seluruh kategori; tab hanya membatasi katalog tanpa kata kunci.
                        const matchCategory = query !== '' || category === 'all' || card.dataset.category === category;
                        const matchQuery = !query || card.dataset.name.includes(query);
                        const show = matchCategory && matchQuery;
                        card.classList.toggle('hidden', !show);
                        if (show) visible++;
                    });

                    emptyFilter.classList.toggle('hidden', visible > 0);
                }

                // Utamakan coffee-based, lalu gunakan kategori pertama jika kategori itu belum tersedia.
                const defaultTab = document.querySelector('.category-tab[data-category="coffee-based"]')
                    || document.querySelector('.category-tab');
                if (defaultTab) {
                    tabs.forEach((t) => {
                        t.classList.remove('is-active', 'bg-[#7C593C]', 'text-white', 'border-transparent', 'shadow-sm', 'font-semibold');
                        t.classList.add('border-[#DBC7B0]', 'bg-white', 'text-slate-600', 'font-medium');
                        t.setAttribute('aria-selected', 'false');
                    });
                    defaultTab.classList.add('is-active', 'bg-[#7C593C]', 'text-white', 'border-transparent', 'shadow-sm', 'font-semibold');
                    defaultTab.classList.remove('border-[#DBC7B0]', 'bg-white', 'text-slate-600', 'font-medium');
                    defaultTab.setAttribute('aria-selected', 'true');
                }

                tabList.addEventListener('click', function (event) {
                    const tab = event.target.closest('.category-tab');
                    if (!tab) return;
                    tabList.querySelectorAll('.category-tab').forEach((other) => {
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
                    filterProducts();
                });

                searchInput.addEventListener('input', filterProducts);

                // Tombol "Tambah" pada kartu produk
                productGrid.addEventListener('click', function (event) {
                    const button = event.target.closest('.add-to-cart');
                    if (!button || button.disabled) return;
                        const exists = Array.from(cartItemsWrap.querySelectorAll('.cart-item')).find(
                            (item) => item.dataset.id === button.dataset.id
                        );

                        if (exists) {
                            const qtyEl = exists.querySelector('.qty');
                            qtyEl.textContent = parseInt(qtyEl.textContent, 10) + 1;
                            exists.querySelector('.item-controls').classList.remove('hidden');
                            exists.querySelector('.cart-item-toggle').setAttribute('aria-expanded', 'true');
                            exists.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                        } else {
                            const item = document.createElement('div');
                            item.className = 'cart-item rounded-2xl border border-[#E9D9C7] bg-[#FAFAFC] p-3.5';
                            item.dataset.id = button.dataset.id;
                            item.dataset.price = button.dataset.price;
                            item.dataset.name = button.dataset.name;
                            item.dataset.image = button.dataset.image;
                            item.innerHTML =
                                '<div class="flex items-start gap-3">' +
                                    '<img src="' + escapeHtml(button.dataset.image) + '" alt="' + escapeHtml(button.dataset.name) + '" loading="lazy" class="h-14 w-14 shrink-0 rounded-xl object-cover" onerror="this.onerror=null;this.src=\'' + escapeHtml(FALLBACK_IMAGE) + '\'">' +
                                    '<button type="button" class="cart-item-toggle min-w-0 flex-1 text-left" aria-expanded="true">' +
                                        '<p class="text-sm font-bold text-[#3D2C1E]">' + escapeHtml(button.dataset.name) + '</p>' +
                                        '<p class="mt-0.5 text-xs leading-relaxed text-slate-500">Tanpa catatan khusus</p>' +
                                    '</button>' +
                                    '<p class="item-price shrink-0 text-sm font-extrabold text-[#3D2C1E]"></p>' +
                                '</div>' +
                                '<div class="item-controls mt-3 flex items-center justify-between gap-3">' +
                                    '<div class="flex items-center gap-1 rounded-full border border-[#DBC7B0] bg-white p-1">' +
                                        '<button type="button" class="qty-dec grid h-7 w-7 place-items-center rounded-full text-[#5E432D] transition hover:bg-[#E9D9C7]" aria-label="Kurangi jumlah">&minus;</button>' +
                                        '<span class="qty w-6 text-center text-sm font-bold text-[#3D2C1E]">1</span>' +
                                        '<button type="button" class="qty-inc grid h-7 w-7 place-items-center rounded-full text-[#5E432D] transition hover:bg-[#E9D9C7]" aria-label="Tambah jumlah">+</button>' +
                                    '</div>' +
                                    '<button type="button" class="remove-item inline-flex items-center gap-1 text-xs font-semibold text-red-500 transition hover:text-red-600">Hapus</button>' +
                                '</div>';
                            cartItemsWrap.appendChild(item);
                        }

                        recalcTotals();
                });

                // Poll database changes so open customer pages receive new or updated menu data.
                const escapeAttribute = escapeHtml;
                const menuCardMarkup = (menu) => {
                    const available = menu.is_available && menu.stock > 0;
                    const category = menu.category || { name: 'Menu', slug: '' };
                    return '<article class="product-card group flex flex-col overflow-hidden rounded-2xl border border-[#E9D9C7] bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-[0_16px_40px_rgba(61,44,30,0.10)]" data-category="' + escapeAttribute(category.slug) + '" data-name="' + escapeAttribute(menu.name.toLowerCase()) + '">' +
                        '<div class="relative aspect-square w-full overflow-hidden bg-[#F4EBDF]"><img src="' + escapeAttribute(menu.image_url) + '" alt="' + escapeAttribute(menu.name) + '" loading="lazy" class="h-full w-full object-cover" onerror="this.onerror=null;this.src=\'' + escapeAttribute(FALLBACK_IMAGE) + '\'">' +
                        (available ? '' : '<div class="availability-overlay absolute inset-0 grid place-items-center bg-black/45 backdrop-blur-[1px]"><span class="rounded-full bg-red-500 px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-white shadow-md">Habis</span></div>') + '</div>' +
                        '<div class="flex flex-1 flex-col p-4"><div class="flex items-start justify-between gap-3"><h3 class="text-sm font-bold text-[#3D2C1E] sm:text-base">' + escapeHtml(menu.name) + '</h3><span class="category-name mt-0.5 shrink-0 rounded-full bg-[#F4EBDF] px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#5E432D]">' + escapeHtml(category.name) + '</span></div>' +
                        '<p class="menu-description mt-1.5 line-clamp-2 text-xs leading-relaxed text-slate-500 sm:text-sm">' + escapeHtml(menu.description || 'Menu pilihan HQ Coffee & Bites.') + '</p>' +
                        '<div class="mt-auto flex items-center justify-between gap-3 pt-4"><div><p class="menu-price text-base font-extrabold tracking-tight text-[#3D2C1E]">' + formatRupiah(menu.price) + '</p><p class="menu-stock mt-0.5 text-[11px] font-medium ' + (available ? 'text-[#059669]' : 'text-red-500') + '">' + (available ? 'Stok ' + menu.stock : 'Stok habis') + '</p></div>' +
                        '<button type="button" class="add-to-cart inline-flex items-center gap-1 rounded-full bg-[#7C593C] px-4 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-[#5E432D] active:scale-95 disabled:cursor-not-allowed disabled:bg-slate-300 disabled:hover:bg-slate-300 sm:text-sm" data-id="' + menu.id + '" data-name="' + escapeAttribute(menu.name) + '" data-price="' + menu.price + '" data-image="' + escapeAttribute(menu.image_url) + '"' + (available ? '' : ' disabled') + '>Tambah</button></div></div></article>';
                };

                function refreshCatalog(catalog) {
                    const allCount = tabList.querySelector('.category-tab[data-category="all"] span');
                    if (allCount) allCount.textContent = catalog.menus.length;

                    catalog.categories.forEach((category) => {
                        let tab = Array.from(tabList.querySelectorAll('.category-tab')).find((item) => item.dataset.category === category.slug);
                        if (!tab) {
                            tab = document.createElement('button');
                            tab.type = 'button';
                            tab.className = 'category-tab whitespace-nowrap rounded-full border border-[#DBC7B0] bg-white px-4 py-2 text-sm font-medium text-slate-600 transition hover:border-[#B89A79] hover:bg-[#F4EBDF] hover:text-[#5E432D]';
                            tab.dataset.category = category.slug;
                            tab.setAttribute('role', 'tab');
                            tab.setAttribute('aria-selected', 'false');
                            tab.textContent = category.name + ' ';
                            const count = document.createElement('span');
                            count.className = 'ml-1 text-xs opacity-70';
                            tab.appendChild(count);
                            tabList.appendChild(tab);
                        }
                        const count = tab.querySelector('span');
                        if (count) count.textContent = category.menus_count;
                    });

                    const currentIds = new Set(catalog.menus.map((menu) => String(menu.id)));
                    document.querySelectorAll('#product-grid .product-card').forEach((card) => {
                        const button = card.querySelector('.add-to-cart');
                        if (!currentIds.has(button.dataset.id)) {
                            cartItemsWrap.querySelector('.cart-item[data-id="' + button.dataset.id + '"]')?.remove();
                            card.remove();
                        }
                    });

                    catalog.menus.forEach((menu) => {
                        let button = document.querySelector('#product-grid .add-to-cart[data-id="' + menu.id + '"]');
                        if (!button) {
                            document.querySelector('#product-grid .col-span-full')?.remove();
                            document.getElementById('product-grid').insertAdjacentHTML('beforeend', menuCardMarkup(menu));
                            button = document.querySelector('#product-grid .add-to-cart[data-id="' + menu.id + '"]');
                        }
                        const card = button.closest('.product-card');
                        const category = menu.category || { name: 'Menu', slug: '' };
                        card.dataset.category = category.slug;
                        card.dataset.name = menu.name.toLowerCase();
                        button.dataset.name = menu.name;
                        button.dataset.price = menu.price;
                        button.dataset.image = menu.image_url;
                        const available = menu.is_available && menu.stock > 0;
                        button.disabled = !available;
                        card.querySelector('h3').textContent = menu.name;
                        card.querySelector('.category-name').textContent = category.name;
                        card.querySelector('.menu-description').textContent = menu.description || 'Menu pilihan HQ Coffee & Bites.';
                        card.querySelector('.menu-price').textContent = formatRupiah(menu.price);
                        card.querySelector('.menu-stock').textContent = available ? 'Stok ' + menu.stock : 'Stok habis';
                        card.querySelector('.menu-stock').className = 'menu-stock mt-0.5 text-[11px] font-medium ' + (available ? 'text-[#059669]' : 'text-red-500');
                        const image = card.querySelector('img');
                        image.src = menu.image_url;
                        image.alt = menu.name;
                        let overlay = card.querySelector('.availability-overlay');
                        if (!available && !overlay) {
                            card.querySelector('.relative.aspect-square').insertAdjacentHTML('beforeend', '<div class="availability-overlay absolute inset-0 grid place-items-center bg-black/45 backdrop-blur-[1px]"><span class="rounded-full bg-red-500 px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-white shadow-md">Habis</span></div>');
                        } else if (available && overlay) overlay.remove();

                        const cartItem = cartItemsWrap.querySelector('.cart-item[data-id="' + menu.id + '"]');
                        if (cartItem) {
                            const qty = Number(cartItem.querySelector('.qty').textContent);
                            if (!available) cartItem.remove();
                            else {
                                cartItem.dataset.price = menu.price;
                                cartItem.dataset.name = menu.name;
                                cartItem.dataset.image = menu.image_url;
                                cartItem.querySelector('.cart-item-toggle p').textContent = menu.name;
                                cartItem.querySelector('img').src = menu.image_url;
                                if (qty > menu.stock) cartItem.querySelector('.qty').textContent = menu.stock;
                            }
                        }
                    });
                    const expectedOrder = catalog.menus.map((menu) => String(menu.id));
                    const currentOrder = Array.from(productGrid.querySelectorAll('.add-to-cart')).map((button) => button.dataset.id);
                    if (expectedOrder.join(',') !== currentOrder.join(',')) {
                        expectedOrder.forEach((id) => {
                            const card = productGrid.querySelector('.add-to-cart[data-id="' + id + '"]')?.closest('.product-card');
                            if (card) productGrid.appendChild(card);
                        });
                    }
                    recalcTotals();
                    filterProducts();
                }

                let catalogRequestPending = false;
                async function pollCatalog() {
                    if (catalogRequestPending || document.hidden) return;
                    catalogRequestPending = true;
                    const controller = new AbortController();
                    const timeout = window.setTimeout(() => controller.abort(), 10000);
                    try {
                        const response = await fetch(catalogUrl, {
                            headers: { 'Accept': 'application/json' },
                            cache: 'no-store',
                            signal: controller.signal,
                        });
                        if (!response.ok) throw new Error('Katalog belum dapat diperbarui.');
                        const catalog = await response.json();
                        if (!Array.isArray(catalog.menus) || !Array.isArray(catalog.categories)) {
                            throw new Error('Data katalog tidak valid.');
                        }
                        refreshCatalog(catalog);
                    } catch (error) {
                        // Retry silently so a temporary catalog outage does not interrupt ordering.
                    } finally {
                        window.clearTimeout(timeout);
                        catalogRequestPending = false;
                    }
                }
                // Perubahan menu kasir terlihat dalam beberapa detik pada halaman pelanggan.
                pollCatalog();
                window.setInterval(pollCatalog, 3000);

                // Tombol combo banner
                document.getElementById('combo-button').addEventListener('click', function () {
                    this.disabled = true;
                    this.classList.add('opacity-80');
                    this.lastChild.textContent = ' Combo Ditambahkan! ';
                    setTimeout(() => {
                        this.disabled = false;
                        this.classList.remove('opacity-80');
                        this.lastChild.textContent = ' Tambah Combo (Rp 42.000) ';
                    }, 1800);
                });

                // Tombol panggil staff
                document.getElementById('call-staff').addEventListener('click', function () {
                    this.disabled = true;
                    this.textContent = 'Memanggil...';
                    this.classList.add('opacity-70');
                    setTimeout(() => {
                        this.textContent = 'Staff Dalam Perjalanan';
                        setTimeout(() => {
                            this.disabled = false;
                            this.textContent = 'Panggil';
                            this.classList.remove('opacity-70');
                        }, 2500);
                    }, 1200);
                });

                // Tombol checkout utama
                checkoutButton.addEventListener('click', async function () {
                    const items = Array.from(cartItemsWrap.querySelectorAll('.cart-item'))
                        .map((item) => ({
                            menu_id: Number(item.dataset.id),
                            qty: Number(item.querySelector('.qty').textContent),
                        }))
                        .filter((item) => Number.isInteger(item.menu_id) && item.menu_id > 0 && item.qty > 0);

                    if (items.length === 0) {
                        return;
                    }

                    if (orderType === 'dine_in' && (!Number.isInteger(TABLE_NUMBER) || TABLE_NUMBER < 1 || TABLE_NUMBER > TABLE_COUNT)) {
                        alert('Nomor meja tidak valid. Silakan pindai ulang QR Code di meja.');
                        return;
                    }

                    const note = document.getElementById('order-note').value.trim();

                    tableNumberInput.value = orderType === 'dine_in' ? String(TABLE_NUMBER) : '';
                    paymentMethodInput.value = paymentMethod;
                    orderNoteInput.value = note;
                    orderItemsInput.value = JSON.stringify(items);

                    const originalLabel = checkoutLabel.textContent;
                    checkoutButton.disabled = true;
                    checkoutLabel.textContent = 'Memproses pesanan...';

                    try {
                        const response = await fetch(orderForm.action, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': orderForm.querySelector('input[name="_token"]').value,
                            },
                            body: JSON.stringify({
                                order_type: '{{ $orderType }}',
                                table_number: '{{ $orderType }}' === 'dine_in' ? TABLE_NUMBER : null,
                                payment_method: paymentMethod,
                                note: note || null,
                                items: items,
                            }),
                        });

                        const payload = await response.json();

                        if (!response.ok) {
                            throw new Error(payload.message || 'Gagal membuat pesanan.');
                        }

                        window.location.href = payload.redirect;
                    } catch (error) {
                        alert(error.message || 'Terjadi kesalahan. Silakan coba lagi.');
                        checkoutButton.disabled = false;
                        checkoutLabel.textContent = originalLabel;
                    }
                });

                filterProducts();
                recalcTotals();
            });
        </script>
    </body>
</html>
