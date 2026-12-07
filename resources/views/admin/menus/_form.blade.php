@php
    $currentImage = $menu?->image_url ?? asset('images/no-image.png');
    $currentFileName = $menu?->image;
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="mt-6 grid gap-6 lg:grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)]">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    @if ($errors->any())
        <div class="lg:col-span-2 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            Periksa kembali data yang dimasukkan. Ada kolom yang belum valid.
        </div>
    @endif

    <section class="rounded-3xl border border-[#E9D9C7] bg-white p-5 shadow-sm sm:p-6">
        <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500">Foto Menu</h2>

        <div class="relative mt-4 aspect-square w-full overflow-hidden rounded-2xl border border-[#DBC7B0] bg-[#F4EBDF]">
            <img id="image-preview"
                 src="{{ $currentImage }}"
                 alt="Preview foto {{ $menu?->name ?? 'menu baru' }}"
                 class="h-full w-full object-cover"
                 onerror="this.onerror=null;this.src='{{ asset('images/no-image.png') }}'">
        </div>

        <p id="image-filename" class="mt-3 truncate text-xs text-slate-500">
            @if ($currentFileName)
                File saat ini: <span class="font-semibold text-[#3D2C1E]">{{ $currentFileName }}</span>
            @else
                Belum ada foto. Gambar default akan digunakan.
            @endif
        </p>

        <label for="image-input" class="mt-4 block text-sm font-semibold text-[#3D2C1E]">Pilih Foto Baru</label>
        <input id="image-input"
               name="image"
               type="file"
               accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
               class="mt-2 block w-full cursor-pointer rounded-xl border border-[#DBC7B0] bg-white px-3 py-2.5 text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-[#F4EBDF] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#5E432D] hover:file:bg-[#E9D9C7]">
        <p class="mt-2 text-[11px] leading-relaxed text-slate-500">
            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB. Nama file otomatis diubah menjadi slug + timestamp.
        </p>
        @error('image')
            <p class="mt-2 text-xs font-semibold text-red-500">{{ $message }}</p>
        @enderror
    </section>

    <section class="rounded-3xl border border-[#E9D9C7] bg-white p-5 shadow-sm sm:p-6">
        <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500">Informasi Menu</h2>

        <div class="mt-4 space-y-4">
            <div>
                <label for="name" class="block text-sm font-semibold text-[#3D2C1E]">Nama Menu</label>
                <input id="name" name="name" type="text" value="{{ old('name', $menu?->name) }}" required
                       class="mt-1.5 w-full rounded-xl border border-[#DBC7B0] bg-white px-4 py-2.5 text-sm text-[#3D2C1E] focus:border-[#7C593C] focus:outline-none focus:ring-2 focus:ring-[#7C593C]/20">
                @error('name')
                    <p class="mt-1.5 text-xs font-semibold text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="category_id" class="block text-sm font-semibold text-[#3D2C1E]">Kategori</label>
                <select id="category_id" name="category_id" required
                        class="mt-1.5 w-full rounded-xl border border-[#DBC7B0] bg-white px-4 py-2.5 text-sm text-[#3D2C1E] focus:border-[#7C593C] focus:outline-none focus:ring-2 focus:ring-[#7C593C]/20">
                    <option value="" disabled @selected(old('category_id', $menu?->category_id) === null)>Pilih kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((int) old('category_id', $menu?->category_id) === $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="mt-1.5 text-xs font-semibold text-red-500">{{ $message }}</p>
                @enderror
                <details class="mt-2 rounded-xl border border-[#E9D9C7] bg-[#FAFAFC] p-3">
                    <summary class="cursor-pointer text-xs font-semibold text-[#5E432D]">+ Tambah kategori baru</summary>
                    <div id="category-create-form" data-url="{{ route('admin.categories.store') }}" data-token="{{ csrf_token() }}" class="mt-3 flex flex-col gap-2 sm:flex-row">
                        <input name="category_name" type="text" maxlength="255" placeholder="Nama kategori"
                               class="min-w-0 flex-1 rounded-lg border border-[#DBC7B0] bg-white px-3 py-2 text-sm text-[#3D2C1E] focus:outline-none focus:ring-2 focus:ring-[#7C593C]/20">
                        <button type="button" class="rounded-lg bg-[#7C593C] px-4 py-2 text-xs font-semibold text-white hover:bg-[#5E432D]">Tambah</button>
                    </div>
                    <p id="category-feedback" class="mt-2 hidden text-xs font-semibold" role="status" aria-live="polite"></p>
                </details>
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-[#3D2C1E]">Deskripsi</label>
                <textarea id="description" name="description" rows="3"
                          class="mt-1.5 w-full resize-none rounded-xl border border-[#DBC7B0] bg-white px-4 py-2.5 text-sm text-[#3D2C1E] focus:border-[#7C593C] focus:outline-none focus:ring-2 focus:ring-[#7C593C]/20">{{ old('description', $menu?->description) }}</textarea>
                @error('description')
                    <p class="mt-1.5 text-xs font-semibold text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="price" class="block text-sm font-semibold text-[#3D2C1E]">Harga (Rp)</label>
                    <input id="price" name="price" type="number" min="0.01" step="0.01" value="{{ old('price', $menu?->price) }}" required
                           class="mt-1.5 w-full rounded-xl border border-[#DBC7B0] bg-white px-4 py-2.5 text-sm text-[#3D2C1E] focus:border-[#7C593C] focus:outline-none focus:ring-2 focus:ring-[#7C593C]/20">
                    @error('price')
                        <p class="mt-1.5 text-xs font-semibold text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="stock" class="block text-sm font-semibold text-[#3D2C1E]">Stok</label>
                    <input id="stock" name="stock" type="number" min="0" step="1" value="{{ old('stock', $menu?->stock ?? 0) }}" required
                           class="mt-1.5 w-full rounded-xl border border-[#DBC7B0] bg-white px-4 py-2.5 text-sm text-[#3D2C1E] focus:border-[#7C593C] focus:outline-none focus:ring-2 focus:ring-[#7C593C]/20">
                    @error('stock')
                        <p class="mt-1.5 text-xs font-semibold text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <label class="flex items-center gap-3 rounded-xl border border-[#DBC7B0] bg-[#FAFAFC] px-4 py-3">
                <input type="hidden" name="is_available" value="0">
                <input id="is_available" name="is_available" type="checkbox" value="1"
                       @checked(old('is_available', $menu?->is_available ?? true))
                       class="h-4 w-4 rounded border-[#B89A79] text-[#5E432D] focus:ring-[#7C593C]/30">
                <span class="text-sm font-semibold text-[#3D2C1E]">Tersedia untuk dipesan</span>
            </label>
        </div>

        <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
            <a href="{{ auth()->user()->role === 'owner' ? route('admin.menus.index') : route('stok-menu') }}"
               class="inline-flex items-center justify-center rounded-full border border-[#DBC7B0] bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-[#F4EBDF]">
                Batal
            </a>
            <button type="submit" id="menu-submit-button" data-label="{{ $submitLabel }}"
                    class="inline-flex items-center justify-center rounded-full bg-[#7C593C] px-6 py-2.5 text-sm font-semibold text-white shadow-md shadow-[#7C593C]/25 transition hover:bg-[#5E432D]">
                {{ $submitLabel }}
            </button>
        </div>
        <p id="menu-form-feedback" class="mt-3 hidden text-sm font-semibold" role="status" aria-live="polite"></p>
    </section>
</form>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const input = document.getElementById('image-input');
            const preview = document.getElementById('image-preview');
            const fileName = document.getElementById('image-filename');

            if (!input || !preview) return;

            input.addEventListener('change', function () {
                const file = input.files && input.files[0];

                if (!file) return;

                preview.src = URL.createObjectURL(file);
                preview.onerror = function () {
                    this.onerror = null;
                    this.src = @json(asset('images/no-image.png'));
                };

                if (fileName) {
                    fileName.textContent = 'File baru: ' + file.name;
                }
            });

            const categoryForm = document.getElementById('category-create-form');
            const categoryFeedback = document.getElementById('category-feedback');
            categoryForm?.querySelector('button')?.addEventListener('click', async function () {
                const submit = this;
                const nameInput = categoryForm.querySelector('input[name="category_name"]');
                nameInput.setCustomValidity(nameInput.value.trim() ? '' : 'Masukkan nama kategori.');
                if (!nameInput.reportValidity()) return;
                nameInput.setCustomValidity('');
                submit.disabled = true;
                submit.textContent = 'Menyimpan…';
                try {
                    const response = await fetch(categoryForm.dataset.url, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': categoryForm.dataset.token },
                        body: JSON.stringify({ name: nameInput.value }),
                    });
                    const payload = await response.json();
                    if (!response.ok) throw new Error(payload.errors?.name?.[0] || payload.message || 'Kategori gagal disimpan.');
                    const option = new Option(payload.category.name, payload.category.id, true, true);
                    document.getElementById('category_id').add(option);
                    nameInput.value = '';
                    categoryFeedback.textContent = 'Kategori berhasil ditambahkan dan dipilih.';
                    categoryFeedback.className = 'mt-2 text-xs font-semibold text-emerald-700';
                } catch (error) {
                    categoryFeedback.textContent = error.message || 'Koneksi gagal. Coba lagi.';
                    categoryFeedback.className = 'mt-2 text-xs font-semibold text-red-600';
                } finally {
                    submit.disabled = false;
                    submit.textContent = 'Tambah';
                }
            });

            const menuForm = document.querySelector('form[enctype="multipart/form-data"]');
            menuForm?.addEventListener('submit', async function (event) {
                event.preventDefault();
                const button = document.getElementById('menu-submit-button');
                const feedback = document.getElementById('menu-form-feedback');
                const originalLabel = button.dataset.label;
                if (button) {
                    button.disabled = true;
                    button.textContent = 'Menyimpan…';
                }
                feedback.textContent = 'Menyimpan menu…';
                feedback.className = 'mt-3 text-sm font-semibold text-slate-500';
                try {
                    const response = await fetch(menuForm.action, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        body: new FormData(menuForm),
                    });
                    let payload;
                    try {
                        payload = await response.json();
                    } catch {
                        throw new Error('Koneksi gagal. Periksa jaringan lalu coba simpan kembali.');
                    }
                    if (!response.ok) {
                        const firstError = Object.values(payload.errors || {}).flat()[0];
                        throw new Error(firstError || payload.message || 'Menu gagal disimpan.');
                    }
                    feedback.textContent = payload.message;
                    feedback.className = 'mt-3 text-sm font-semibold text-emerald-700';
                    window.location.assign(payload.redirect);
                } catch (error) {
                    feedback.textContent = error.message || 'Koneksi gagal. Coba lagi.';
                    feedback.className = 'mt-3 text-sm font-semibold text-red-600';
                    if (button) {
                        button.disabled = false;
                        button.textContent = originalLabel;
                    }
                }
            });
        });
    </script>
@endpush
