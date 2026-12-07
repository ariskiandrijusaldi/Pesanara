<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Kasir &amp; Order Monitor - HQ Coffee &amp; Bites</title>

        <script>document.documentElement.classList.add('js');</script>

        @fonts
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            .hq-toast {
                position: fixed; bottom: 1.5rem; left: 50%;
                transform: translateX(-50%) translateY(1rem);
                background: #111827; color: #fff; font-size: 11px; font-weight: 600;
                padding: 0.65rem 1.1rem; border-radius: 0.75rem;
                box-shadow: 0 10px 25px rgba(17, 24, 39, 0.25);
                opacity: 0; pointer-events: none;
                transition: opacity 0.25s ease, transform 0.25s ease;
                z-index: 80; max-width: 90vw; text-align: center;
            }
            .hq-toast.is-show { opacity: 1; transform: translateX(-50%) translateY(0); }

            .hq-modal {
                position: fixed; inset: 0; z-index: 70; display: grid; place-items: center;
                background: rgba(17, 24, 39, 0.55); padding: 1rem;
                opacity: 0; pointer-events: none; transition: opacity 0.2s ease;
            }
            .hq-modal.is-open { opacity: 1; pointer-events: auto; }

            .order-card.is-selected { border-color: #7C593C; box-shadow: 0 0 0 3px rgba(139, 107, 78, 0.15); }
            .item-price { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; }
        </style>
    </head>

    <body class="bg-[#F4EBDF]/20 text-gray-800 font-sans text-xs">
        <a href="javascript:history.back()"
           class="fixed top-4 left-4 z-50 inline-flex items-center gap-2 rounded-xl border border-[#DBC7B0] bg-white px-3 py-2 text-sm font-medium text-slate-600 shadow-sm hover:bg-[#F4EBDF] transition">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M19 12H5M12 19l-7-7 7-7" />
            </svg>
            Kembali
        </a>

        <header class="site-header sticky top-0 z-50 bg-white border-b border-gray-100 px-4 sm:px-6 py-3 flex flex-wrap justify-between items-center gap-3">
            <div class="flex items-center space-x-3">
                <div class="bg-[#7C593C] text-white p-1.5 rounded-lg font-bold">HQ</div>
                <div>
                    <h1 class="font-bold text-sm text-gray-900">HQ Coffee &amp; Bites</h1>
                    <span class="text-[10px] text-[#5E432D] font-medium">KASIR &amp; ORDER MONITOR</span>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                <span class="text-gray-500 font-medium"><i class="fa-regular fa-clock mr-1"></i> <span id="live-clock">--:-- WIB</span></span>
                <span class="bg-emerald-100 text-emerald-700 px-2.5 py-1 rounded-full text-[10px] font-semibold flex items-center">
                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-1.5 animate-pulse"></span> Realtime Sync Aktif
                </span>
                <button id="btn-audio" type="button" class="bg-[#F4EBDF] text-[#5E432D] px-3 py-1.5 rounded-lg font-semibold hover:bg-[#E9D9C7] transition">
                    <i class="fa-solid fa-volume-high mr-1"></i> Notifikasi Audio: ON
                </button>
                <button id="btn-shift" type="button" class="bg-rose-50 text-rose-600 px-3 py-1.5 rounded-lg font-semibold hover:bg-rose-100 transition">
                    <i class="fa-solid fa-power-off mr-1"></i> Tutup Shift
                </button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bg-gray-100 text-gray-600 px-3 py-1.5 rounded-lg font-semibold hover:bg-gray-200 transition">
                        <i class="fa-solid fa-right-from-bracket mr-1"></i> Keluar
                    </button>
                </form>
                <div class="bg-[#7C593C] text-white w-7 h-7 rounded-full flex items-center justify-center font-bold" title="{{ auth()->user()->name ?? 'Kasir' }}">{{ strtoupper(substr(auth()->user()->name ?? 'K', 0, 2)) }}</div>
            </div>
        </header>

        <div class="p-4 sm:p-6 max-w-[1600px] mx-auto space-y-6">

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="p-3 bg-[#F4EBDF] text-[#5E432D] rounded-xl"><i class="fa-solid fa-chair text-lg"></i></div>
                        <div>
                            <span class="text-gray-400 font-semibold block">PESANAN AKTIF</span>
                            <span id="stat-aktif" class="text-xl font-black text-gray-900">0 <span class="text-xs font-normal text-gray-500">Meja</span></span>
                        </div>
                    </div>
                    <span class="bg-[#E9D9C7] text-[#5E432D] font-bold px-2 py-0.5 rounded text-[10px]">Live</span>
                </div>

                <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="p-3 bg-amber-50 text-amber-600 rounded-xl"><i class="fa-solid fa-receipt text-lg"></i></div>
                        <div>
                            <span class="text-gray-400 font-semibold block">MENUNGGU VERIFIKASI</span>
                            <span id="stat-verifikasi" class="text-xl font-black text-gray-900">0 <span class="text-xs font-normal text-gray-500">Meja</span></span>
                        </div>
                    </div>
                    <span class="bg-amber-100 text-amber-700 font-bold px-2 py-0.5 rounded text-[10px]">Perlu Cek</span>
                </div>

                <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="p-3 bg-[#F4EBDF] text-[#5E432D] rounded-xl"><i class="fa-solid fa-utensils text-lg"></i></div>
                        <div>
                            <span class="text-gray-400 font-semibold block">DIPROSES DAPUR</span>
                            <span id="stat-dapur" class="text-xl font-black text-gray-900">0 <span class="text-xs font-normal text-gray-500">Meja</span></span>
                        </div>
                    </div>
                    <span class="bg-[#E9D9C7] text-[#5E432D] font-bold px-2 py-0.5 rounded text-[10px]">Memasak</span>
                </div>

                <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="p-3 bg-emerald-50 text-emerald-600 rounded-xl"><i class="fa-solid fa-circle-check text-lg"></i></div>
                        <div>
                            <span class="text-gray-400 font-semibold block">SELESAI HARI INI</span>
                            <span id="stat-selesai" class="text-xl font-black text-gray-900">0 <span class="text-xs font-normal text-gray-500">Order</span></span>
                        </div>
                    </div>
                    <span class="bg-emerald-100 text-emerald-700 font-bold px-2 py-0.5 rounded text-[10px]">100% Lunas</span>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 bg-white p-3 rounded-2xl border border-gray-100">
                <div id="status-tabs" class="flex flex-wrap items-center gap-2">
                    <button type="button" data-filter="semua" class="status-btn bg-[#7C593C] text-white font-bold px-3 py-1.5 rounded-xl transition">Semua <span id="badge-semua" class="bg-white text-[#5E432D] px-1.5 py-0.5 rounded-full text-[10px]">0</span></button>
                    <button type="button" data-filter="verifikasi" class="status-btn bg-gray-50 text-gray-600 hover:bg-gray-100 font-medium px-3 py-1.5 rounded-xl border border-gray-100 transition"><span class="inline-block w-1.5 h-1.5 bg-amber-500 rounded-full mr-1"></span>Menunggu Verifikasi <span id="badge-verifikasi" class="bg-amber-100 text-amber-700 px-1.5 py-0.5 rounded-full text-[10px]">0</span></button>
                    <button type="button" data-filter="dapur" class="status-btn bg-gray-50 text-gray-600 hover:bg-gray-100 font-medium px-3 py-1.5 rounded-xl border border-gray-100 transition"><i class="fa-solid fa-utensils mr-1"></i>Diproses Dapur <span id="badge-dapur" class="bg-[#E9D9C7] text-[#5E432D] px-1.5 py-0.5 rounded-full text-[10px]">0</span></button>
                    <button type="button" data-filter="siap" class="status-btn bg-gray-50 text-gray-600 hover:bg-gray-100 font-medium px-3 py-1.5 rounded-xl border border-gray-100 transition"><i class="fa-solid fa-bell-concierge mr-1"></i>Siap Diantar <span id="badge-siap" class="bg-blue-100 text-blue-700 px-1.5 py-0.5 rounded-full text-[10px]">0</span></button>
                    <button type="button" data-filter="selesai" class="status-btn bg-gray-50 text-gray-600 hover:bg-gray-100 font-medium px-3 py-1.5 rounded-xl border border-gray-100 transition"><i class="fa-regular fa-circle-check mr-1"></i>Selesai <span id="badge-selesai" class="bg-emerald-100 text-emerald-700 px-1.5 py-0.5 rounded-full text-[10px]">0</span></button>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <div class="relative">
                        <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-gray-400"></i>
                        <input id="order-search" type="text" placeholder="Cari no meja / ID / menu..."
                            class="pl-8 pr-3 py-1.5 bg-gray-50 border border-gray-200 rounded-xl text-xs w-56 focus:outline-none focus:border-[#98704D]">
                    </div>
                    <div id="floor-toggle" class="bg-gray-100 p-1 rounded-xl flex space-x-1">
                        <button type="button" data-floor="semua" class="floor-btn bg-white font-bold px-2.5 py-1 rounded-lg shadow-sm transition">Semua Meja</button>
                        <button type="button" data-floor="1" class="floor-btn text-gray-500 font-medium px-2.5 py-1 rounded-lg transition">Lantai 1</button>
                        <button type="button" data-floor="2" class="floor-btn text-gray-500 font-medium px-2.5 py-1 rounded-lg transition">Lantai 2</button>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <div class="lg:col-span-2 space-y-4">

                    <div class="flex justify-between items-center text-xs font-bold text-gray-600 px-1">
                        <span><i class="fa-solid fa-qrcode text-[#5E432D] mr-1"></i> Antrean Pesanan Masuk (Scan Meja &amp; Take Away)</span>
                        <span class="text-gray-400 font-normal">Urut berdasarkan: Terbaru</span>
                    </div>

                    <div id="orders-list" class="space-y-4">
                        <!-- Pesanan akan dimuat dari database via API -->
                    </div>

                    <p id="orders-empty" class="hidden text-center text-xs text-gray-400 bg-white rounded-2xl border border-gray-100 py-12">
                        <i class="fa-solid fa-inbox text-2xl mb-2 block text-gray-300"></i>
                        Tidak ada pesanan yang cocok dengan filter saat ini.
                    </p>

                </div>

                <div class="space-y-4">

                    <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm space-y-4">
                        <div class="flex justify-between items-center pb-3 border-b border-gray-100">
                            <div>
                                <span id="side-meja" class="bg-[#E9D9C7] text-[#5E432D] font-bold px-2 py-0.5 rounded text-[10px]">PILIH PESANAN</span>
                                <h3 class="font-bold text-gray-900 text-sm mt-1">Detail Pesanan Terpilih</h3>
                                <p id="side-meta" class="text-[10px] text-gray-400">Silakan pilih pesanan dari daftar antrean</p>
                            </div>
                            <span id="side-status" class="bg-gray-100 text-gray-600 font-bold text-[10px] px-2 py-1 rounded-lg">-</span>
                        </div>

                        <div class="bg-[#F4EBDF]/50 p-3 rounded-xl space-y-2 border border-[#E9D9C7]">
                            <div class="flex justify-between items-center">
                                <span class="font-bold text-[#3D2C1E] text-xs"><i class="fa-solid fa-shield-check mr-1"></i> STATUS &amp; INFORMASI PEMBAYARAN</span>
                                <span id="pay-match" class="text-emerald-600 font-bold text-xs">-</span>
                            </div>
                            <div class="text-[10px] space-y-1 text-gray-500 pt-1 border-t border-[#E9D9C7]/60">
                                <div class="flex justify-between"><span>Waktu Pesanan:</span><span id="pay-time" class="font-semibold text-gray-700">-</span></div>
                                <div class="flex justify-between"><span>Metode Bayar:</span><span id="pay-method" class="font-semibold text-gray-700">-</span></div>
                                <div class="flex justify-between"><span>Kode Pesanan / Ref:</span><span id="pay-rrn" class="font-semibold text-gray-700">-</span></div>
                                <div id="pay-integrasi-row" class="flex justify-between text-emerald-600 font-bold"><span>Status:</span><span id="pay-integrasi">-</span></div>
                            </div>
                        </div>

                        <div>
                            <span class="text-[10px] font-bold text-gray-400 block mb-1.5 uppercase">Rincian Menu</span>
                            <div id="side-items" class="space-y-1 py-1 text-[11px] max-h-48 overflow-y-auto">
                                <p class="text-gray-400 text-center py-2">Belum ada pesanan yang dipilih</p>
                            </div>
                        </div>

                        <div class="pt-1">
                            <span class="text-[10px] font-bold text-gray-400 block mb-2 uppercase">Alur Status Pesanan</span>
                            <div id="stepper" class="grid grid-cols-4 gap-1 text-center font-bold text-[9px]">
                                <span data-step="1" class="bg-gray-100 text-gray-500 py-1.5 rounded-lg">1. Verifikasi</span>
                                <span data-step="2" class="bg-gray-100 text-gray-500 py-1.5 rounded-lg">2. Dapur</span>
                                <span data-step="3" class="bg-gray-100 text-gray-500 py-1.5 rounded-lg">3. Diantar</span>
                                <span data-step="4" class="bg-gray-100 text-gray-500 py-1.5 rounded-lg">4. Selesai</span>
                            </div>
                        </div>

                        <div id="side-actions" class="pt-2 space-y-2">
                            <button type="button" id="side-action-btn" class="w-full bg-[#7C593C] text-white font-bold py-2.5 rounded-xl hover:bg-[#5E432D] text-xs flex items-center justify-center transition shadow-sm">
                                <i class="fa-solid fa-check mr-1.5"></i> Konfirmasi Pesanan
                            </button>
                        </div>

                        <div class="flex space-x-2 pt-1 border-t border-gray-100">
                            <button type="button" class="btn-cetak flex-1 bg-[#F4EBDF] hover:bg-[#E9D9C7] text-[#5E432D] font-bold py-2 rounded-xl text-xs transition"><i class="fa-solid fa-print mr-1"></i> Cetak Struk</button>
                            <button type="button" class="btn-kot flex-1 bg-gray-50 hover:bg-gray-100 text-gray-700 font-bold py-2 rounded-xl text-xs transition"><i class="fa-solid fa-receipt mr-1"></i> Cetak KOT</button>
                            <button type="button" class="btn-tolak flex-1 bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold py-2 rounded-xl text-xs transition"><i class="fa-solid fa-xmark mr-1"></i> Batal</button>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm flex flex-wrap justify-between items-center gap-3">
                        <div class="flex items-center space-x-3">
                            <div class="p-2.5 bg-[#F4EBDF] text-[#5E432D] rounded-xl"><i class="fa-solid fa-boxes-stacked text-base"></i></div>
                            <div>
                                <h4 class="font-bold text-gray-800 text-xs">Manajemen Stok Menu</h4>
                                <p class="text-[10px] text-gray-400">Kelola ketersediaan &amp; porsi</p>
                            </div>
                        </div>
                        <a href="{{ route('stok-menu') }}" class="bg-[#F4EBDF] hover:bg-[#E9D9C7] text-[#5E432D] font-bold px-3 py-1.5 rounded-xl text-xs flex items-center transition">
                            Buka Kelola Stok <i class="fa-solid fa-arrow-right ml-1"></i>
                        </a>
                    </div>

                </div>

            </div>

        </div>

        <footer class="text-center text-[10px] text-gray-400 py-4 border-t border-gray-100 mt-8 flex flex-wrap justify-between gap-2 px-4 sm:px-8">
            <span>Terminal Kasir #01 • Outlet HQ Coffee &amp; Bites • Sistem Monitor Self-Order • <span class="text-emerald-500 font-semibold">● Server Live</span></span>
            <span>Pusat Bantuan Kasir: ext 104 • <strong>© 2026 HQ COFFEE &amp; BITES</strong></span>
        </footer>

        <div id="proof-modal" class="hq-modal" role="dialog" aria-modal="true" aria-label="Bukti pembayaran QRIS">
            <div class="bg-white rounded-2xl p-5 w-full max-w-sm space-y-3 shadow-xl">
                <div class="flex justify-between items-center border-b border-gray-100 pb-2">
                    <span class="font-bold text-xs text-gray-900"><i class="fa-solid fa-receipt text-[#5E432D] mr-1"></i> Rincian &amp; Bukti Pembayaran QRIS</span>
                    <button type="button" id="btn-close-proof" class="text-gray-400 hover:text-gray-600 p-1" aria-label="Tutup"><i class="fa-solid fa-xmark"></i></button>
                </div>
                <div class="bg-[#F4EBDF]/60 rounded-xl p-3 space-y-1.5 text-[11px]">
                    <div class="flex justify-between"><span class="text-gray-500">Meja / Order:</span><span id="proof-order" class="font-bold text-gray-800">-</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Nominal Tagihan:</span><span id="proof-total" class="font-bold text-gray-800">-</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Waktu Transaksi:</span><span id="proof-time" class="font-semibold text-gray-700">-</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Metode Bayar:</span><span id="proof-method" class="font-semibold text-gray-700">-</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Nomor Ref:</span><span id="proof-rrn" class="font-semibold text-gray-700">-</span></div>
                </div>
                <p id="proof-note" class="text-[10px] text-emerald-600 font-bold text-center">QRIS siap dikonfirmasi — klik "Konfirmasi" untuk meneruskan pesanan ke dapur.</p>
            </div>
        </div>

        <div id="hq-toast" class="hq-toast" role="status" aria-live="polite"></div>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                    || document.querySelector('input[name="_token"]')?.value;

                const toastEl = document.getElementById('hq-toast');
                let toastTimer;

                function toast(pesan) {
                    if (!toastEl) return;
                    toastEl.textContent = pesan;
                    toastEl.classList.add('is-show');
                    clearTimeout(toastTimer);
                    toastTimer = setTimeout(() => toastEl.classList.remove('is-show'), 2800);
                }

                function escapeHtml(str) {
                    if (!str) return '';
                    return String(str)
                        .replace(/&/g, '&amp;')
                        .replace(/</g, '&lt;')
                        .replace(/>/g, '&gt;')
                        .replace(/"/g, '&quot;')
                        .replace(/'/g, '&#039;');
                }

                function formatRupiah(v) {
                    return 'Rp ' + Number(v || 0).toLocaleString('id-ID');
                }

                function relativeTime(dateStr) {
                    if (!dateStr) return 'Baru saja';
                    const d = new Date(dateStr);
                    if (isNaN(d.getTime())) return dateStr;
                    const now = new Date();
                    const diffSec = Math.floor((now - d) / 1000);
                    if (diffSec < 60) return 'Baru saja';
                    const diffMin = Math.floor(diffSec / 60);
                    if (diffMin < 60) return diffMin + ' mnt yang lalu';
                    const diffHour = Math.floor(diffMin / 60);
                    if (diffHour < 24) return diffHour + ' jam yang lalu';
                    return d.toLocaleDateString('id-ID');
                }

                function statusBadge(status) {
                    const map = {
                        pending: ['bg-amber-100 text-amber-800', '<i class="fa-solid fa-clock mr-1"></i> Menunggu Verifikasi'],
                        verifikasi: ['bg-amber-100 text-amber-800', '<i class="fa-solid fa-receipt mr-1"></i> Verifikasi QRIS'],
                        dapur: ['bg-[#E9D9C7] text-[#3D2C1E]', '<i class="fa-solid fa-utensils mr-1"></i> Diproses Dapur'],
                        siap: ['bg-blue-100 text-blue-800', '<i class="fa-solid fa-bell-concierge mr-1"></i> Siap Diantar'],
                        selesai: ['bg-emerald-100 text-emerald-800', '<i class="fa-solid fa-circle-check mr-1"></i> Selesai'],
                        batal: ['bg-rose-100 text-rose-800', '<i class="fa-solid fa-xmark mr-1"></i> Dibatalkan'],
                    };
                    const [cls, html] = map[status] || ['bg-gray-100 text-gray-600', status];
                    return '<span class="card-status ' + cls + ' text-[10px] font-bold px-2.5 py-1 rounded-lg">' + html + '</span>';
                }

                // Clock
                const clockEl = document.getElementById('live-clock');
                function updateClock() {
                    if (!clockEl) return;
                    const jam = new Intl.DateTimeFormat('id-ID', {
                        hour: '2-digit', minute: '2-digit', hour12: false, timeZone: 'Asia/Jakarta',
                    }).format(new Date());
                    clockEl.textContent = jam.replace('.', ':') + ' WIB';
                }
                updateClock();
                setInterval(updateClock, 30000);

                // Audio notification
                const btnAudio = document.getElementById('btn-audio');
                let audioOn = true;
                if (btnAudio) {
                    btnAudio.addEventListener('click', function () {
                        audioOn = !audioOn;
                        this.innerHTML = audioOn
                            ? '<i class="fa-solid fa-volume-high mr-1"></i> Notifikasi Audio: ON'
                            : '<i class="fa-solid fa-volume-xmark mr-1"></i> Notifikasi Audio: OFF';
                        this.classList.toggle('bg-[#F4EBDF]', audioOn);
                        this.classList.toggle('text-[#5E432D]', audioOn);
                        this.classList.toggle('bg-gray-100', !audioOn);
                        this.classList.toggle('text-gray-500', !audioOn);
                        toast(audioOn ? 'Notifikasi audio diaktifkan' : 'Notifikasi audio dinonaktifkan');
                    });
                }

                function playChime() {
                    try {
                        const ctx = new (window.AudioContext || window.webkitAudioContext)();
                        const osc = ctx.createOscillator();
                        const gain = ctx.createGain();
                        osc.type = 'sine';
                        osc.frequency.setValueAtTime(587.33, ctx.currentTime); // D5
                        osc.frequency.setValueAtTime(880.00, ctx.currentTime + 0.15); // A5
                        gain.gain.setValueAtTime(0.2, ctx.currentTime);
                        gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.5);
                        osc.connect(gain);
                        gain.connect(ctx.destination);
                        osc.start();
                        osc.stop(ctx.currentTime + 0.5);
                    } catch (e) {
                        // audio context not allowed without prior user interaction
                    }
                }

                const btnShift = document.getElementById('btn-shift');
                if (btnShift) {
                    btnShift.addEventListener('click', function () {
                        toast('Tutup shift memerlukan konfirmasi supervisor.');
                    });
                }

                // Modal
                const proofModal = document.getElementById('proof-modal');
                const proofOrder = document.getElementById('proof-order');
                const proofTotal = document.getElementById('proof-total');
                const proofTime = document.getElementById('proof-time');
                const proofMethod = document.getElementById('proof-method');
                const proofRrn = document.getElementById('proof-rrn');
                const proofNote = document.getElementById('proof-note');

                function setModal(buka) {
                    if (proofModal) proofModal.classList.toggle('is-open', buka);
                }

                const btnCloseProof = document.getElementById('btn-close-proof');
                if (btnCloseProof) btnCloseProof.addEventListener('click', () => setModal(false));
                if (proofModal) proofModal.addEventListener('click', (e) => { if (e.target === proofModal) setModal(false); });
                document.addEventListener('keydown', (e) => { if (e.key === 'Escape') setModal(false); });

                // UI & State
                const ordersList = document.getElementById('orders-list');
                const ordersEmpty = document.getElementById('orders-empty');
                const statusBtns = document.querySelectorAll('.status-btn');
                const floorBtns = document.querySelectorAll('.floor-btn');
                const searchInput = document.getElementById('order-search');

                const sideMeja = document.getElementById('side-meja');
                const sideMeta = document.getElementById('side-meta');
                const sideStatus = document.getElementById('side-status');
                const payMatch = document.getElementById('pay-match');
                const payTime = document.getElementById('pay-time');
                const payMethod = document.getElementById('pay-method');
                const payRrn = document.getElementById('pay-rrn');
                const payIntegrasi = document.getElementById('pay-integrasi');
                const payIntegrasiRow = document.getElementById('pay-integrasi-row');
                const stepper = document.getElementById('stepper');
                const sideItems = document.getElementById('side-items');
                const sideActionBtn = document.getElementById('side-action-btn');

                let filterStatus = 'semua';
                let filterFloor = 'semua';
                let selectedOrderCode = null;
                let ordersDataCache = [];
                let previousPendingCount = null;

                const statusIndex = { pending: 1, verifikasi: 1, dapur: 2, siap: 3, selesai: 4, batal: 0 };

                function updateStepper(status) {
                    if (!stepper) return;
                    const aktif = statusIndex[status] || 1;
                    stepper.querySelectorAll('[data-step]').forEach((step) => {
                        const nomor = parseInt(step.dataset.step, 10);
                        const sudah = nomor < aktif;
                        const current = nomor === aktif;
                        step.classList.toggle('bg-[#7C593C]', current);
                        step.classList.toggle('text-white', current);
                        step.classList.toggle('bg-[#E9D9C7]', sudah);
                        step.classList.toggle('text-[#5E432D]', sudah);
                        step.classList.toggle('bg-gray-100', !current && !sudah);
                        step.classList.toggle('text-gray-500', !current && !sudah);
                    });
                }

                function clearSidePanel() {
                    selectedOrderCode = null;
                    if (sideMeja) sideMeja.textContent = 'PILIH PESANAN';
                    if (sideMeta) sideMeta.textContent = 'Silakan pilih pesanan dari daftar antrean';
                    if (sideStatus) {
                        sideStatus.textContent = '-';
                        sideStatus.className = 'bg-gray-100 text-gray-600 font-bold text-[10px] px-2 py-1 rounded-lg';
                    }
                    if (payMatch) payMatch.textContent = '-';
                    if (payTime) payTime.textContent = '-';
                    if (payMethod) payMethod.textContent = '-';
                    if (payRrn) payRrn.textContent = '-';
                    if (payIntegrasi) payIntegrasi.textContent = '-';
                    if (sideItems) sideItems.innerHTML = '<p class="text-gray-400 text-center py-2">Belum ada pesanan yang dipilih</p>';
                    if (sideActionBtn) {
                        sideActionBtn.className = 'w-full bg-gray-100 text-gray-400 font-bold py-2.5 rounded-xl text-xs flex items-center justify-center cursor-not-allowed';
                        sideActionBtn.disabled = true;
                        sideActionBtn.innerHTML = '<i class="fa-solid fa-check mr-1.5"></i> Konfirmasi Pesanan';
                        sideActionBtn.onclick = null;
                    }
                    updateStepper('pending');
                }

                function pilihKartu(card) {
                    if (!card) {
                        clearSidePanel();
                        return;
                    }

                    selectedOrderCode = card.dataset.order;
                    document.querySelectorAll('.order-card').forEach((c) => c.classList.toggle('is-selected', c === card));

                    if (sideMeja) sideMeja.textContent = card.dataset.orderType === 'take_away' ? 'TAKE AWAY' : ('MEJA ' + card.dataset.meja);
                    if (sideMeta) sideMeta.textContent = 'ID: #' + card.dataset.order + ' • ' + card.dataset.pemesan + (card.dataset.note ? ' • Catatan: ' + card.dataset.note : '');

                    const pay = card.dataset.payStatus;
                    const lunas = pay === 'lunas';
                    const status = card.dataset.status;

                    if (sideStatus) {
                        sideStatus.textContent = lunas ? 'Lunas (' + status.toUpperCase() + ')' : (status === 'verifikasi' ? 'Perlu Verifikasi' : 'Belum Bayar');
                        sideStatus.className = 'font-bold text-[10px] px-2 py-1 rounded-lg ' + (lunas
                            ? 'bg-emerald-100 text-emerald-800'
                            : (status === 'verifikasi' ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-700'));
                    }

                    if (payMatch) {
                        payMatch.textContent = (lunas ? 'Lunas : ' : 'Tagihan : ') + card.dataset.total;
                        payMatch.className = 'font-bold text-xs ' + (lunas ? 'text-emerald-600' : 'text-amber-600');
                    }
                    if (payTime) payTime.textContent = card.dataset.payTime;
                    if (payMethod) payMethod.textContent = card.dataset.payMethod;
                    if (payRrn) payRrn.textContent = card.dataset.rrn;
                    if (payIntegrasi) {
                        payIntegrasi.innerHTML = lunas
                            ? '<i class="fa-solid fa-check mr-1"></i> Terverifikasi (Lunas)'
                            : '<i class="fa-solid fa-hourglass-half mr-1"></i> Menunggu Konfirmasi';
                    }
                    if (payIntegrasiRow) {
                        payIntegrasiRow.className = 'flex justify-between font-bold ' + (lunas ? 'text-emerald-600' : 'text-amber-600');
                    }

                    updateStepper(status);

                    // Update rincian menu pada side panel
                    const orderObj = ordersDataCache.find((o) => o.order_code === card.dataset.order);
                    if (orderObj && sideItems) {
                        sideItems.innerHTML = orderObj.items.map((i) =>
                            '<div class="flex justify-between text-gray-700 font-medium py-1 border-b border-gray-50">' +
                                '<span>' + i.qty + 'x ' + escapeHtml(i.menu_name) + '</span>' +
                                '<span class="font-mono text-gray-600">' + formatRupiah(Math.round(i.line_total)) + '</span>' +
                            '</div>'
                        ).join('');
                    }

                    // Update tombol aksi utama di side panel
                    if (sideActionBtn) {
                        if (status === 'pending' || status === 'verifikasi') {
                            sideActionBtn.className = 'w-full bg-[#7C593C] text-white font-bold py-2.5 rounded-xl hover:bg-[#5E432D] text-xs flex items-center justify-center transition shadow-sm';
                            sideActionBtn.disabled = false;
                            sideActionBtn.innerHTML = '<i class="fa-solid fa-check mr-1.5"></i> Konfirmasi Pesanan &amp; Kirim ke Dapur';
                            sideActionBtn.onclick = () => konfirmasiOrder(card.dataset.order, sideActionBtn);
                        } else if (status === 'dapur') {
                            sideActionBtn.className = 'w-full bg-[#7C593C] text-white font-bold py-2.5 rounded-xl hover:bg-[#5E432D] text-xs flex items-center justify-center transition shadow-sm';
                            sideActionBtn.disabled = false;
                            sideActionBtn.innerHTML = '<i class="fa-solid fa-bell-concierge mr-1.5"></i> Ubah ke: "Siap Diantar"';
                            sideActionBtn.onclick = () => updateStatusOrder(card.dataset.order, 'siap', sideActionBtn);
                        } else if (status === 'siap') {
                            sideActionBtn.className = 'w-full bg-emerald-500 text-white font-bold py-2.5 rounded-xl hover:bg-emerald-600 text-xs flex items-center justify-center transition shadow-sm';
                            sideActionBtn.disabled = false;
                            sideActionBtn.innerHTML = '<i class="fa-solid fa-circle-check mr-1.5"></i> Tandai Selesai (Meja Bersih)';
                            sideActionBtn.onclick = () => updateStatusOrder(card.dataset.order, 'selesai', sideActionBtn);
                        } else if (status === 'selesai') {
                            sideActionBtn.className = 'w-full bg-gray-100 text-gray-400 font-bold py-2.5 rounded-xl text-xs flex items-center justify-center cursor-not-allowed';
                            sideActionBtn.disabled = true;
                            sideActionBtn.innerHTML = '<i class="fa-solid fa-check-double mr-1.5"></i> Pesanan Selesai';
                            sideActionBtn.onclick = null;
                        } else if (status === 'batal') {
                            sideActionBtn.className = 'w-full bg-rose-100 text-rose-500 font-bold py-2.5 rounded-xl text-xs flex items-center justify-center cursor-not-allowed';
                            sideActionBtn.disabled = true;
                            sideActionBtn.innerHTML = '<i class="fa-solid fa-ban mr-1.5"></i> Pesanan Dibatalkan';
                            sideActionBtn.onclick = null;
                        }
                    }
                }

                function terapkanFilter() {
                    const cards = Array.from(document.querySelectorAll('.order-card'));
                    const kata = (searchInput?.value || '').trim().toLowerCase();
                    let terlihat = 0;

                    cards.forEach((card) => {
                        let cocokStatus = false;
                        if (filterStatus === 'semua') {
                            cocokStatus = card.dataset.status !== 'batal';
                        } else if (filterStatus === 'verifikasi') {
                            cocokStatus = card.dataset.status === 'verifikasi' || card.dataset.status === 'pending';
                        } else {
                            cocokStatus = card.dataset.status === filterStatus;
                        }

                        const cocokFloor = filterFloor === 'semua' || card.dataset.floor === filterFloor;
                        const teksCari = ('meja ' + card.dataset.meja + ' ' + card.dataset.order + ' ' + card.dataset.pemesan + ' ' + card.dataset.note).toLowerCase();
                        const cocokCari = !kata || teksCari.includes(kata);

                        const tampil = cocokStatus && cocokFloor && cocokCari;
                        card.classList.toggle('hidden', !tampil);
                        if (tampil) terlihat++;
                    });

                    if (ordersEmpty) {
                        ordersEmpty.classList.toggle('hidden', terlihat > 0);
                    }
                }

                statusBtns.forEach((btn) => {
                    btn.addEventListener('click', function () {
                        filterStatus = this.dataset.filter;
                        statusBtns.forEach((b) => {
                            const aktif = b === this;
                            b.classList.toggle('bg-[#7C593C]', aktif);
                            b.classList.toggle('text-white', aktif);
                            b.classList.toggle('font-bold', aktif);
                            b.classList.toggle('bg-gray-50', !aktif);
                            b.classList.toggle('text-gray-600', !aktif);
                            b.classList.toggle('font-medium', !aktif);
                            b.classList.toggle('border', !aktif);
                            b.classList.toggle('border-gray-100', !aktif);
                        });
                        terapkanFilter();
                    });
                });

                floorBtns.forEach((btn) => {
                    btn.addEventListener('click', function () {
                        filterFloor = this.dataset.floor;
                        floorBtns.forEach((b) => {
                            const aktif = b === this;
                            b.classList.toggle('bg-white', aktif);
                            b.classList.toggle('font-bold', aktif);
                            b.classList.toggle('shadow-sm', aktif);
                            b.classList.toggle('text-gray-500', !aktif);
                            b.classList.toggle('font-medium', !aktif);
                        });
                        terapkanFilter();
                    });
                });

                if (searchInput) {
                    searchInput.addEventListener('input', terapkanFilter);
                }

                function updateKPIsAndBadges(orders) {
                    const counts = {
                        semua: orders.filter((o) => o.status !== 'batal').length,
                        verifikasi: orders.filter((o) => o.status === 'pending' || o.status === 'verifikasi').length,
                        dapur: orders.filter((o) => o.status === 'dapur').length,
                        siap: orders.filter((o) => o.status === 'siap').length,
                        selesai: orders.filter((o) => o.status === 'selesai').length,
                        aktif: orders.filter((o) => ['pending', 'verifikasi', 'dapur', 'siap'].includes(o.status)).length,
                    };

                    const statAktif = document.getElementById('stat-aktif');
                    if (statAktif) statAktif.innerHTML = counts.aktif + ' <span class="text-xs font-normal text-gray-500">Meja</span>';

                    const statVerif = document.getElementById('stat-verifikasi');
                    if (statVerif) statVerif.innerHTML = counts.verifikasi + ' <span class="text-xs font-normal text-gray-500">Meja</span>';

                    const statDapur = document.getElementById('stat-dapur');
                    if (statDapur) statDapur.innerHTML = counts.dapur + ' <span class="text-xs font-normal text-gray-500">Meja</span>';

                    const statSelesai = document.getElementById('stat-selesai');
                    if (statSelesai) statSelesai.innerHTML = counts.selesai + ' <span class="text-xs font-normal text-gray-500">Order</span>';

                    const badgeSemua = document.getElementById('badge-semua');
                    if (badgeSemua) badgeSemua.textContent = counts.semua;

                    const badgeVerif = document.getElementById('badge-verifikasi');
                    if (badgeVerif) badgeVerif.textContent = counts.verifikasi;

                    const badgeDapur = document.getElementById('badge-dapur');
                    if (badgeDapur) badgeDapur.textContent = counts.dapur;

                    const badgeSiap = document.getElementById('badge-siap');
                    if (badgeSiap) badgeSiap.textContent = counts.siap;

                    const badgeSelesai = document.getElementById('badge-selesai');
                    if (badgeSelesai) badgeSelesai.textContent = counts.selesai;
                }

                async function konfirmasiOrder(orderCode, buttonEl) {
                    const origHtml = buttonEl ? buttonEl.innerHTML : '';
                    if (buttonEl) {
                        buttonEl.disabled = true;
                        buttonEl.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin mr-1"></i> Memproses...';
                    }

                    try {
                        const verifUrl = '{{ route('api.orders.verifikasi', ['order' => 'PLACEHOLDER']) }}'.replace('PLACEHOLDER', orderCode);
                        const res = await fetch(verifUrl, {
                            method: 'PATCH',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body: JSON.stringify({ payment_status: 'lunas' }),
                        });

                        if (!res.ok) {
                            const errData = await res.json().catch(() => ({}));
                            throw new Error(errData.message || 'Gagal memverifikasi pesanan.');
                        }

                        toast('Pesanan #' + orderCode + ' berhasil dikonfirmasi dan diteruskan ke dapur!');
                        selectedOrderCode = orderCode;
                        await loadOrders();
                    } catch (err) {
                        toast(err.message || 'Terjadi kesalahan.');
                        if (buttonEl) {
                            buttonEl.disabled = false;
                            buttonEl.innerHTML = origHtml;
                        }
                    }
                }

                async function updateStatusOrder(orderCode, status, buttonEl) {
                    const origHtml = buttonEl ? buttonEl.innerHTML : '';
                    if (buttonEl) {
                        buttonEl.disabled = true;
                        buttonEl.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin mr-1"></i> Memproses...';
                    }

                    try {
                        const statusUrl = '{{ route('api.orders.status', ['order' => 'PLACEHOLDER']) }}'.replace('PLACEHOLDER', orderCode);
                        const res = await fetch(statusUrl, {
                            method: 'PATCH',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body: JSON.stringify({ status: status }),
                        });

                        if (!res.ok) {
                            const errData = await res.json().catch(() => ({}));
                            throw new Error(errData.message || 'Gagal mengubah status pesanan.');
                        }

                        const labels = {
                            dapur: 'Diproses Dapur',
                            siap: 'Siap Diantar',
                            selesai: 'Selesai (Meja Bersih)',
                            batal: 'Dibatalkan',
                        };

                        toast('Status pesanan #' + orderCode + ' diubah ke: ' + (labels[status] || status));
                        selectedOrderCode = orderCode;
                        await loadOrders();
                    } catch (err) {
                        toast(err.message || 'Terjadi kesalahan.');
                        if (buttonEl) {
                            buttonEl.disabled = false;
                            buttonEl.innerHTML = origHtml;
                        }
                    }
                }

                function printReceipt(o) {
                    const win = window.open('', '_blank', 'width=420,height=620');
                    if (!win) {
                        toast('Popup blocker aktif. Izinkan popup untuk mencetak struk.');
                        return;
                    }
                    const itemsRows = o.items.map((i) =>
                        `<tr><td>${i.qty}x ${escapeHtml(i.menu_name)}</td><td style="text-align:right">Rp ${Math.round(i.line_total).toLocaleString('id-ID')}</td></tr>`
                    ).join('');

                    win.document.write(`
                        <!DOCTYPE html>
                        <html>
                        <head>
                            <title>Struk #${o.order_code}</title>
                            <style>
                                body { font-family: monospace; font-size: 12px; margin: 20px; line-height: 1.4; color: #000; }
                                .center { text-align: center; }
                                .line { border-top: 1px dashed #000; margin: 8px 0; }
                                table { width: 100%; border-collapse: collapse; }
                                th, td { padding: 3px 0; font-size: 12px; }
                            </style>
                        </head>
                        <body>
                            <div class="center">
                                <h3 style="margin:0">HQ COFFEE &amp; BITES</h3>
                                <p style="margin:2px 0">Sistem Self-Order Pesanara</p>
                                <p style="margin:2px 0">${new Date(o.created_at).toLocaleString('id-ID')}</p>
                            </div>
                            <div class="line"></div>
                            <div>Order: #${o.order_code}</div>
                            <div>Tipe: ${o.order_type === 'take_away' ? 'Take Away' : 'Meja ' + (o.table_number || '-')}</div>
                            <div>Metode: ${o.payment_method.toUpperCase()} (${o.payment_status.toUpperCase()})</div>
                            ${o.note ? `<div>Catatan: ${escapeHtml(o.note)}</div>` : ''}
                            <div class="line"></div>
                            <table>${itemsRows}</table>
                            <div class="line"></div>
                            <table>
                                <tr><td>Subtotal</td><td style="text-align:right">Rp ${Math.round(o.subtotal).toLocaleString('id-ID')}</td></tr>
                                <tr><td>PB1 (10%)</td><td style="text-align:right">Rp ${Math.round(o.tax).toLocaleString('id-ID')}</td></tr>
                                <tr><th>TOTAL</th><th style="text-align:right">Rp ${Math.round(o.total).toLocaleString('id-ID')}</th></tr>
                            </table>
                            <div class="line"></div>
                            <div class="center" style="margin-top:12px">
                                <p>Terima kasih atas kunjungan Anda!</p>
                            </div>
                            <script>window.onload = function() { window.print(); window.close(); }<\/script>
                        </body>
                        </html>
                    `);
                    win.document.close();
                }

                function printKOT(o) {
                    const win = window.open('', '_blank', 'width=420,height=520');
                    if (!win) {
                        toast('Popup blocker aktif. Izinkan popup untuk mencetak KOT.');
                        return;
                    }
                    const itemsRows = o.items.map((i) =>
                        `<tr><td style="font-size:16px; font-weight:bold; padding:4px 0; width:40px;">${i.qty}x</td><td style="font-size:16px; font-weight:bold;">${escapeHtml(i.menu_name)}</td></tr>`
                    ).join('');

                    win.document.write(`
                        <!DOCTYPE html>
                        <html>
                        <head>
                            <title>KOT #${o.order_code}</title>
                            <style>
                                body { font-family: monospace; margin: 15px; color: #000; }
                                .center { text-align: center; }
                                .line { border-top: 2px solid #000; margin: 10px 0; }
                                table { width: 100%; border-collapse: collapse; }
                            </style>
                        </head>
                        <body>
                            <div class="center">
                                <h2 style="margin:0">KITCHEN ORDER TICKET (KOT)</h2>
                                <h1 style="margin:5px 0 0 0; font-size:24px;">${o.order_type === 'take_away' ? 'TAKE AWAY' : 'MEJA ' + (o.table_number || '-')}</h1>
                                <p style="margin:2px 0">Order: #${o.order_code}</p>
                                <p style="margin:2px 0">${new Date(o.created_at).toLocaleTimeString('id-ID')}</p>
                            </div>
                            <div class="line"></div>
                            ${o.note ? `<div style="font-weight:bold; font-size:14px; margin-bottom:8px;">Catatan: ${escapeHtml(o.note)}</div><div class="line"></div>` : ''}
                            <table>${itemsRows}</table>
                            <div class="line"></div>
                            <script>window.onload = function() { window.print(); window.close(); }<\/script>
                        </body>
                        </html>
                    `);
                    win.document.close();
                }

                // Delegasi event klik pada order cards & button
                document.addEventListener('click', function (e) {
                    const btn = e.target.closest('button');
                    const card = e.target.closest('.order-card');

                    if (!btn) {
                        if (card && !e.target.closest('a')) {
                            pilihKartu(card);
                        }
                        return;
                    }

                    if (btn.classList.contains('btn-cek-bukti')) {
                        const targetCard = card || document.querySelector('.order-card.is-selected');
                        if (!targetCard) return;
                        if (proofOrder) proofOrder.textContent = (targetCard.dataset.orderType === 'take_away' ? 'TAKE AWAY' : ('MEJA ' + targetCard.dataset.meja)) + ' • #' + targetCard.dataset.order;
                        if (proofTotal) proofTotal.textContent = targetCard.dataset.total;
                        if (proofTime) proofTime.textContent = targetCard.dataset.payTime;
                        if (proofMethod) proofMethod.textContent = targetCard.dataset.payMethod;
                        if (proofRrn) proofRrn.textContent = targetCard.dataset.rrn;
                        if (proofNote) {
                            proofNote.textContent = targetCard.dataset.payStatus === 'lunas'
                                ? 'QRIS sudah terverifikasi lunas — pesanan diteruskan ke dapur.'
                                : 'Nominal tagihan sesuai — klik Konfirmasi untuk meneruskan pesanan ke dapur.';
                        }
                        setModal(true);
                    } else if (btn.classList.contains('btn-approve')) {
                        const targetCard = card || document.querySelector('.order-card.is-selected');
                        if (!targetCard) return;
                        konfirmasiOrder(targetCard.dataset.order, btn);
                    } else if (btn.classList.contains('btn-advance')) {
                        const targetCard = card || document.querySelector('.order-card.is-selected');
                        if (!targetCard) return;
                        updateStatusOrder(targetCard.dataset.order, 'siap', btn);
                    } else if (btn.classList.contains('btn-finish')) {
                        const targetCard = card || document.querySelector('.order-card.is-selected');
                        if (!targetCard) return;
                        updateStatusOrder(targetCard.dataset.order, 'selesai', btn);
                    } else if (btn.classList.contains('btn-tolak')) {
                        const targetCard = card || document.querySelector('.order-card.is-selected');
                        if (!targetCard) return;
                        if (confirm('Apakah Anda yakin ingin membatalkan pesanan #' + targetCard.dataset.order + '?')) {
                            updateStatusOrder(targetCard.dataset.order, 'batal', btn);
                        }
                    } else if (btn.classList.contains('btn-cetak')) {
                        const targetCard = card || document.querySelector('.order-card.is-selected') || document.querySelector('.order-card');
                        if (!targetCard) {
                            toast('Pilih salah satu pesanan untuk mencetak struk.');
                            return;
                        }
                        const orderObj = ordersDataCache.find((o) => o.order_code === targetCard.dataset.order);
                        if (orderObj) printReceipt(orderObj);
                    } else if (btn.classList.contains('btn-kot')) {
                        const targetCard = card || document.querySelector('.order-card.is-selected') || document.querySelector('.order-card');
                        if (!targetCard) {
                            toast('Pilih salah satu pesanan untuk mencetak KOT.');
                            return;
                        }
                        const orderObj = ordersDataCache.find((o) => o.order_code === targetCard.dataset.order);
                        if (orderObj) printKOT(orderObj);
                    }
                });

                // Muat pesanan dari API
                async function loadOrders() {
                    try {
                        const res = await fetch('{{ route('api.orders.index') }}', {
                            credentials: 'same-origin',
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                        });
                        if (!res.ok) throw new Error('Gagal memuat pesanan.');
                        const orders = await res.json();
                        ordersDataCache = orders;

                        updateKPIsAndBadges(orders);

                        const currentPendingCount = orders.filter((o) => o.status === 'pending' || o.status === 'verifikasi').length;
                        if (previousPendingCount !== null && currentPendingCount > previousPendingCount && audioOn) {
                            playChime();
                        }
                        previousPendingCount = currentPendingCount;

                        ordersList.innerHTML = '';
                        if (orders.length === 0) {
                            if (ordersEmpty) ordersEmpty.classList.remove('hidden');
                            clearSidePanel();
                            return;
                        }

                        if (ordersEmpty) ordersEmpty.classList.add('hidden');

                        orders.forEach((o) => {
                            const tableLabel = o.order_type === 'take_away' ? 'TAKE AWAY' : ('MEJA ' + String(o.table_number || '').padStart(2, '0'));
                            const totalQty = o.items.reduce((s, i) => s + i.qty, 0);
                            const itemsHtml = o.items.map((i) =>
                                '<div class="flex justify-between font-medium border-t border-gray-50 pt-1.5">' +
                                    '<span>' + i.qty + 'x ' + escapeHtml(i.menu_name) + '</span>' +
                                    '<span class="item-price text-gray-600">' + formatRupiah(Math.round(i.line_total)) + '</span>' +
                                '</div>'
                            ).join('');

                            const card = document.createElement('div');
                            card.className = 'order-card bg-white rounded-2xl p-4 border border-gray-100 shadow-sm space-y-3 cursor-pointer transition hover:shadow-md';
                            card.dataset.order = o.order_code;
                            card.dataset.status = o.status;
                            card.dataset.meja = o.table_number ? String(o.table_number).padStart(2, '0') : '-';
                            card.dataset.floor = o.table_number && o.table_number <= 7 ? '1' : (o.table_number ? '2' : '1');
                            card.dataset.orderType = o.order_type || (o.table_number ? 'dine_in' : 'take_away');
                            card.dataset.total = formatRupiah(Math.round(o.total));
                            card.dataset.payStatus = o.payment_status;
                            card.dataset.payMethod = o.payment_method === 'qris' ? 'QRIS GPN' : 'Kasir Tunai';
                            card.dataset.payTime = relativeTime(o.created_at);
                            card.dataset.rrn = o.order_code;
                            card.dataset.pemesan = o.order_type === 'take_away' ? 'Pelanggan Take Away' : ('Meja ' + (o.table_number || '-'));
                            card.dataset.note = o.note || '';

                            let actionHtml = '';
                            if (o.status === 'pending' || o.status === 'verifikasi') {
                                actionHtml = '<button type="button" class="btn-approve bg-[#7C593C] text-white font-bold px-3 py-1.5 rounded-xl hover:bg-[#5E432D] text-xs transition flex items-center">' +
                                        '<i class="fa-solid fa-check mr-1.5"></i> Konfirmasi' +
                                    '</button>' +
                                    (o.payment_method === 'qris' ? '<button type="button" class="btn-cek-bukti bg-amber-50 text-amber-700 hover:bg-amber-100 font-bold px-2.5 py-1.5 rounded-xl text-xs transition"><i class="fa-solid fa-receipt mr-1"></i> Cek Bukti</button>' : '') +
                                    '<button type="button" class="btn-tolak bg-rose-50 text-rose-600 font-bold px-2.5 py-1.5 rounded-xl hover:bg-rose-100 text-xs transition" title="Batalkan Pesanan"><i class="fa-solid fa-xmark"></i></button>';
                            } else if (o.status === 'dapur') {
                                actionHtml = '<button type="button" class="btn-advance bg-[#7C593C] text-white font-bold px-3 py-1.5 rounded-xl hover:bg-[#5E432D] text-xs transition flex items-center">' +
                                        '<i class="fa-solid fa-bell-concierge mr-1.5"></i> Siap Diantar' +
                                    '</button>' +
                                    '<button type="button" class="btn-tolak bg-rose-50 text-rose-600 font-bold px-2.5 py-1.5 rounded-xl hover:bg-rose-100 text-xs transition" title="Batalkan Pesanan"><i class="fa-solid fa-xmark"></i></button>';
                            } else if (o.status === 'siap') {
                                actionHtml = '<button type="button" class="btn-finish bg-emerald-500 text-white font-bold px-3 py-1.5 rounded-xl hover:bg-emerald-600 text-xs transition flex items-center">' +
                                        '<i class="fa-solid fa-circle-check mr-1.5"></i> Selesai' +
                                    '</button>';
                            } else if (o.status === 'selesai') {
                                actionHtml = '<span class="text-emerald-600 font-bold text-xs flex items-center"><i class="fa-solid fa-check-double mr-1"></i> Selesai</span>';
                            } else if (o.status === 'batal') {
                                actionHtml = '<span class="text-rose-600 font-bold text-xs flex items-center"><i class="fa-solid fa-ban mr-1"></i> Dibatalkan</span>';
                            }

                            card.innerHTML =
                                '<div class="flex flex-wrap justify-between items-start gap-2">' +
                                    '<div class="flex items-center space-x-3">' +
                                        '<span class="card-meja bg-[#E9D9C7] text-[#5E432D] font-bold px-3 py-1 rounded-xl text-xs">' + tableLabel + '</span>' +
                                        '<div>' +
                                            '<span class="card-order font-bold text-gray-900">#' + escapeHtml(o.order_code) + '</span>' +
                                            (o.status === 'pending' || o.status === 'verifikasi' ? '<span class="card-chip bg-amber-100 text-amber-800 font-bold text-[9px] px-2 py-0.5 rounded-full ml-2">PESANAN BARU</span>' : '') +
                                            '<p class="text-[10px] text-gray-400 mt-0.5">' + relativeTime(o.created_at) + ' • ' + formatRupiah(Math.round(o.total)) + (o.note ? ' • <span class="text-amber-600 font-medium">Catatan: ' + escapeHtml(o.note) + '</span>' : '') + '</p>' +
                                        '</div>' +
                                    '</div>' +
                                    statusBadge(o.status) +
                                '</div>' +

                                '<div class="space-y-1.5 border-t border-b border-gray-50 py-2.5">' +
                                    itemsHtml +
                                '</div>' +

                                '<div class="flex flex-wrap justify-between items-center gap-2 pt-1">' +
                                    '<span class="font-bold text-xs">Total: <strong class="text-[#5E432D] text-sm">' + formatRupiah(Math.round(o.total)) + '</strong> <span class="text-gray-400 font-normal text-[10px]">(' + totalQty + ' Item • ' + (o.payment_method === 'qris' ? 'QRIS' : 'Kasir Tunai') + ')</span></span>' +
                                    '<div class="card-action flex items-center space-x-1.5">' +
                                        actionHtml +
                                    '</div>' +
                                '</div>';

                            ordersList.appendChild(card);
                        });

                        terapkanFilter();

                        // Pertahankan pilihan kartu yang sedang aktif atau pilih kartu pertama
                        let targetCard = null;
                        if (selectedOrderCode) {
                            targetCard = ordersList.querySelector(`.order-card[data-order="${selectedOrderCode}"]`);
                        }
                        if (!targetCard) {
                            targetCard = ordersList.querySelector('.order-card:not(.hidden)');
                        }
                        if (targetCard) {
                            pilihKartu(targetCard);
                        } else {
                            clearSidePanel();
                        }
                    } catch (e) {
                        console.error('Error loading orders:', e);
                        if (ordersList) {
                            ordersList.innerHTML = '<p class="text-center text-xs text-red-500 bg-white rounded-2xl p-4">Gagal memuat pesanan dari server.</p>';
                        }
                    }
                }

                loadOrders();
                setInterval(loadOrders, 5000); // Polling update tiap 5 detik
            });
        </script>

    </body>
</html>