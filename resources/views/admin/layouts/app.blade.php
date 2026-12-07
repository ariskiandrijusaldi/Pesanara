<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title', 'Kelola Menu') — HQ Coffee &amp; Bites</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="min-h-screen bg-[#FAFAFC] font-sans text-slate-600 antialiased">
        <header class="sticky top-0 z-40 border-b border-[#E9D9C7] bg-white/95 backdrop-blur-md">
            <div class="mx-auto flex max-w-6xl flex-col gap-3 px-5 py-3 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8">
                <div class="flex items-center justify-between gap-4">
                    <a href="{{ route('admin.menus.index') }}" class="flex items-center gap-2.5">
                        <span class="grid h-10 w-10 place-items-center rounded-xl bg-[#7C593C] text-white shadow-md shadow-[#7C593C]/30">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 8h12v5a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4V8Z" />
                                <path d="M16 9h1.5a2.5 2.5 0 0 1 0 5H16" />
                                <path d="M7 4.5v1.5M10 3.5v2.5M13 4.5v1.5" />
                            </svg>
                        </span>
                        <span class="leading-tight">
                            <span class="block text-sm font-bold text-[#3D2C1E]">HQ Coffee &amp; Bites</span>
                            <span class="block text-[10px] font-semibold uppercase tracking-wider text-[#5E432D]">Admin Panel</span>
                        </span>
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="lg:hidden">
                        @csrf
                        <button type="submit" class="rounded-full border border-[#DBC7B0] bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600">
                            Keluar
                        </button>
                    </form>
                </div>

                <nav class="flex flex-wrap items-center gap-1.5" aria-label="Navigasi admin">
                    @if (auth()->user()->role === 'owner')
                        <a href="{{ route('admin.menus.index') }}"
                           class="rounded-full px-3.5 py-2 text-xs font-semibold transition {{ request()->routeIs('admin.menus.*') ? 'bg-[#F4EBDF] text-[#5E432D]' : 'text-slate-600 hover:bg-[#F4EBDF] hover:text-[#5E432D]' }}">
                            Kelola Menu
                        </a>
                        <a href="{{ route('stok-menu') }}"
                           class="rounded-full px-3.5 py-2 text-xs font-semibold text-slate-600 transition hover:bg-[#F4EBDF] hover:text-[#5E432D]">
                            Stok Menu
                        </a>
                        <a href="{{ route('laporan-penjualan') }}"
                           class="rounded-full px-3.5 py-2 text-xs font-semibold text-slate-600 transition hover:bg-[#F4EBDF] hover:text-[#5E432D]">
                            Laporan
                        </a>
                    @else
                        <a href="{{ route('stok-menu') }}"
                           class="rounded-full px-3.5 py-2 text-xs font-semibold text-slate-600 transition hover:bg-[#F4EBDF] hover:text-[#5E432D]">
                            Stok Menu
                        </a>
                    @endif

                    <span class="ml-2 hidden items-center gap-2 rounded-full bg-[#F4EBDF] py-1 pl-1 pr-3 sm:flex">
                        <span class="grid h-7 w-7 place-items-center rounded-full bg-[#7C593C] text-[10px] font-bold text-white">
                            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                        </span>
                        <span class="text-xs font-semibold text-[#3D2C1E]">{{ auth()->user()->name }}</span>
                    </span>

                    <form method="POST" action="{{ route('logout') }}" class="hidden lg:block">
                        @csrf
                        <button type="submit" class="rounded-full border border-[#DBC7B0] bg-white px-3.5 py-2 text-xs font-semibold text-slate-600 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600">
                            Keluar
                        </button>
                    </form>
                </nav>
            </div>
        </header>

        <main class="mx-auto max-w-6xl px-5 py-8 sm:px-6 lg:px-8">
            @yield('content')
        </main>

        @if (session('status'))
            <div id="action-toast" class="action-popup fixed left-1/2 top-1/2 z-[100] flex w-[min(90vw,24rem)] items-start gap-3 rounded-2xl border border-emerald-200 bg-white p-5 text-[#3D2C1E] shadow-[0_18px_50px_rgba(61,44,30,0.18)]" role="status" aria-live="polite">
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-emerald-100 text-emerald-700">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6" /></svg>
                </span>
                <div class="min-w-0 flex-1 pt-0.5">
                    <p class="text-sm font-bold">Berhasil</p>
                    <p class="mt-0.5 text-sm text-slate-600">{{ session('status') }}</p>
                </div>
                <button type="button" class="toast-close rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup notifikasi">&times;</button>
            </div>
        @endif

        <dialog id="delete-menu-dialog" class="fixed left-1/2 top-1/2 m-0 w-[min(90vw,26rem)] -translate-x-1/2 -translate-y-1/2 rounded-3xl border-0 bg-transparent p-0 text-[#3D2C1E] shadow-none backdrop:bg-slate-950/45 backdrop:backdrop-blur-sm">
            <div class="rounded-3xl border border-[#E9D9C7] bg-white p-6 shadow-2xl">
                <span class="grid h-12 w-12 place-items-center rounded-2xl bg-red-50 text-red-600">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v6m6-6v6" /></svg>
                </span>
                <h2 class="mt-4 text-lg font-bold">Hapus menu ini?</h2>
                <p class="mt-2 text-sm leading-relaxed text-slate-500">Menu <strong id="delete-menu-name" class="text-[#3D2C1E]"></strong> akan dihapus. Riwayat pesanan tetap tersimpan.</p>
                <div class="mt-6 flex justify-end gap-2">
                    <button type="button" data-delete-cancel class="rounded-xl border border-[#DBC7B0] px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-[#FAFAFC]">Batal</button>
                    <button type="button" data-delete-confirm class="rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-700">Ya, hapus menu</button>
                </div>
            </div>
        </dialog>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const toast = document.getElementById('action-toast');
                if (toast) {
                    const dismissToast = () => toast.remove();
                    toast.querySelector('.toast-close')?.addEventListener('click', dismissToast);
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
                dialog?.querySelector('[data-delete-confirm]')?.addEventListener('click', () => {
                    if (formToDelete) formToDelete.submit();
                });
                dialog?.addEventListener('click', (event) => {
                    if (event.target === dialog) dialog.close();
                });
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

        @stack('scripts')
    </body>
</html>
