<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Pembayaran QRIS - HQ Coffee &amp; Bites</title>

        <script>document.documentElement.classList.add('js');</script>

        @fonts
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            .hq-toast {
                position: fixed;
                bottom: 1.5rem;
                left: 50%;
                transform: translateX(-50%) translateY(1rem);
                background: #111827;
                color: #fff;
                font-size: 11px;
                font-weight: 600;
                padding: 0.65rem 1.1rem;
                border-radius: 0.75rem;
                box-shadow: 0 10px 25px rgba(17, 24, 39, 0.25);
                opacity: 0;
                pointer-events: none;
                transition: opacity 0.25s ease, transform 0.25s ease;
                z-index: 80;
                max-width: 90vw;
                text-align: center;
            }

            .hq-toast.is-show {
                opacity: 1;
                transform: translateX(-50%) translateY(0);
            }

            .hq-modal {
                position: fixed;
                inset: 0;
                z-index: 9999;
                display: grid;
                place-items: center;
                background: rgba(17, 24, 39, 0.65);
                padding: 1rem;
                opacity: 0;
                visibility: hidden;
                pointer-events: none;
                transition: opacity 0.3s ease, visibility 0.3s ease;
            }

            .hq-modal.is-open {
                opacity: 1;
                visibility: visible;
                pointer-events: auto;
            }
        </style>
    </head>

    <body class="bg-[#F4EBDF]/20 flex justify-center items-center min-h-screen p-4">
        <a href="javascript:history.back()"
           class="fixed top-4 left-4 z-50 inline-flex items-center gap-2 rounded-xl border border-[#DBC7B0] bg-white px-3 py-2 text-sm font-medium text-slate-600 shadow-sm hover:bg-[#F4EBDF] transition">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M19 12H5M12 19l-7-7 7-7" />
            </svg>
            Kembali
        </a>

        @php
            $displayTable = $order?->table_number ?? 1;
            $displayItems = $order?->items->sum('qty') ?? 3;
            $displayTotal = (float) ($order?->total ?? 79200);
            $displayCode = $order?->order_code ?? 'DEMO';
        @endphp

        <div class="w-full max-w-md bg-white rounded-3xl p-5 shadow-xl border border-gray-100 space-y-4">

            <div class="flex items-center space-x-3 pb-3 border-b border-gray-100">
                <div class="w-8 h-8 bg-[#E9D9C7] rounded-xl flex items-center justify-center text-[#5E432D] font-bold text-xs">HQ</div>
                <span class="font-bold text-sm text-gray-800">HQ Coffee &amp; Bites • Meja {{ $displayTable }}</span>
            </div>

            <div class="bg-[#F4EBDF]/60 p-4 rounded-2xl flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="p-2 bg-[#E9D9C7] text-[#5E432D] rounded-xl"><i class="fa-solid fa-utensils text-xs"></i></div>
                    <div>
                        <h3 class="font-bold text-gray-800 text-xs">Makan di Tempat</h3>
                        <p class="text-[10px] text-gray-400">{{ $displayItems }} Menu • Meja {{ $displayTable }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <span class="text-lg font-black text-[#5E432D] block">Rp {{ number_format($displayTotal, 0, ',', '.') }}</span>
                    <span class="text-[9px] text-gray-400">TERMASUK PB1 10%</span>
                </div>
            </div>

            <div class="bg-amber-50/40 border border-amber-100/60 rounded-2xl p-5 text-center space-y-3">
                <div class="flex justify-between items-center px-2">
                    <span class="bg-red-600 text-white font-bold text-[9px] px-2 py-0.5 rounded">QRIS</span>
                    <span class="text-[10px] font-bold text-gray-400 tracking-wider">STANDAR PEMBAYARAN NASIONAL</span>
                    <span class="bg-gray-200 text-gray-600 font-bold text-[9px] px-1.5 py-0.5 rounded">GPN</span>
                </div>

                <div id="countdown-pill" class="inline-flex items-center space-x-1.5 bg-amber-100/80 text-amber-800 px-3 py-1 rounded-full text-xs font-semibold">
                    <i class="fa-regular fa-clock"></i>
                    <span>Kedaluwarsa dalam: <strong id="countdown-value" class="font-bold">14 : 31</strong></span>
                </div>

                <button id="btn-zoom-qr" type="button" aria-label="Perbesar kode QR" class="block bg-white p-4 rounded-2xl mx-auto shadow-sm border border-gray-100 cursor-pointer">
                    <img src="{{ asset('images/HQ_Qris.jpeg') }}" class="w-44 h-44 mx-auto" alt="Kode QRIS" style="pointer-events: none;">
                    <span class="text-[10px] text-gray-500 mt-1 block">Klik untuk memperbesar</span>
                </button>

                <div>
                    <h4 class="font-bold text-gray-800 text-sm">HQ Coffee &amp; Bites</h4>
                    <p class="text-[10px] text-gray-400 font-mono tracking-wider mt-0.5">NMID : ID10209384756201</p>
                    <span class="text-[10px] text-gray-400 flex items-center justify-center mt-2">
                        <i class="fa-solid fa-magnifying-glass text-[9px] mr-1"></i> Ketuk QR untuk memperbesar layar
                    </span>
                </div>
            </div>

            <div class="bg-[#F4EBDF]/40 rounded-2xl p-4 text-xs space-y-2">
                <div class="flex items-center space-x-1.5 font-bold text-gray-800">
                    <i class="fa-regular fa-circle-question text-[#5E432D]"></i>
                    <span>Petunjuk Pembayaran</span>
                </div>
                <ol class="space-y-1.5 text-[11px] text-gray-600 pl-1">
                    <li class="flex items-start">
                        <span class="bg-[#E9D9C7] text-[#5E432D] font-bold w-4 h-4 rounded-full flex items-center justify-center text-[9px] mr-2 flex-shrink-0 mt-0.5">1</span>
                        <span>Buka aplikasi <strong>GoPay, ShopeePay, BCA, Mandiri, OVO</strong>, atau m-banking apa saja.</span>
                    </li>
                    <li class="flex items-start">
                        <span class="bg-[#E9D9C7] text-[#5E432D] font-bold w-4 h-4 rounded-full flex items-center justify-center text-[9px] mr-2 flex-shrink-0 mt-0.5">2</span>
                        <span>Pindai (scan) kode QRIS di atas dan pastikan nominal tepat <strong class="text-[#5E432D]">Rp {{ number_format($displayTotal, 0, ',', '.') }}</strong> atas nama <strong>HQ Coffee &amp; Bites</strong>.</span>
                    </li>
                    <li class="flex items-start">
                        <span class="bg-[#E9D9C7] text-[#5E432D] font-bold w-4 h-4 rounded-full flex items-center justify-center text-[9px] mr-2 flex-shrink-0 mt-0.5">3</span>
                        <span>Masukkan PIN dompet digital Anda. Sistem akan otomatis mengarahkan ke struk setelah pembayaran dikonfirmasi.</span>
                    </li>
                </ol>
            </div>

            <div id="payment-status-indicator" class="w-full py-3.5 rounded-2xl text-center border-2 border-dashed border-[#DBC7B0] bg-[#F4EBDF] text-[#5E432D] font-semibold text-xs">
                <i class="fa-solid fa-circle-notch fa-spin mr-1"></i> Menunggu pembayaran dikonfirmasi...
            </div>

            <button id="btn-bantuan" type="button" class="text-[11px] text-gray-400 text-center block w-full hover:underline">
                <i class="fa-solid fa-headset mr-1"></i> Bantuan Kasir
            </button>

        </div>

        <div id="qr-modal" class="hq-modal" role="dialog" aria-modal="true" aria-label="Kode QRIS diperbesar">
            <div class="bg-white rounded-3xl p-6 text-center space-y-3 max-w-sm w-full">
                <span class="bg-red-600 text-white font-bold text-[10px] px-2 py-0.5 rounded">QRIS</span>
                <img src="{{ asset('images/HQ_Qris.jpeg') }}" class="w-72 h-72 mx-auto rounded-xl" alt="Kode QRIS diperbesar">
                <p class="text-xs font-bold text-gray-800">HQ Coffee &amp; Bites • Rp {{ number_format($displayTotal, 0, ',', '.') }}</p>
                <p class="text-[10px] text-gray-400">Ketuk di luar kotak untuk menutup</p>
            </div>
        </div>

        <div id="hq-toast" class="hq-toast" role="status" aria-live="polite"></div>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const toastEl = document.getElementById('hq-toast');
                let toastTimer;

                function toast(pesan) {
                    toastEl.textContent = pesan;
                    toastEl.classList.add('is-show');
                    clearTimeout(toastTimer);
                    toastTimer = setTimeout(() => toastEl.classList.remove('is-show'), 2800);
                }

                const countdownValue = document.getElementById('countdown-value');
                const countdownPill = document.getElementById('countdown-pill');
                const btnBayar = document.getElementById('btn-sudah-bayar');
                let sisa = 14 * 60 + 31;

                const interval = setInterval(function () {
                    if (sisa <= 0) {
                        clearInterval(interval);
                        if (countdownPill) {
                            countdownPill.classList.remove('bg-amber-100/80', 'text-amber-800');
                            countdownPill.classList.add('bg-red-100', 'text-red-700');
                            countdownPill.innerHTML = '<i class="fa-solid fa-triangle-exclamation"></i><span>Kode QRIS kedaluwarsa, minta kode baru ke kasir</span>';
                        }
                        if (btnBayar) {
                            btnBayar.disabled = true;
                            btnBayar.classList.add('bg-gray-300', 'cursor-not-allowed');
                            btnBayar.classList.remove('bg-[#7C593C]', 'hover:bg-[#5E432D]');
                        }
                        return;
                    }
                    sisa--;
                    const menit = String(Math.floor(sisa / 60)).padStart(2, '0');
                    const detik = String(sisa % 60).padStart(2, '0');
                    if (countdownValue) countdownValue.textContent = menit + ' : ' + detik;
                }, 1000);

                const modal = document.getElementById('qr-modal');
                const btnZoom = document.getElementById('btn-zoom-qr');

                function setModal(buka) {
                    if (modal) {
                        modal.classList.toggle('is-open', buka);
                    }
                }

                if (btnZoom) {
                    btnZoom.addEventListener('click', function (e) {
                        e.preventDefault();
                        e.stopPropagation();
                        setModal(true);
                    });
                }
                if (modal) {
                    modal.addEventListener('click', function (e) {
                        if (e.target === modal) setModal(false);
                    });
                }
                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape') setModal(false);
                });

                // Auto-polling cek status pembayaran setiap 3 detik
                const orderCode = '{{ $order->order_code ?? '' }}';
                const statusEl = document.getElementById('payment-status-indicator');

                if (orderCode) {
                    const pollInterval = setInterval(async () => {
                        try {
                            const showUrl = '{{ route('api.orders.show', ['order' => 'ORDER_CODE_PLACEHOLDER']) }}'.replace('ORDER_CODE_PLACEHOLDER', orderCode);
                            const res = await fetch(showUrl, {
                                headers: { 'Accept': 'application/json' },
                            });
                            if (!res.ok) return;

                            const data = await res.json();

                            if (data.payment_status === 'lunas' || ['dapur', 'siap', 'selesai'].includes(data.status)) {
                                clearInterval(pollInterval);
                                if (statusEl) {
                                    statusEl.innerHTML = '<i class="fa-solid fa-check-circle mr-1"></i> Pembayaran berhasil dikonfirmasi! Mengarahkan ke struk...';
                                    statusEl.className = 'w-full py-3.5 rounded-2xl text-center border-2 border-emerald-200 bg-emerald-100 text-emerald-800 font-semibold text-xs';
                                }
                                setTimeout(() => {
                                    window.location.href = '{{ route('pesanan-diterima', ['order' => 'ORDER_CODE_PLACEHOLDER']) }}'.replace('ORDER_CODE_PLACEHOLDER', orderCode);
                                }, 1000);
                            } else if (data.payment_status === 'batal' || data.status === 'batal') {
                                clearInterval(pollInterval);
                                if (statusEl) {
                                    statusEl.innerHTML = '<i class="fa-solid fa-circle-xmark mr-1"></i> Pesanan dibatalkan.';
                                    statusEl.className = 'w-full py-3.5 rounded-2xl text-center border-2 border-rose-200 bg-rose-50 text-rose-800 font-semibold text-xs';
                                }
                            }
                        } catch (e) {
                            // silent polling
                        }
                    }, 3000);
                }

                document.getElementById('btn-bantuan').addEventListener('click', function () {
                    toast('Menghubungi kasir... mohon tunggu (demo)');
                });
            });
        </script>

    </body>
</html>
