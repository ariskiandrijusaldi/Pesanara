<?php

use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $categories = Category::query()
        ->with(['menus' => fn ($query) => $query->orderBy('name')])
        ->orderBy('id')
        ->get();

    $favoriteMenus = Menu::query()
        ->with('category')
        ->withSum(['orderItems as total_sold' => function ($query) {
            $query->whereHas('order', function ($orderQuery) {
                $orderQuery->where('status', '!=', 'batal');
            });
        }], 'qty')
        ->orderByDesc('is_available')
        ->orderByRaw('COALESCE(total_sold, 0) DESC')
        ->orderBy('id')
        ->take(5)
        ->get();

    return view('tampilan.landing', compact('categories', 'favoriteMenus'));
})->name('landing');

Route::get('/landing', function () {
    return redirect()->route('landing');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store']);
});

Route::post('/logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');

Route::get('/dashboard', [AuthController::class, 'dashboard'])->middleware('auth')->name('dashboard');

Route::get('/pemesanan', [OrderController::class, 'create'])->name('pemesanan');

Route::post('/orders', [OrderController::class, 'store'])
    ->middleware('throttle:20,1')
    ->name('orders.store');

Route::get('/qris-instan', function () {
    $categories = Category::query()
        ->withCount('menus')
        ->orderBy('id')
        ->get();

    $menus = Menu::query()
        ->with('category')
        ->orderBy('category_id')
        ->orderBy('name')
        ->get();

    return view('tampilan.qris-instan', compact('categories', 'menus'));
})->name('qris-instan');

Route::get('/pembayaran-qris', function (Request $request) {
    $request->validate(['order' => ['nullable', 'string', 'max:32']]);

    $order = $request->filled('order')
        ? Order::query()->with('items')->where('order_code', $request->query('order'))->firstOrFail()
        : null;

    return view('tampilan.pembayaran-qris', compact('order'));
})->name('pembayaran-qris');

Route::get('/pesanan/{order}', function (Order $order) {
    $order->load('items.menu');

    return view('tampilan.pesanan-diterima', compact('order'));
})->name('pesanan-diterima');

Route::post('/pembayaran/verifikasi', [OrderController::class, 'verifikasiPembayaran'])->name('api.pembayaran.verifikasi');

Route::get('/api/catalog', [MenuController::class, 'catalog'])->name('api.catalog');

Route::middleware(['auth', 'role:kasir,owner'])->group(function () {
    Route::get('/stok-menu', [MenuController::class, 'stock'])->name('stok-menu');
    Route::patch('/api/menus/{menu}/inventory', [MenuController::class, 'updateInventory'])->name('api.menus.inventory');
});

Route::middleware(['auth', 'role:owner'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/menus', [MenuController::class, 'index'])->name('menus.index');
});

Route::middleware(['auth', 'role:kasir,owner'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/menus/create', [MenuController::class, 'create'])->name('menus.create');
    Route::post('/menus', [MenuController::class, 'store'])->name('menus.store');
    Route::get('/menus/{menu}/edit', [MenuController::class, 'edit'])->name('menus.edit');
    Route::put('/menus/{menu}', [MenuController::class, 'update'])->name('menus.update');
    Route::delete('/menus/{menu}', [MenuController::class, 'destroy'])->name('menus.destroy');
    Route::post('/categories', [MenuController::class, 'storeCategory'])->name('categories.store');
});

Route::middleware(['auth', 'role:kasir'])->group(function () {
    Route::get('/kasir-order-monitor', function () {
        return view('tampilan.kasir-order-monitor');
    })->name('kasir-order-monitor');

    Route::get('/api/orders', [OrderController::class, 'index'])->name('api.orders.index');
    Route::patch('/api/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('api.orders.status');
    Route::patch('/api/orders/{order}/verifikasi', [OrderController::class, 'verifikasiPembayaranKasir'])->name('api.orders.verifikasi');
});

Route::get('/api/orders/{order}', [OrderController::class, 'show'])->name('api.orders.show');

Route::middleware(['auth', 'role:owner'])->get('/laporan-penjualan', function () {
    return view('tampilan.laporan-penjualan');
})->name('laporan-penjualan');

Route::middleware(['auth', 'role:owner'])->get('/api/owner/laporan', [OrderController::class, 'ownerReport'])
    ->name('api.owner.laporan');
