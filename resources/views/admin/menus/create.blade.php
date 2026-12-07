@extends('admin.layouts.app')

@section('title', 'Tambah Menu')

@section('content')
    <div class="mx-auto max-w-4xl">
        <span class="inline-flex items-center rounded-full bg-[#E9D9C7] px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-[#5E432D]">
            Menu Baru
        </span>
        <h1 class="mt-3 text-3xl font-bold tracking-tight text-[#3D2C1E] sm:text-4xl">Tambah Menu</h1>
        <p class="mt-2 max-w-xl text-sm leading-relaxed text-slate-500">
            Lengkapi informasi menu dan unggah foto. Foto akan langsung dipakai pada halaman pemesanan.
        </p>

        @include('admin.menus._form', [
            'menu' => null,
            'action' => route('admin.menus.store'),
            'method' => 'POST',
            'submitLabel' => 'Simpan Menu',
        ])
    </div>
@endsection
