<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Update Stok Menu — HQ Coffee & Bites</title>

        <script>document.documentElement.classList.add('js');</script>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    @php
        $hiddenLow = 0;
    @endphp

    <body class="min-h-screen overflow-x-hidden bg-[#FAFAFC] font-sans text-slate-600 antialiased">
        <a href="javascript:history.back()"
           class="fixed top-4 left-4 z-50 inline-flex items-center gap-2 rounded-xl border border-[#DBC7B0] bg-white px-3 py-2 text-sm font-medium text-slate-600 shadow-sm hover:bg-[#F4EBDF] transition">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M19 12H5M12 19l-7-7 7-7" />
            </svg>
            Kembali
        </a>

        {{-- ===================== TOPBAR ===================== --}}
        <header class="border-b border-[#E9D9C7] bg-white">
            <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-5 py-3 sm:px-6 lg:px-8">
                <a href="#" class="flex items-center gap-2.5">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-[#7C593C] text-white shadow-md shadow-[#7C593C]/30">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 8h12v5a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4V8Z" />
                            <path d="M16 9h1.5a2.5 2.5 0 0 1 0 5H16" />
                            <path d="M7 4.5v1.5M10 3.5v2.5M13 4.5v1.5" />
                        </svg>
                    </span>
                    <span class="leading-tight">
                        <span class="block text-sm font-bold text-[#3D2C1E]">HQ Coffee &amp; Bites</span>
                        <span class="block text-[10px] font-semibold uppercase tracking-wider text-[#5E432D]">Kasir &amp; Operasional</span>
                    </span>
                </a>

                <div class="flex items-center gap-3">
                    <a href="{{ route('kasir-order-monitor') }}" class="hidden items-center gap-1.5 rounded-full border border-[#DBC7B0] bg-white px-4 py-1.5 text-xs font-semibold text-[#3D2C1E] transition hover:border-[#B89A79] hover:bg-[#F4EBDF] sm:inline-flex">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                        Order Monitor
                    </a>
                    <button type="button" class="rounded-full bg-[#7C593C] px-4 py-1.5 text-xs font-semibold text-white transition hover:bg-[#5E432D]">
                        Tutup Shift
                    </button>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-full border border-[#DBC7B0] bg-white px-4 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600">
                            Keluar
                        </button>
                    </form>
                    <div class="flex items-center gap-2.5 rounded-full bg-[#F4EBDF] py-1 pl-1 pr-3">
                        <span class="grid h-7 w-7 place-items-center rounded-full bg-[#7C593C] text-white">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="8" r="4" />
                                <path d="M4 21a8 8 0 0 1 16 0" />
                            </svg>
                        </span>
                        <span class="hidden text-right leading-tight sm:block">
                            <span class="block text-xs font-semibold text-[#3D2C1E]">{{ auth()->user()->name }}</span>
                            <span class="block text-[10px] text-slate-500">Kasir</span>
                        </span>
                    </div>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-6xl px-5 py-8 sm:px-6 lg:px-8">
            {{-- ===================== JUDUL ===================== --}}
            <div class="reveal flex items-center gap-2">
                <span class="rounded-full bg-[#E9D9C7] px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-[#5E432D]">Inventaris Live Menu</span>
                <span class="text-xs text-slate-500">Terminal Kasir v2.4</span>
            </div>
            <h1 class="reveal mt-3 text-4xl font-bold tracking-tight text-[#3D2C1E] sm:text-5xl" style="--reveal-delay: 80ms">Update Stok Menu</h1>
            <p class="reveal mt-3 max-w-md text-sm leading-relaxed text-slate-500" style="--reveal-delay: 160ms">
                Perubahan menu tersimpan di database dan muncul otomatis pada halaman pemesanan pelanggan dalam maksimal 30 detik.
            </p>

            {{-- Status bar --}}
            <div class="mt-5 flex flex-wrap items-center gap-x-4 gap-y-2 rounded-2xl border border-[#E9D9C7] bg-[#F4EBDF] px-4 py-2.5 text-xs">
                <span class="inline-flex items-center gap-1.5 font-semibold text-[#5E432D]"><span class="h-1.5 w-1.5 rounded-full bg-[#7C593C]"></span>Online System</span>
                <span class="text-slate-600"><b class="text-[#3D2C1E]">{{ $totalCatalog }}</b> Menu Terdaftar</span>
                <span class="inline-flex items-center gap-1.5 text-slate-600"><span class="h-1.5 w-1.5 rounded-full bg-[#7C593C]"></span><b id="bar-low" class="text-[#3D2C1E]">0</b> Menipis</span>
                <span class="inline-flex items-center gap-1.5 text-slate-600"><span class="h-1.5 w-1.5 rounded-full bg-red-500"></span><b id="bar-out" class="text-red-600">0</b> Habis</span>
            </div>

            {{-- ===================== KARTU RINGKASAN ===================== --}}
            <section class="reveal stagger mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4" aria-label="Ringkasan stok">
                <article class="rounded-2xl border border-[#E9D9C7] bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Total Menu Aktif</p>
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-[#E9D9C7] text-[#5E432D]">
                            <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 3v8a2 2 0 0 0 2 2v8M5 3v5M9 3v5M17 21V3c-2 2-3 5-3 8h3" /></svg>
                        </span>
                    </div>
                    <p class="mt-4 flex items-baseline gap-1.5"><span class="text-4xl font-bold text-[#3D2C1E]">{{ $totalCatalog }}</span><span class="text-sm text-slate-600">Item Katalog</span></p>
                    <p class="mt-2 inline-flex items-center gap-1 text-xs font-medium text-[#5E432D]">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9" /><path d="m9 12 2 2 4-4" /></svg>
                        Semua kategori aktif
                    </p>
                </article>

                <article class="rounded-2xl border border-[#E9D9C7] bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Stok Tersedia Normal</p>
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-[#E9D9C7] text-[#5E432D]">
                            <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9" /><path d="m9 12 2 2 4-4" /></svg>
                        </span>
                    </div>
                    <p class="mt-4 flex items-baseline gap-1.5"><span id="card-normal" class="text-4xl font-bold text-[#3D2C1E]">0</span><span class="text-sm text-slate-600">Menu (Aman)</span></p>
                    <div class="mt-3 h-1.5 w-full overflow-hidden rounded-full bg-[#E9D9C7]">
                        <div id="card-normal-bar" class="h-full rounded-full bg-[#7C593C] transition-all duration-300" style="width: 0%"></div>
                    </div>
                </article>

                <article class="rounded-2xl border border-[#E9D9C7] bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Peringatan Menipis</p>
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-[#E9D9C7] text-[#5E432D]">
                            <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 9v4m0 4h.01M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z" /></svg>
                        </span>
                    </div>
                    <p class="mt-4 flex items-baseline gap-1.5"><span id="card-low" class="text-4xl font-bold text-[#5E432D]">0</span><span class="text-sm text-slate-600">Perlu Restock</span></p>
                    <p class="mt-2 text-xs font-medium text-[#5E432D]"><span class="font-bold">!</span> Di bawah batas minimum (&lt; 5)</p>
                </article>

                <article class="rounded-2xl border border-[#E9D9C7] bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Stok Habis (Sold Out)</p>
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-red-50 text-red-500">
                            <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9" /><path d="m5.6 5.6 12.8 12.8" /></svg>
                        </span>
                    </div>
                    <p class="mt-4 flex items-baseline gap-1.5"><span id="card-out" class="text-4xl font-bold text-red-600">0</span><span class="text-sm text-slate-600">Terkunci QR</span></p>
                    <p id="card-out-names" class="mt-2 truncate text-xs font-medium text-red-600">—</p>
                </article>
            </section>

            {{-- ===================== PENCARIAN & FILTER ===================== --}}
            <section class="mt-6 rounded-2xl border border-[#E9D9C7] bg-white p-4 shadow-sm">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <label class="relative block w-full sm:max-w-sm">
                        <span class="sr-only">Cari menu</span>
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7" /><path d="m20 20-3.5-3.5" /></svg>
                        <input id="search" type="search" placeholder="Cari nama menu, barcode, atau SKU..." class="w-full rounded-xl border-0 bg-[#F4EBDF] py-2.5 pl-9 pr-12 text-sm text-[#3D2C1E] placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#7C593C]/40">
                        <kbd class="absolute right-3 top-1/2 -translate-y-1/2 rounded bg-white px-1.5 py-0.5 text-[10px] font-semibold text-slate-400">⌘K</kbd>
                    </label>

                    <a href="{{ route('admin.menus.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#7C593C] px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-[#7C593C]/25 transition hover:bg-[#5E432D]">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9" /><path d="M12 8v8M8 12h8" /></svg>
                            Tambah Menu
                    </a>
                </div>

                <div class="mt-3 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div id="category-filters" class="flex flex-wrap gap-2">
                        <button type="button" data-category="all"
                            class="cat-btn rounded-full px-3.5 py-1.5 text-xs font-semibold transition bg-[#7C593C] text-white">
                            Semua Kategori ({{ $totalCatalog }})
                        </button>
                        @foreach ($categories as $category)
                            <button type="button" data-category="{{ $category->slug }}"
                                class="cat-btn rounded-full px-3.5 py-1.5 text-xs font-semibold transition bg-[#F4EBDF] text-[#5E432D] hover:bg-[#E1CEB8]">
                                {{ $category->name }} ({{ $category->menus_count }})
                            </button>
                        @endforeach
                    </div>
                    <label class="flex items-center gap-2 text-xs text-slate-500">
                        Status:
                        <select id="status-filter" class="rounded-full border-0 bg-[#F4EBDF] py-1.5 pl-3 pr-8 text-xs font-semibold text-[#3D2C1E] focus:outline-none focus:ring-2 focus:ring-[#7C593C]/40">
                            <option value="all">Semua Status</option>
                            <option value="ok">Tersedia</option>
                            <option value="low">Menipis</option>
                            <option value="out">Sold Out</option>
                        </select>
                    </label>
                </div>
            </section>

            {{-- ===================== TABEL STOK ===================== --}}
            <section class="mt-6 overflow-hidden rounded-2xl border border-[#E9D9C7] bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <div class="min-w-[760px]">
                        <div class="grid grid-cols-[2.2fr_1fr_1.3fr_1.4fr] items-center border-b border-[#E9D9C7] bg-[#F4EBDF] px-5 py-3 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                            <span>Informasi Produk &amp; Harga</span>
                            <span class="text-center">Status</span>
                            <span class="text-center">Stok Terbuka</span>
                            <span class="text-right">Aksi QR &amp; Kasir</span>
                        </div>

                        <ul id="stock-list" class="divide-y divide-[#EADCC9]">
                            @foreach ($menus as $m)
                                @php($isOut = ! $m->is_available || $m->stock <= 0)
                                <li class="stock-row grid grid-cols-[2.2fr_1fr_1.3fr_1.4fr] items-center px-5 py-3 transition-colors"
                                    data-id="{{ $m->id }}"
                                    data-name="{{ $m->name }}"
                                    data-sku="HQ-{{ str_pad((string) $m->id, 3, '0', STR_PAD_LEFT) }}"
                                    data-category="{{ $m->category?->slug ?? '' }}"
                                    data-stock="{{ $m->stock }}"
                                    data-qr="{{ $m->is_available ? '1' : '0' }}">

                                    {{-- Produk --}}
                                    <div class="flex items-center gap-3">
                                        <div class="relative grid h-10 w-10 shrink-0 place-items-center overflow-hidden rounded-lg bg-gradient-to-b from-[#EFE3D3] to-[#F8F0E5] text-[#5E432D]/40">
                                            <img src="{{ $m->image_url }}"
                                                 alt="{{ $m->name }}"
                                                 loading="lazy"
                                                 class="absolute inset-0 h-full w-full object-cover"
                                                 onerror="this.onerror=null;this.src='{{ asset('images/no-image.png') }}'">
                                            @if ($isOut)
                                                <span class="absolute inset-0 grid place-items-center bg-black/55 text-[8px] font-bold uppercase tracking-wide text-white">
                                                    Habis
                                                </span>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <p class="flex items-center gap-1.5 text-sm font-semibold text-[#3D2C1E]">
                                                <span class="truncate">{{ $m->name }}</span>
                                            </p>
                                            <p class="text-[11px] text-slate-500">{{ $m->category?->name ?? 'Menu' }} • SKU: HQ-{{ str_pad((string) $m->id, 3, '0', STR_PAD_LEFT) }}</p>
                                            <p class="text-[11px] font-bold text-[#5E432D]">Rp {{ number_format((float) $m->price, 0, ',', '.') }}</p>
                                        </div>
                                    </div>

                                    {{-- Status --}}
                                    <div class="text-center">
                                        <span class="status-badge inline-block rounded-full px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide"></span>
                                    </div>

                                    {{-- Stok --}}
                                    <div class="flex items-center justify-center gap-2">
                                        <button type="button" class="btn-minus grid h-6 w-6 place-items-center rounded-full border border-[#DBC7B0] text-slate-600 transition hover:bg-[#F4EBDF]" aria-label="Kurangi stok {{ $m->name }}">−</button>
                                        <div class="w-14 rounded-lg border border-[#DBC7B0] bg-white py-1 text-center">
                                            <span class="stock-value block text-base font-bold leading-none text-[#3D2C1E]">0</span>
                                            <span class="block text-[9px] text-slate-400">porsi</span>
                                        </div>
                                        <button type="button" class="btn-plus grid h-6 w-6 place-items-center rounded-full border border-[#DBC7B0] text-slate-600 transition hover:bg-[#F4EBDF]" aria-label="Tambah stok {{ $m->name }}">+</button>
                                    </div>

                                    {{-- Aksi --}}
                                    <div class="flex items-center justify-end gap-2.5">
                                        <button type="button" class="quick-restock hidden rounded-md bg-[#E9D9C7] px-2 py-1 text-[10px] font-bold text-[#5E432D] transition hover:bg-[#D1B99D]" data-amount="10">+10 Restock</button>
                                        <button type="button" class="quick-open hidden rounded-md bg-[#7C593C] px-2 py-1 text-[10px] font-bold text-white transition hover:bg-[#5E432D]" data-amount="3">Buka (+3)</button>

                                        <div class="flex flex-col items-center gap-0.5">
                                            <button type="button" role="switch" aria-checked="false" class="qr-switch relative h-5 w-9 rounded-full bg-slate-200 transition-colors" aria-label="Buka di QR {{ $m->name }}">
                                                <span class="absolute left-0.5 top-0.5 h-4 w-4 rounded-full bg-white shadow transition-transform"></span>
                                            </button>
                                            <span class="qr-label text-[9px] text-slate-500">Buka di QR</span>
                                        </div>

                                        <a href="{{ route('admin.menus.edit', $m) }}" title="Edit menu {{ $m->name }}" class="grid h-6 w-6 place-items-center rounded-full border border-[#DBC7B0] text-slate-500 transition hover:bg-[#F4EBDF] hover:text-[#5E432D]" aria-label="Edit {{ $m->name }}">
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9" /><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z" /></svg>
                                        </a>

                                        <form method="POST" action="{{ route('admin.menus.destroy', $m) }}" data-confirm-delete data-menu-name="{{ $m->name }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="grid h-6 w-6 place-items-center rounded-full border border-red-200 text-red-500 transition hover:bg-red-50" aria-label="Hapus {{ $m->name }}">
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v6m6-6v6" /></svg>
                                            </button>
                                        </form>

                                        <button type="button" class="btn-save grid h-6 w-6 place-items-center rounded-full border border-[#DBC7B0] text-[#5E432D] transition hover:bg-[#F4EBDF]" aria-label="Simpan {{ $m->name }}">
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10" /></svg>
                                        </button>
                                    </div>
                                </li>
                            @endforeach
                        </ul>

                        <p id="empty-state" class="hidden px-5 py-10 text-center text-sm text-slate-500">Tidak ada menu yang cocok. Ubah kata kunci atau filter.</p>
                    </div>
                </div>

                {{-- Pagination --}}
                <div class="flex flex-col items-center justify-between gap-3 border-t border-[#E9D9C7] bg-[#F4EBDF] px-5 py-3 text-xs text-slate-500 sm:flex-row">
                    <p>Menampilkan <span id="shown-count">{{ $menus->count() }}</span> dari {{ $totalCatalog }} Menu Terdaftar</p>
                    @if (auth()->user()->role === 'owner')
                        <a href="{{ route('admin.menus.index') }}" class="rounded-md bg-white px-2.5 py-1 font-semibold text-[#3D2C1E] shadow-sm transition hover:bg-[#F4EBDF]">
                            Kelola Semua Menu
                        </a>
                    @endif
                </div>
            </section>

            {{-- Info koneksi QR --}}
            <p id="stock-feedback" class="mt-3 hidden rounded-xl px-4 py-3 text-sm font-semibold" role="status" aria-live="polite"></p>

            <aside class="mt-4 flex items-start gap-3 rounded-2xl border border-[#DBC7B0] bg-[#F4EBDF] p-4">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#7C593C] text-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2M8 12h8" /></svg>
                </span>
                <div>
                    <p class="text-sm font-bold text-[#3D2C1E]">Sinkronisasi Katalog Pelanggan</p>
                    <p class="mt-0.5 text-xs leading-relaxed text-slate-600">Item dengan stok '0' atau switch OFF otomatis diberi label abu-abu "Habis" pada HP tamu meja 1–19.</p>
                </div>
            </aside>
        </main>

        {{-- ===================== FOOTER ===================== --}}
        <footer class="mt-10 border-t border-[#E9D9C7] bg-white">
            <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-2 px-5 py-4 text-[11px] text-slate-500 sm:flex-row sm:px-6 lg:px-8">
                <p><span class="mr-2 font-bold text-[#5E432D]">HQ</span>© {{ date('Y') }} HQ Coffee &amp; Bites. Terminal Operasional &amp; Kasir Terpadu v2.4</p>
                <p class="flex items-center gap-3">
                    <span>Status Jaringan: Optimal</span>
                    <span>•</span>
                    <span>Thermal Printer: Terhubung</span>
                    <span>•</span>
                    <span>Support Kasir: ext 104</span>
                </p>
            </div>
        </footer>

        {{-- ===================== SCRIPT ===================== --}}
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const LOW_LIMIT = 5;                       // stok <= 5 dianggap menipis
                const TOTAL = {{ $totalCatalog }};
                const HIDDEN_LOW = {{ $hiddenLow }};       // menipis di halaman lain
                const rows = Array.from(document.querySelectorAll('.stock-row'));
                const q = (id) => document.getElementById(id);
                const inventoryUrl = @json(route('api.menus.inventory', ['menu' => '__MENU__']));
                const csrfToken = @json(csrf_token());

                let activeCategory = 'all';

                const state = (stock, qr) => (stock <= 0 || !qr ? 'out' : stock <= LOW_LIMIT ? 'low' : 'ok');

                function renderRow(row) {
                    const stock = parseInt(row.dataset.stock, 10);
                    const qr = row.dataset.qr === '1';
                    const st = state(stock, qr);

                    row.dataset.state = st;
                    row.querySelector('.stock-value').textContent = stock;
                    row.classList.toggle('bg-red-50/60', st === 'out');

                    const badge = row.querySelector('.status-badge');
                    badge.className = 'status-badge inline-block rounded-full px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide ' +
                        (st === 'out' ? 'bg-orange-100 text-orange-600' : 'bg-[#E9D9C7] text-[#5E432D]');
                    badge.textContent = st === 'out' ? 'Sold Out' : st === 'low' ? 'Sisa ' + stock : 'Tersedia';

                    row.querySelector('.stock-value').classList.toggle('text-red-600', stock === 0);

                    const sw = row.querySelector('.qr-switch');
                    sw.setAttribute('aria-checked', qr ? 'true' : 'false');
                    sw.classList.toggle('bg-[#7C593C]', qr);
                    sw.classList.toggle('bg-slate-200', !qr);
                    sw.firstElementChild.classList.toggle('translate-x-4', qr);

                    const label = row.querySelector('.qr-label');
                    label.textContent = qr ? 'Buka di QR' : 'Terkunci QR';
                    label.classList.toggle('text-red-500', !qr);

                    row.querySelector('.quick-restock').classList.toggle('hidden', st !== 'low');
                    row.querySelector('.quick-open').classList.toggle('hidden', stock !== 0);
                }

                function renderSummary() {
                    const states = rows.map((r) => r.dataset.state);
                    const out = states.filter((s) => s === 'out').length;
                    const low = states.filter((s) => s === 'low').length + HIDDEN_LOW;
                    const normal = TOTAL - out - low;

                    q('bar-low').textContent = low;
                    q('bar-out').textContent = out;
                    q('card-low').textContent = low;
                    q('card-out').textContent = out;
                    q('card-normal').textContent = normal;
                    q('card-normal-bar').style.width = (TOTAL > 0 ? Math.round((normal / TOTAL) * 100) : 0) + '%';

                    const names = rows.filter((r) => r.dataset.state === 'out').map((r) => r.dataset.name);
                    q('card-out-names').textContent = names.length ? names.join(', ') : 'Tidak ada';
                }

                function applyFilters() {
                    const term = q('search').value.trim().toLowerCase();
                    const status = q('status-filter').value;
                    let shown = 0;

                    rows.forEach((row) => {
                        const matchText = !term || row.dataset.name.toLowerCase().includes(term) || row.dataset.sku.toLowerCase().includes(term);
                        const matchCat = activeCategory === 'all' || row.dataset.category === activeCategory;
                        const matchStatus = status === 'all' || row.dataset.state === status;
                        const visible = matchText && matchCat && matchStatus;
                        row.classList.toggle('hidden', !visible);
                        if (visible) shown++;
                    });

                    q('shown-count').textContent = shown;
                    q('empty-state').classList.toggle('hidden', shown > 0);
                }

                function update(row, stock, qr) {
                    row.dataset.stock = Math.max(0, stock);
                    if (qr !== undefined) row.dataset.qr = qr ? '1' : '0';
                    renderRow(row);
                    renderSummary();
                    applyFilters();
                }

                function feedback(message, failed = false) {
                    const target = q('stock-feedback');
                    target.textContent = message;
                    target.className = 'mt-3 rounded-xl px-4 py-3 text-sm font-semibold ' + (failed ? 'bg-red-50 text-red-700' : 'bg-emerald-50 text-emerald-700');
                }

                // Simpan stok dan status ke database agar hasilnya langsung berlaku untuk pelanggan.
                async function saveRow(row, button = null) {
                    const original = button?.innerHTML;
                    if (button) {
                        button.disabled = true;
                        button.textContent = '…';
                    }

                    try {
                        const response = await fetch(inventoryUrl.replace('__MENU__', row.dataset.id), {
                            method: 'PATCH',
                            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                            body: JSON.stringify({ stock: Number(row.dataset.stock), is_available: row.dataset.qr === '1' }),
                        });
                        const payload = await response.json();
                        if (!response.ok) throw new Error(payload.message || 'Gagal menyimpan perubahan menu.');
                        update(row, payload.stock, payload.is_available);
                        feedback('Perubahan menu berhasil disimpan.');
                        return true;
                    } catch (error) {
                        feedback(error.message || 'Koneksi gagal. Coba simpan kembali.', true);
                        return false;
                    } finally {
                        if (button) {
                            button.disabled = false;
                            button.innerHTML = original;
                        }
                    }
                }

                rows.forEach((row) => {
                    const stock = () => parseInt(row.dataset.stock, 10);

                    row.querySelector('.btn-plus').addEventListener('click', () => update(row, stock() + 1));
                    row.querySelector('.btn-minus').addEventListener('click', () => update(row, stock() - 1));

                    row.querySelector('.qr-switch').addEventListener('click', async () => {
                        const previous = row.dataset.qr;
                        update(row, stock(), previous !== '1');
                        if (! (await saveRow(row))) update(row, stock(), previous === '1');
                    });

                    [['.quick-restock'], ['.quick-open']].forEach(([sel]) => {
                        const btn = row.querySelector(sel);
                        btn.addEventListener('click', async () => {
                            const previousStock = stock();
                            const previousQr = row.dataset.qr;
                            update(row, stock() + parseInt(btn.dataset.amount, 10), true);
                            if (! (await saveRow(row, btn))) update(row, previousStock, previousQr === '1');
                        });
                    });

                    row.querySelector('.btn-save').addEventListener('click', function () { saveRow(row, this); });

                    renderRow(row);
                });

                document.querySelectorAll('.cat-btn').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        activeCategory = btn.dataset.category;
                        document.querySelectorAll('.cat-btn').forEach((b) => {
                            const on = b === btn;
                            b.classList.toggle('bg-[#7C593C]', on);
                            b.classList.toggle('text-white', on);
                            b.classList.toggle('bg-[#F4EBDF]', !on);
                            b.classList.toggle('text-[#5E432D]', !on);
                        });
                        applyFilters();
                    });
                });

                q('search').addEventListener('input', applyFilters);
                q('status-filter').addEventListener('change', applyFilters);

                document.addEventListener('keydown', (e) => {
                    if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
                        e.preventDefault();
                        q('search').focus();
                    }
                });

                renderSummary();
                applyFilters();
            });
        </script>

        @if (session('status'))
            <div id="action-toast" class="action-popup fixed left-1/2 top-1/2 z-[100] flex w-[min(90vw,24rem)] items-start gap-3 rounded-2xl border border-emerald-200 bg-white p-5 text-[#3D2C1E] shadow-[0_18px_50px_rgba(61,44,30,0.18)]" role="status" aria-live="polite">
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-emerald-100 text-emerald-700"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6" /></svg></span>
                <div class="min-w-0 flex-1 pt-0.5"><p class="text-sm font-bold">Berhasil</p><p class="mt-0.5 text-sm text-slate-600">{{ session('status') }}</p></div>
                <button type="button" class="toast-close rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup notifikasi">&times;</button>
            </div>
        @endif

        <dialog id="delete-menu-dialog" class="fixed left-1/2 top-1/2 m-0 w-[min(90vw,26rem)] -translate-x-1/2 -translate-y-1/2 rounded-3xl border-0 bg-transparent p-0 text-[#3D2C1E] shadow-none backdrop:bg-slate-950/45 backdrop:backdrop-blur-sm">
            <div class="rounded-3xl border border-[#E9D9C7] bg-white p-6 shadow-2xl">
                <span class="grid h-12 w-12 place-items-center rounded-2xl bg-red-50 text-red-600"><svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v6m6-6v6" /></svg></span>
                <h2 class="mt-4 text-lg font-bold">Hapus menu ini?</h2>
                <p class="mt-2 text-sm leading-relaxed text-slate-500">Menu <strong id="delete-menu-name" class="text-[#3D2C1E]"></strong> akan dihapus. Riwayat pesanan tetap tersimpan.</p>
                <div class="mt-6 flex justify-end gap-2"><button type="button" data-delete-cancel class="rounded-xl border border-[#DBC7B0] px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-[#FAFAFC]">Batal</button><button type="button" data-delete-confirm class="rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-700">Ya, hapus menu</button></div>
            </div>
        </dialog>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const toast = document.getElementById('action-toast');
                if (toast) {
                    const dismiss = () => toast.remove();
                    toast.querySelector('.toast-close')?.addEventListener('click', dismiss);
                }
                const dialog = document.getElementById('delete-menu-dialog');
                let formToDelete = null;
                document.querySelectorAll('form[data-confirm-delete]').forEach((form) => {
                    form.addEventListener('submit', function (event) {
                        event.preventDefault();
                        formToDelete = form;
                        document.getElementById('delete-menu-name').textContent = form.dataset.menuName || 'ini';
                        dialog.showModal();
                    });
                });
                dialog?.querySelector('[data-delete-cancel]')?.addEventListener('click', () => dialog.close());
                dialog?.querySelector('[data-delete-confirm]')?.addEventListener('click', () => formToDelete?.submit());
                dialog?.addEventListener('click', (event) => { if (event.target === dialog) dialog.close(); });
            });
        </script>
        <style>
            @keyframes action-popup-enter {
                from { opacity: 0; transform: translate(-50%, calc(-50% + 18px)) scale(.96); }
                to { opacity: 1; transform: translate(-50%, -50%) scale(1); }
            }
            .action-popup { animation: action-popup-enter 260ms cubic-bezier(.2,.8,.2,1) both; }
            @media (prefers-reduced-motion: reduce) { .action-popup { animation: none; } }
        </style>
    </body>
</html>
