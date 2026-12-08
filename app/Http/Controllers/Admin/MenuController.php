<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use App\Services\CloudinaryUploader;

class MenuController extends Controller
{
    /**
     * Daftar menu untuk dashboard admin/owner.
     */
    public function index(Request $request): View
    {
        $categoryId = $request->integer('category');

        $categories = Category::query()
            ->withCount('menus')
            ->orderBy('id')
            ->get();

        $menus = Menu::query()
            ->with('category')
            ->when($categoryId > 0, fn ($query) => $query->where('category_id', $categoryId))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('admin.menus.index', compact('menus', 'categories', 'categoryId'));
    }

    /**
     * Halaman kelola stok menu untuk kasir/owner.
     */
    public function stock(): View
    {
        $menus = Menu::query()
            ->with('category')
            ->orderByRaw('CASE WHEN stock <= 0 THEN 0 ELSE 1 END')
            ->orderBy('category_id')
            ->orderBy('name')
            ->get();

        $categories = Category::query()
            ->withCount('menus')
            ->orderBy('id')
            ->get();

        $totalCatalog = $menus->count();

        return view('tampilan.stok-menu', compact('menus', 'categories', 'totalCatalog'));
    }

    public function create(): View
    {
        return view('admin.menus.create', [
            'categories' => Category::query()->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $data = $this->validatedData($request);
        $data['image'] = $this->storeImage($request);

        Menu::query()->create($data);

        $message = 'Menu berhasil ditambahkan.';

        if ($request->expectsJson()) {
            $request->session()->flash('status', $message);

            return response()->json(['ok' => true, 'message' => $message, 'redirect' => route($this->menuRoute($request))]);
        }

        return $this->menuRedirect($request, $message);
    }

    public function edit(Menu $menu): View
    {
        return view('admin.menus.edit', [
            'menu' => $menu->load('category'),
            'categories' => Category::query()->orderBy('id')->get(),
        ]);
    }

    public function update(Request $request, Menu $menu): RedirectResponse|JsonResponse
    {
        $data = $this->validatedData($request);
        $newImage = $this->storeImage($request);
        $oldImage = null;

        if ($newImage !== null) {
            $oldImage = $menu->getRawOriginal('image');
            $data['image'] = $newImage;
        }

        $menu->update($data);

        // Hapus gambar lama hanya setelah update database berhasil.
        if ($oldImage !== null) {
            $this->deleteImage($oldImage);
        }

        $message = 'Menu berhasil diperbarui.';

        if ($request->expectsJson()) {
            $request->session()->flash('status', $message);

            return response()->json(['ok' => true, 'message' => $message, 'redirect' => route($this->menuRoute($request))]);
        }

        return $this->menuRedirect($request, $message);
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $image = $menu->getRawOriginal('image');
        $menu->delete();
        $this->deleteImage($image);

        return redirect()->route('stok-menu')->with('status', 'Menu berhasil dihapus.');
    }

    /** Simpan perubahan stok dan ketersediaan dari kontrol inventaris kasir. */
    public function updateInventory(Request $request, Menu $menu): JsonResponse
    {
        $data = $request->validate([
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'is_available' => ['required', 'boolean'],
        ]);

        $menu->update($data);

        return response()->json(['ok' => true, 'stock' => $menu->stock, 'is_available' => $menu->is_available]);
    }

    /** Katalog bersama untuk memperbarui halaman pelanggan yang sedang terbuka. */
    public function catalog(): JsonResponse
    {
        $categories = Category::query()->withCount('menus')->orderBy('id')->get();
        $menus = Menu::query()->with('category')->orderBy('category_id')->orderBy('name')->get();

        return response()->json([
            'categories' => $categories->map(fn (Category $category) => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'menus_count' => $category->menus_count,
            ]),
            'menus' => $menus->map(fn (Menu $menu) => [
                'id' => $menu->id,
                'name' => $menu->name,
                'description' => $menu->description,
                'price' => (float) $menu->price,
                'image_url' => $menu->image_url,
                'stock' => $menu->stock,
                'is_available' => $menu->is_available,
                'category' => $menu->category ? [
                    'id' => $menu->category->id,
                    'name' => $menu->category->name,
                    'slug' => $menu->category->slug,
                ] : null,
            ]),
        ]);
    }

    /** Tambah kategori dari formulir menu tanpa kehilangan isian yang sedang dibuat. */
    public function storeCategory(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', function ($attribute, $value, $fail) {
                $exists = Category::query()->whereRaw('LOWER(name) = ?', [mb_strtolower(trim($value))])->exists();
                if ($exists) {
                    $fail('Nama kategori sudah digunakan.');
                }
            }],
        ]);

        $baseSlug = Str::slug($data['name']);
        $baseSlug = $baseSlug !== '' ? $baseSlug : 'kategori';
        $slug = $baseSlug;
        $suffix = 2;
        while (Category::query()->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$suffix++;
        }

        $category = Category::query()->create(['name' => trim($data['name']), 'slug' => $slug]);

        return response()->json(['ok' => true, 'category' => $category]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255', function ($attribute, $value, $fail) use ($request) {
                $query = Menu::query()->whereRaw('LOWER(name) = ?', [mb_strtolower(trim($value))]);
                if ($request->route('menu') instanceof Menu) {
                    $query->where('id', '!=', $request->route('menu')->getKey());
                }
                if ($query->exists()) {
                    $fail('Nama menu sudah digunakan.');
                }
            }],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'gt:0', 'max:99999999'],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'is_available' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $data['is_available'] = $request->boolean('is_available');
        $data['name'] = trim($data['name']);

        return $data;
    }

    private function menuRedirect(Request $request, string $message): RedirectResponse
    {
        return redirect()->route($this->menuRoute($request))->with('status', $message);
    }

    private function menuRoute(Request $request): string
    {
        return $request->user()?->role === 'kasir' ? 'stok-menu' : 'admin.menus.index';
    }

    private function storeImage(Request $request): ?string
{
    if (! $request->hasFile('image')) {
        return null;
    }

    $file = $request->file('image');
    $baseName = Str::slug(
        pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
        '_'
    );
    $baseName = $baseName !== '' ? $baseName : 'menu';
    $extension = strtolower($file->getClientOriginalExtension());
    $timestamp = now()->timestamp;

    // Jalur utama: penyimpanan eksternal (dipakai di Vercel).
    if (CloudinaryUploader::enabled()) {
        try {
            return (new CloudinaryUploader())->upload($file, "{$baseName}_{$timestamp}");
        } catch (\Throwable $e) {
            report($e);

            throw ValidationException::withMessages([
                'image' => 'Gambar gagal diunggah. Coba lagi, atau simpan menu tanpa gambar.',
            ]);
        }
    }

    // Jalur lama: simpan ke public/images/menu (untuk localhost).
    $directory = public_path('images/menu');

    try {
        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $fileName = "{$baseName}_{$timestamp}.{$extension}";
        $suffix = 1;

        while (is_file($directory.DIRECTORY_SEPARATOR.$fileName)) {
            $fileName = "{$baseName}_{$timestamp}_{$suffix}.{$extension}";
            $suffix++;
        }

        $file->move($directory, $fileName);
    } catch (\Throwable $e) {
        report($e);

        throw ValidationException::withMessages([
            'image' => 'Gambar tidak dapat disimpan di server ini. Simpan menu tanpa gambar atau hubungi admin.',
        ]);
    }

    return $fileName;
}

private function deleteImage(?string $fileName): void
{
    $fileName = trim((string) $fileName);

    if ($fileName === '') {
        return;
    }

    // Gambar di penyimpanan eksternal.
    if (preg_match('#^https?://#i', $fileName)) {
        if (CloudinaryUploader::enabled()) {
            try {
                (new CloudinaryUploader())->deleteByUrl($fileName);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return;
    }

    // Gambar lama di public/images/menu.
    $path = public_path('images/menu/'.basename($fileName));

    if (is_file($path) && ! @unlink($path)) {
        report(new \RuntimeException('Gagal menghapus file gambar: '.basename($fileName)));
    }
}
}