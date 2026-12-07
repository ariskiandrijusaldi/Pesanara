@extends('admin.layouts.app')

@section('title', 'Kelola Menu')

@section('content')
    <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <span class="inline-flex items-center rounded-full bg-[#E9D9C7] px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-[#5E432D]">
                Manajemen Katalog
            </span>
            <h1 class="mt-3 text-3xl font-bold tracking-tight text-[#3D2C1E] sm:text-4xl">Kelola Menu</h1>
            <p class="mt-2 max-w-xl text-sm leading-relaxed text-slate-500">
                Tambah, ubah, dan atur foto menu. Semua foto ditampilkan langsung dari folder
                <span class="font-semibold text-[#5E432D]">public/images/menu</span>.
            </p>
        </div>

        <a href="{{ route('admin.menus.create') }}"
           class="inline-flex shrink-0 items-center justify-center gap-2 rounded-full bg-[#7C593C] px-5 py-3 text-sm font-semibold text-white shadow-md shadow-[#7C593C]/25 transition hover:bg-[#5E432D]">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="9" />
                <path d="M12 8v8M8 12h8" />
            </svg>
            Tambah Menu
        </a>
    </div>

    <div class="-mx-1 mt-6 overflow-x-auto px-1 pb-1">
        <div class="flex w-max items-center gap-2">
            <a href="{{ route('admin.menus.index') }}"
               class="whitespace-nowrap rounded-full border px-4 py-2 text-xs font-semibold transition {{ $categoryId === 0 ? 'border-transparent bg-[#7C593C] text-white shadow-sm' : 'border-[#DBC7B0] bg-white text-slate-600 hover:bg-[#F4EBDF] hover:text-[#5E432D]' }}">
                Semua ({{ $categories->sum('menus_count') }})
            </a>
            @foreach ($categories as $category)
                <a href="{{ route('admin.menus.index', ['category' => $category->id]) }}"
                   class="whitespace-nowrap rounded-full border px-4 py-2 text-xs font-semibold transition {{ $categoryId === $category->id ? 'border-transparent bg-[#7C593C] text-white shadow-sm' : 'border-[#DBC7B0] bg-white text-slate-600 hover:bg-[#F4EBDF] hover:text-[#5E432D]' }}">
                    {{ $category->name }} ({{ $category->menus_count }})
                </a>
            @endforeach
        </div>
    </div>

    <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @forelse ($menus as $menu)
            @php($available = $menu->is_available && $menu->stock > 0)

            <article class="group flex flex-col overflow-hidden rounded-2xl border border-[#E9D9C7] bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-[0_16px_40px_rgba(61,44,30,0.10)]">
                <div class="relative aspect-square w-full overflow-hidden bg-[#F4EBDF]">
                    <img src="{{ $menu->image_url }}"
                         alt="{{ $menu->name }}"
                         loading="lazy"
                         class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                         onerror="this.onerror=null;this.src='{{ asset('images/no-image.png') }}'">

                    @unless ($available)
                        <div class="absolute inset-0 grid place-items-center bg-black/45 backdrop-blur-[1px]">
                            <span class="rounded-full bg-red-500 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-white shadow-md">
                                Habis
                            </span>
                        </div>
                    @endunless

                    <span class="absolute top-3 left-3 rounded-full bg-black/60 px-2.5 py-1 text-[10px] font-semibold text-white backdrop-blur-sm">
                        {{ $menu->category?->name ?? 'Menu' }}
                    </span>
                </div>

                <div class="flex flex-1 flex-col p-4">
                    <h2 class="line-clamp-1 text-base font-bold text-[#3D2C1E]" title="{{ $menu->name }}">{{ $menu->name }}</h2>
                    <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-slate-500">
                        {{ $menu->description ?: 'Belum ada deskripsi menu.' }}
                    </p>

                    <div class="mt-3 flex items-center justify-between gap-2">
                        <p class="text-sm font-extrabold text-[#5E432D]">
                            Rp {{ number_format((float) $menu->price, 0, ',', '.') }}
                        </p>
                        <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $available ? 'bg-[#ECFDF5] text-[#059669]' : 'bg-red-50 text-red-500' }}">
                            {{ $available ? 'Stok '.$menu->stock : 'Habis' }}
                        </span>
                    </div>

                    <div class="mt-auto pt-4">
                        <a href="{{ route('admin.menus.edit', $menu) }}"
                           class="inline-flex w-full items-center justify-center gap-1.5 rounded-full border border-[#DBC7B0] bg-white px-4 py-2 text-xs font-semibold text-[#5E432D] transition hover:border-[#B89A79] hover:bg-[#F4EBDF]">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 20h9" />
                                <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z" />
                            </svg>
                            Edit Menu
                        </a>
                    </div>
                </div>
            </article>
        @empty
            <p class="col-span-full rounded-2xl border border-dashed border-[#DBC7B0] bg-white p-10 text-center text-sm text-slate-500">
                Belum ada menu pada kategori ini.
            </p>
        @endforelse
    </div>

    @if ($menus->hasPages())
        <div class="mt-8">
            {{ $menus->links() }}
        </div>
    @endif
@endsection
