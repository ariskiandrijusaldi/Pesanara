<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Pesanan Diterima — HQ Coffee &amp; Bites</title>

        <script>document.documentElement.classList.add('js');</script>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="flex min-h-screen items-center justify-center bg-[#FAFAFC] px-5 py-10 font-sans text-slate-600 antialiased">
        <a href="{{ route('landing') }}"
           class="fixed top-5 left-5 z-50 inline-flex items-center gap-2 rounded-xl border border-[#DBC7B0] bg-white px-3 py-2 text-sm font-medium text-slate-600 shadow-sm hover:bg-[#F4EBDF] transition">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M19 12H5M12 19l-7-7 7-7" />
            </svg>
            Kembali ke Beranda
        </a>
        <main class="w-full max-w-md rounded-3xl border border-[#E9D9C7] bg-white p-8 shadow-[0_20px_60px_rgba(61,44,30,0.10)]">
            <div class="text-center">
                <span class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-[#ECFDF5] text-[#059669]">
                    <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m9 12 2 2 4-4" />
                        <circle cx="12" cy="12" r="9" />
                    </svg>
                </span>

                <h1 class="mt-6 text-2xl font-bold tracking-tight text-[#3D2C1E]">Pesanan Diterima</h1>
                <p class="mt-2 text-sm leading-relaxed text-slate-500">
                    Pesanan kamu sudah dikirim ke kasir. Silakan tunjukkan struk ini saat diambil.
                </p>
            </div>

            {{-- Struk Belanja --}}
            <div class="mt-6 rounded-2xl border border-[#DBC7B0] bg-[#FAFAFC] p-5 shadow-sm">
                <div class="flex items-center justify-between mb-3 border-b border-[#DBC7B0] pb-2">
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Struk Pesanan</span>
                    <span class="text-xs font-bold text-[#3D2C1E]">HQ Coffee &amp; Bites</span>
                </div>

                <div class="flex items-center justify-between mb-1 text-sm">
                    <span class="text-slate-500">Kode Pesanan</span>
                    <span class="font-semibold text-[#3D2C1E]">{{ $order->order_code }}</span>
                </div>
                <div class="flex items-center justify-between mb-1 text-sm">
                    <span class="text-slate-500">Meja</span>
                    <span class="font-semibold text-[#3D2C1E]">
                        @if ($order->order_type === 'take_away')
                            Take Away
                        @else
                            Meja {{ $order->table_number }}
                        @endif
                    </span>
                </div>
                <div class="flex items-center justify-between mb-1 text-sm">
                    <span class="text-slate-500">Tanggal</span>
                    <span class="font-semibold text-[#3D2C1E]">{{ $order->created_at->format('d M Y H:i') }} WIB</span>
                </div>
                <div class="flex items-center justify-between mb-3 text-sm">
                    <span class="text-slate-500">Metode Bayar</span>
                    <span class="font-semibold text-[#3D2C1E]">{{ strtoupper($order->payment_method) }}</span>
                </div>

                <div class="border-t border-[#DBC7B0] pt-3 space-y-2">
                    @foreach ($order->items as $item)
                        <div class="flex items-center justify-between gap-3 text-sm mb-1">
                            <span class="flex min-w-0 items-center gap-2 text-slate-600">
                                <img src="{{ $item->menu?->image_url ?? asset('images/no-image.png') }}"
                                     alt="{{ $item->menu_name }}"
                                     loading="lazy"
                                     class="h-9 w-9 shrink-0 rounded-lg object-cover"
                                     onerror="this.onerror=null;this.src='{{ asset('images/no-image.png') }}'">
                                <span class="truncate">{{ $item->qty }}x {{ $item->menu_name }}</span>
                            </span>
                            <span class="shrink-0 font-semibold text-[#3D2C1E]">Rp {{ number_format((float) $item->line_total, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="mt-3 border-t border-[#DBC7B0] pt-2">
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-slate-500">Subtotal</span>
                        <span class="font-semibold text-[#3D2C1E]">Rp {{ number_format((float) $order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-slate-500">Pajak PB1 (10%)</span>
                        <span class="font-semibold text-[#3D2C1E]">Rp {{ number_format((float) $order->tax, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-base font-extrabold border-t border-[#DBC7B0] pt-2 mt-2">
                        <span class="text-[#3D2C1E]">Total</span>
                        <span class="text-[#5E432D]">Rp {{ number_format((float) $order->total, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="mt-4 rounded-xl border border-[#DBC7B0] bg-white p-3 text-center">
                    <p class="text-[10px] text-slate-400 mb-1">Tunjukkan struk ini ke kasir untuk pengambilan pesanan.</p>
                    <button id="btn-cetak-struk" type="button" class="w-full py-2 rounded-lg border border-[#DBC7B0] bg-white text-sm font-medium text-slate-600 hover:bg-[#F4EBDF] transition">
                        <i class="fa-solid fa-print mr-2"></i> Cetak Struk
                    </button>
                </div>
            </div>

            <a href="{{ route('landing') }}"
               class="mt-5 inline-flex w-full items-center justify-center rounded-full bg-[#7C593C] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#5E432D]">
                Kembali ke Beranda
            </a>
        </main>

        <script>
            document.getElementById('btn-cetak-struk').addEventListener('click', function () {
                window.print();
            });
        </script>
    </body>
</html>
