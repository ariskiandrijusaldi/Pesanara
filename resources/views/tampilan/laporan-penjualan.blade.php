<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Laporan Penjualan — HQ Coffee & Bites</title>

        <script>document.documentElement.classList.add('js');</script>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    @php
        $rupiah = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
        $w = 520; $h = 140;
    @endphp

    <body class="min-h-screen overflow-x-hidden bg-[#FAFAFC] font-sans text-slate-600 antialiased">
        <a href="javascript:history.back()"
           class="fixed top-4 left-4 z-50 inline-flex items-center gap-2 rounded-xl border border-[#DBC7B0] bg-white px-3 py-2 text-sm font-medium text-slate-600 shadow-sm hover:bg-[#F4EBDF] transition">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M19 12H5M12 19l-7-7 7-7" />
            </svg>
            Kembali
        </a>

        {{-- ===================== NAVBAR ===================== --}}
        <header class="border-b border-[#E9D9C7] bg-white">
            <div class="mx-auto flex max-w-5xl items-center justify-between gap-4 px-5 py-3 sm:px-6 lg:px-8">
                <a href="#" class="flex items-center gap-2.5">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-[#7C593C] text-white shadow-md shadow-[#7C593C]/30">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 8h12v5a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4V8Z" />
                            <path d="M16 9h1.5a2.5 2.5 0 0 1 0 5H16" />
                        </svg>
                    </span>
                    <span class="leading-tight">
                        <span class="block text-sm font-bold text-[#3D2C1E]">HQ Coffee &amp; Bites</span>
                        <span class="block text-[10px] font-semibold uppercase tracking-wider text-[#5E432D]">Owner Portal</span>
                    </span>
                </a>

                <div class="flex items-center gap-2.5">
                    <span class="hidden text-right leading-tight sm:block">
                        <span class="block text-xs font-semibold text-[#3D2C1E]">{{ auth()->user()->name }}</span>
                        <span class="block text-[10px] text-slate-500">{{ auth()->user()->email }}</span>
                    </span>
                    <span class="grid h-8 w-8 place-items-center rounded-full bg-[#7C593C] text-white">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4" /><path d="M4 21a8 8 0 0 1 16 0" /></svg>
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-full border border-[#DBC7B0] bg-white px-4 py-2 text-xs font-semibold text-slate-600 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>

            {{-- Navigasi mobile --}}
            <nav class="flex gap-1 border-t border-[#E9D9C7] px-5 py-2 sm:hidden" aria-label="Navigasi owner mobile">
                <a href="#" aria-current="page" class="flex-1 rounded-lg bg-[#F4EBDF] py-2 text-center text-xs font-semibold text-[#5E432D]">Ringkasan Laporan</a>
                <a href="{{ route('admin.menus.index') }}" class="flex-1 rounded-lg py-2 text-center text-xs font-semibold text-slate-600">Kelola Menu</a>
            </nav>
        </header>

        <main class="mx-auto max-w-5xl px-5 py-8 sm:px-6 lg:px-8">

            {{-- ===================== JUDUL & AKSI ===================== --}}
            <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                <div class="reveal">
                    <p class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-[#5E432D]">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v18h18M7 15l4-4 3 3 5-6" /></svg>
                        Owner Financial Overview
                    </p>
                    <h1 class="mt-2 text-3xl font-bold tracking-tight text-[#3D2C1E] sm:text-4xl">Laporan Penjualan</h1>
                    <p class="mt-2 text-sm text-slate-500">Tinjauan omzet bersih dan performa penjualan 100% cashless QRIS.</p>
                </div>

                <div class="reveal flex flex-wrap items-center gap-1 self-start rounded-xl border border-[#E9D9C7] bg-white p-1 shadow-sm lg:self-auto" id="period-tabs" style="--reveal-delay: 80ms">
                    <button type="button" data-period="harian" class="period-btn inline-flex items-center gap-1.5 rounded-lg bg-[#F4EBDF] px-3 py-1.5 text-xs font-semibold text-[#5E432D]">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2" /><path d="M3 10h18M8 3v4M16 3v4" /></svg>
                        Laporan Harian
                    </button>
                    <button type="button" data-period="bulanan" class="period-btn inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:bg-[#F4EBDF]">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2" /><path d="M3 10h18M8 3v4M16 3v4" /></svg>
                        Laporan Bulanan
                    </button>
                    <label id="month-picker-wrap" class="hidden items-center gap-1.5 px-2 text-xs font-medium text-slate-600">
                        Bulan
                        <input id="report-month" type="month" class="rounded-lg border border-[#DBC7B0] bg-white px-2 py-1.5 text-xs text-[#3D2C1E] focus:outline-none focus:ring-2 focus:ring-[#B89A79]" aria-label="Pilih bulan laporan">
                    </label>
                    <span class="mx-1 h-4 w-px bg-[#E9D9C7]" aria-hidden="true"></span>
                </div>
            </div>

            {{-- ===================== KARTU RINGKASAN ===================== --}}
            <section class="reveal stagger mt-8 grid gap-4 md:grid-cols-3" aria-label="Ringkasan hari ini">
                <article class="rounded-2xl border border-[#E9D9C7] bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between">
                        <p id="report-revenue-label" class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Omzet Hari Ini</p>
                        <span class="grid h-7 w-7 place-items-center rounded-lg bg-[#E9D9C7] text-[#5E432D]">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="6" width="20" height="12" rx="2" /><circle cx="12" cy="12" r="2.5" /></svg>
                        </span>
                    </div>
                    <p id="report-revenue" class="mt-4 text-3xl font-bold tracking-tight text-[#3D2C1E]">Rp 0</p>
                    <p class="mt-1 inline-flex items-center gap-1 text-xs font-medium text-[#5E432D]">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 17 6-6 4 4 8-8M15 7h6v6" /></svg>
                        <span id="report-change">Belum ada pembanding kemarin</span>
                    </p>
                    <div class="mt-5 flex items-center justify-between border-t border-[#EADCC9] pt-3 text-xs">
                        <span id="report-date" class="text-slate-500"></span>
                        <span class="rounded-full bg-[#E9D9C7] px-2 py-0.5 text-[10px] font-bold text-[#5E432D]">100% QRIS</span>
                    </div>
                </article>

                <article class="rounded-2xl border border-[#E9D9C7] bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between">
                        <p id="report-orders-label" class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Pesanan Berhasil Hari Ini</p>
                        <span class="grid h-7 w-7 place-items-center rounded-lg bg-[#E9D9C7] text-[#5E432D]">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 3h12v18l-3-2-3 2-3-2-3 2V3ZM9 8h6M9 12h6" /></svg>
                        </span>
                    </div>
                    <p class="mt-4 flex items-baseline gap-2"><span id="report-orders" class="text-3xl font-bold tracking-tight text-[#3D2C1E]">0</span><span class="text-lg text-slate-600">Pesanan</span></p>
                    <p class="mt-1 inline-flex items-center gap-1 text-xs font-medium text-[#5E432D]">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9" /><path d="m9 12 2 2 4-4" /></svg>
                        Semua transaksi sukses
                    </p>
                    <div class="mt-5 flex items-center justify-between border-t border-[#EADCC9] pt-3 text-xs">
                        <span class="text-slate-500">Status Kasir</span>
                        <span class="font-semibold text-[#3D2C1E]">Tutup Kasir Klop</span>
                    </div>
                </article>

                <article class="rounded-2xl border border-[#E9D9C7] bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Rata-Rata Transaksi</p>
                        <span class="grid h-7 w-7 place-items-center rounded-lg bg-[#E9D9C7] text-[#5E432D]">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h10M4 12h16M4 18h10M18 4v4M18 16v4" /></svg>
                        </span>
                    </div>
                    <p id="report-average" class="mt-4 text-3xl font-bold tracking-tight text-[#3D2C1E]">Rp 0</p>
                    <p class="mt-1 inline-flex items-center gap-1 text-xs font-medium text-slate-500">
                        <svg class="h-3.5 w-3.5 text-[#5E432D]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M5 12h3v7H5zM10.5 5h3v14h-3zM16 9h3v10h-3z" /></svg>
                        Rerata belanja per struk
                    </p>
                    <div class="mt-5 flex items-center justify-between border-t border-[#EADCC9] pt-3 text-xs">
                        <span class="text-slate-500">Metode Bayar</span>
                        <span class="font-semibold text-[#3D2C1E]">QRIS Dinamis</span>
                    </div>
                </article>
            </section>

            {{-- ===================== REKAP HARIAN ===================== --}}
            <section class="mt-8 rounded-2xl border border-[#E9D9C7] bg-white p-5 shadow-sm sm:p-6">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <h2 id="report-table-title" class="text-lg font-bold text-[#3D2C1E]">Rekap Penjualan Harian</h2>
                        <p id="report-table-description" class="mt-0.5 text-xs text-slate-500">Histori penerimaan harian 5 hari ke belakang.</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 self-start rounded-full border border-[#DBC7B0] bg-[#F4EBDF] px-3 py-1 text-[10px] font-semibold text-[#5E432D]">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3 4 6v6c0 4.5 3.4 8 8 9 4.6-1 8-4.5 8-9V6l-8-3Z" /><path d="m9 12 2 2 4-4" /></svg>
                        Terverifikasi Sistem Finansial
                    </span>
                </div>

                <div class="mt-5 overflow-x-auto">
                    <table class="w-full min-w-[620px] text-left text-xs">
                        <thead>
                            <tr class="bg-[#F4EBDF] text-[10px] font-bold uppercase tracking-wider text-slate-500">
                                <th scope="col" class="rounded-l-lg px-4 py-3">Tanggal</th>
                                <th scope="col" class="px-4 py-3">Jumlah Pesanan</th>
                                <th scope="col" class="px-4 py-3">Omzet QRIS</th>
                                <th scope="col" class="rounded-r-lg px-4 py-3 text-right">Status Setoran</th>
                            </tr>
                        </thead>
                        <tbody id="report-daily-rows" class="divide-y divide-[#EADCC9]"></tbody>
                    </table>
                </div>
            </section>

            {{-- ===================== KURVA PENJUALAN ===================== --}}
            <section class="mt-8 rounded-2xl border border-[#E9D9C7] bg-white p-5 shadow-sm sm:p-6">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-[#3D2C1E]">Kurva Ritme Penjualan</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Tren pergerakan akumulasi penjualan sepanjang siklus operasional</p>
                    </div>
                    <span class="inline-flex items-center gap-2 self-start text-[10px] font-semibold text-slate-600">
                        <span class="h-2 w-2 rounded-full bg-[#5E432D]"></span> Omzet Bersih QRIS
                    </span>
                </div>

                <div class="mt-6">
                    <svg viewBox="0 0 {{ $w }} {{ $h }}" class="h-44 w-full" preserveAspectRatio="none" role="img" aria-label="Grafik kurva omzet bersih QRIS selama empat minggu">
                        <defs>
                            <linearGradient id="area-fill" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#7C593C" stop-opacity="0.18" />
                                <stop offset="100%" stop-color="#7C593C" stop-opacity="0" />
                            </linearGradient>
                        </defs>
                        <polygon id="report-area" points="" fill="url(#area-fill)" />
                        <polyline id="report-line" points="" fill="none" stroke="#5E432D" stroke-width="3" stroke-linejoin="round" stroke-linecap="round" vector-effect="non-scaling-stroke" />
                    </svg>

                    {{-- Titik ditaruh sebagai elemen HTML agar tetap bulat saat SVG melebar --}}
                    <div class="relative -mt-44 h-44 w-full" aria-hidden="true">
                        <div id="report-points" class="contents"></div>
                    </div>

                    <div class="mt-3 flex justify-between border-t border-[#EADCC9] pt-3 text-[11px] font-medium text-slate-500">
                        <div id="report-week-labels" class="flex w-full justify-between"></div>
                    </div>
                </div>
            </section>
        </main>

        {{-- ===================== FOOTER ===================== --}}
        <footer class="mt-6 border-t border-[#E9D9C7] bg-white">
            <div class="mx-auto flex max-w-5xl flex-col items-center justify-between gap-2 px-5 py-4 text-[11px] text-slate-500 sm:flex-row sm:px-6 lg:px-8">
                <p><span class="mr-2 font-bold uppercase text-[#5E432D]">HQ Coffee &amp; Bites</span>· Sistem Manajemen &amp; Portofolio Bisnis Terpadu</p>
                <p>© {{ date('Y') }} HQ Coffee &amp; Bites. Hak Cipta Dilindungi.</p>
            </div>
        </footer>

        <p class="mx-auto max-w-5xl px-5 pb-4 text-right text-[10px] text-slate-500 sm:px-6 lg:px-8">Terakhir diperbarui <span id="report-updated">—</span></p>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const buttons = document.querySelectorAll('.period-btn');
                let currentPeriod = 'harian';
                const monthInput = document.getElementById('report-month');
                const monthPicker = document.getElementById('month-picker-wrap');
                monthInput.value = new Date().toLocaleDateString('sv-SE', { timeZone: 'Asia/Jakarta' }).slice(0, 7);
                buttons.forEach((btn) => {
                    btn.addEventListener('click', () => {
                        currentPeriod = btn.dataset.period;
                        monthPicker.classList.toggle('hidden', currentPeriod !== 'bulanan');
                        monthPicker.classList.toggle('inline-flex', currentPeriod === 'bulanan');
                        buttons.forEach((b) => {
                            const on = b === btn;
                            b.classList.toggle('bg-[#F4EBDF]', on);
                            b.classList.toggle('text-[#5E432D]', on);
                            b.classList.toggle('text-slate-600', !on);
                        });
                        refreshReport();
                    });
                });

                const money = value => 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(value);
                const animate = element => { element.classList.add('scale-105', 'text-[#7C593C]'); setTimeout(() => element.classList.remove('scale-105', 'text-[#7C593C]'), 350); };
                let previous = '';
                monthInput.addEventListener('change', () => { previous = ''; refreshReport(); });
                async function refreshReport() {
                    if (document.hidden) return;
                    try {
                        const query = new URLSearchParams({ period: currentPeriod });
                        if (currentPeriod === 'bulanan') query.set('month', monthInput.value);
                        const response = await fetch(@json(route('api.owner.laporan')) + '?' + query.toString(), { headers: { Accept: 'application/json' }, cache: 'no-store' });
                        if (!response.ok) throw new Error('Gagal memuat laporan');
                        const data = await response.json();
                        const signature = JSON.stringify({ ...data, updated_at: undefined });
                        if (signature !== previous) {
                            const revenue = document.getElementById('report-revenue');
                            revenue.textContent = money(data.omzet); animate(revenue);
                            const orders = document.getElementById('report-orders'); orders.textContent = data.pesanan; animate(orders);
                            const average = document.getElementById('report-average'); average.textContent = money(data.rata_rata); animate(average);
                            document.getElementById('report-change').textContent = data.perubahan_persen === null ? (currentPeriod === 'bulanan' ? 'Belum ada pembanding bulan lalu' : 'Belum ada pembanding kemarin') : `${data.perubahan_persen >= 0 ? '+' : ''}${data.perubahan_persen.toFixed(1)}% dibanding ${currentPeriod === 'bulanan' ? 'bulan lalu' : 'kemarin'}`;
                            document.getElementById('report-revenue-label').textContent = currentPeriod === 'bulanan' ? 'Omzet Bulanan' : 'Omzet Hari Ini';
                            document.getElementById('report-orders-label').textContent = currentPeriod === 'bulanan' ? 'Pesanan Berhasil Bulanan' : 'Pesanan Berhasil Hari Ini';
                            document.getElementById('report-date').textContent = currentPeriod === 'bulanan' ? new Intl.DateTimeFormat('id-ID', { month: 'long', year: 'numeric', timeZone: 'Asia/Jakarta' }).format(new Date(`${monthInput.value}-01T12:00:00+07:00`)) : data.rekap[0].tanggal;
                            document.getElementById('report-table-title').textContent = currentPeriod === 'bulanan' ? 'Rekap Penjualan Bulanan' : 'Rekap Penjualan Harian';
                            document.getElementById('report-table-description').textContent = currentPeriod === 'bulanan' ? 'Rincian transaksi sukses per hari pada bulan yang dipilih.' : 'Histori penerimaan harian 5 hari ke belakang.';
                            document.getElementById('report-daily-rows').innerHTML = data.rekap.map(day => `<tr><td class="px-4 py-4"><p class="font-semibold text-[#3D2C1E]">${day.tanggal}</p>${day.today ? '<p class="text-[10px] font-medium text-[#5E432D]">Hari ini</p>' : ''}</td><td class="px-4 py-4 text-slate-600">${day.pesanan} Pesanan</td><td class="px-4 py-4 font-semibold text-[#3D2C1E]">${money(day.omzet)}</td><td class="px-4 py-4 text-right">${day.pesanan ? 'Selesai &amp; Klop' : 'Belum ada transaksi'}</td></tr>`).join('');
                            const vals = data.mingguan.map(item => item.omzet), max = Math.max(...vals, 1), pts = vals.map((v, i) => `${14 + (492 * i / Math.max(vals.length - 1, 1))},${126 - (112 * v / max)}`), line = pts.join(' ');
                            document.getElementById('report-line').setAttribute('points', line);
                            document.getElementById('report-area').setAttribute('points', `${line} 506,140 14,140`);
                            document.getElementById('report-points').innerHTML = pts.map(point => { const [x,y] = point.split(','); return `<span class="absolute h-2.5 w-2.5 -translate-x-1/2 -translate-y-1/2 rounded-full border-2 border-[#5E432D] bg-white" style="left:${(x/520*100).toFixed(2)}%;top:${(y/140*100).toFixed(2)}%"></span>`; }).join('');
                            document.getElementById('report-week-labels').innerHTML = data.mingguan.map((item, i) => `<span class="${i === data.mingguan.length - 1 ? 'font-semibold text-[#5E432D]' : ''}">${item.label}</span>`).join('');
                            previous = signature;
                        }
                        document.getElementById('report-updated').textContent = data.updated_at;
                    } catch (error) { console.error(error); }
                }
                refreshReport();
                setInterval(refreshReport, 5000);
                document.addEventListener('visibilitychange', () => { if (!document.hidden) refreshReport(); });
            });
        </script>
    </body>
</html>
