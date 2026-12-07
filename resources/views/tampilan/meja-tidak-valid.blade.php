<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Meja Tidak Valid — HQ Coffee &amp; Bites</title>

        <script>document.documentElement.classList.add('js');</script>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="flex min-h-screen items-center justify-center bg-[#FAFAFC] px-5 py-10 font-sans text-slate-600 antialiased">
        <a href="javascript:history.back()"
           class="fixed top-5 left-5 z-50 inline-flex items-center gap-2 rounded-xl border border-[#DBC7B0] bg-white px-3 py-2 text-sm font-medium text-slate-600 shadow-sm hover:bg-[#F4EBDF] transition">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M19 12H5M12 19l-7-7 7-7" />
            </svg>
            Kembali
        </a>
        <main class="w-full max-w-md rounded-3xl border border-[#E9D9C7] bg-white p-8 text-center shadow-[0_20px_60px_rgba(61,44,30,0.10)]">
            <span class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-red-50 text-red-500">
                <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 9v4M12 17h.01" />
                    <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" />
                </svg>
            </span>

            <h1 class="mt-6 text-2xl font-bold tracking-tight text-[#3D2C1E]">Nomor Meja Tidak Valid</h1>
            <p class="mt-3 text-sm leading-relaxed text-slate-500">
                Halaman ini hanya bisa dibuka melalui QR Code yang tersedia di meja.
                Pastikan kamu memindai QR Code Meja 1 sampai Meja {{ $tableCount }}.
            </p>

            <div class="mt-6 rounded-2xl border border-dashed border-[#DBC7B0] bg-[#FAFAFC] p-4 text-xs leading-relaxed text-slate-500">
                Contoh tautan yang benar: <span class="font-semibold text-[#5E432D]">?meja=1</span> sampai
                <span class="font-semibold text-[#5E432D]">?meja={{ $tableCount }}</span>.
            </div>

            <div class="mt-6 flex flex-col gap-2.5">
                <a href="{{ route('pemesanan', ['tipe' => 'take_away']) }}"
                   class="inline-flex w-full items-center justify-center gap-1.5 rounded-full bg-amber-500 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-amber-600">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>
                    </svg>
                    Pesan Take Away (Bawa Pulang)
                </a>

                <a href="{{ route('landing') }}"
                   class="inline-flex w-full items-center justify-center rounded-full border border-[#DBC7B0] bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-[#F4EBDF] hover:text-[#5E432D]">
                    Kembali ke Beranda
                </a>
            </div>
            <p class="mt-4 text-xs text-slate-400">Butuh bantuan? Panggil staff atau tanyakan ke kasir.</p>
        </main>
    </body>
</html>
