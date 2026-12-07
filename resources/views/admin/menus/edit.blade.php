@extends('admin.layouts.app')

@section('title', 'Edit Menu')

@section('content')
    <div class="mx-auto max-w-4xl">
        <span class="inline-flex items-center rounded-full bg-[#E9D9C7] px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-[#5E432D]">
            Edit Menu
        </span>
        <h1 class="mt-3 text-3xl font-bold tracking-tight text-[#3D2C1E] sm:text-4xl">{{ $menu->name }}</h1>
        <p class="mt-2 max-w-xl text-sm leading-relaxed text-slate-500">
            Perbarui informasi menu atau ganti fotonya. Foto lama otomatis dihapus saat foto baru diunggah.
        </p>

        @include('admin.menus._form', [
            'menu' => $menu,
            'action' => route('admin.menus.update', $menu),
            'method' => 'PUT',
            'submitLabel' => 'Simpan Perubahan',
        ])
    </div>
@endsection
