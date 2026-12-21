<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function ownerReport(Request $request): JsonResponse
    {
        $request->validate([
            'period' => ['nullable', 'in:harian,bulanan'],
            'month' => ['nullable', 'date_format:Y-m'],
        ]);
        $today = Carbon::now('Asia/Jakarta')->startOfDay();
        // Kasir mengubah pembayaran menjadi lunas saat pesanan masuk status dapur.
        // Semua transaksi lunas masuk laporan langsung, kecuali yang dibatalkan.
        $successful = fn ($query) => $query->where('payment_status', 'lunas')->where('status', '!=', 'batal');
        $sumForDay = function (Carbon $day) use ($successful): array {
            $start = $day->copy()->timezone('UTC');
            $end = $day->copy()->addDay()->timezone('UTC');
            $row = $successful(Order::query())->where('created_at', '>=', $start)->where('created_at', '<', $end)
                ->selectRaw('COUNT(*) as orders_count, COALESCE(SUM(total), 0) as revenue')->first();

            return ['pesanan' => (int) $row->orders_count, 'omzet' => (float) $row->revenue];
        };

        $monthly = $request->query('period') === 'bulanan';
        $days = [];
        if ($monthly) {
            $monthStart = $request->filled('month')
                ? Carbon::createFromFormat('!Y-m', $request->query('month'), 'Asia/Jakarta')
                : $today->copy()->startOfMonth();
            $monthStart->startOfMonth();
            $monthEnd = $monthStart->copy()->addMonth();
            for ($offset = 0; $offset < $monthStart->daysInMonth; $offset++) {
                $day = $monthStart->copy()->addDays($offset);
                $days[] = ['tanggal' => $day->locale('id')->translatedFormat('d F Y'), 'today' => $day->isSameDay($today)] + $sumForDay($day);
            }
            $current = [
                'pesanan' => array_sum(array_column($days, 'pesanan')),
                'omzet' => array_sum(array_column($days, 'omzet')),
            ];
            $previousStart = $monthStart->copy()->subMonth();
            $previous = $successful(Order::query())
                ->where('created_at', '>=', $previousStart->copy()->timezone('UTC'))
                ->where('created_at', '<', $monthEnd->copy()->subMonth()->timezone('UTC'))
                ->sum('total');
            $change = $previous > 0 ? (($current['omzet'] - $previous) / $previous) * 100 : null;
            $weeks = [];
            foreach (array_chunk($days, 7) as $index => $weekDays) {
                $weeks[] = ['label' => 'Minggu '.($index + 1), 'omzet' => array_sum(array_column($weekDays, 'omzet'))];
            }
        } else {
            for ($offset = 0; $offset < 5; $offset++) {
                $day = $today->copy()->subDays($offset);
                $days[] = ['tanggal' => $day->locale('id')->translatedFormat('l, d F Y'), 'today' => $offset === 0] + $sumForDay($day);
            }
            $yesterday = $sumForDay($today->copy()->subDay());
            $current = $days[0];
            $change = $yesterday['omzet'] > 0 ? (($current['omzet'] - $yesterday['omzet']) / $yesterday['omzet']) * 100 : null;
            $weeks = [];
            for ($offset = 3; $offset >= 0; $offset--) {
                $weekStart = $today->copy()->startOfWeek()->subWeeks($offset);
                $weekEnd = $weekStart->copy()->addWeek();
                $weeks[] = ['label' => $weekStart->locale('id')->translatedFormat('d M'), 'omzet' => (float) $successful(Order::query())
                    ->where('created_at', '>=', $weekStart->copy()->timezone('UTC'))
                    ->where('created_at', '<', $weekEnd->copy()->timezone('UTC'))
                    ->sum('total')];
            }
        }

        return response()->json([
            'omzet' => $current['omzet'], 'pesanan' => $current['pesanan'],
            'rata_rata' => $current['pesanan'] ? $current['omzet'] / $current['pesanan'] : 0,
            'perubahan_persen' => $change, 'rekap' => $days, 'mingguan' => $weeks,
            'period' => $monthly ? 'bulanan' : 'harian',
            'updated_at' => Carbon::now('Asia/Jakarta')->format('H:i:s'),
        ])->header('Cache-Control', 'no-store, private');
    }

    /**
     * Tampilkan halaman self-order dengan nomor meja yang sudah divalidasi server.
     */
    public function create(Request $request): View|Response
    {
        $typeParam = strtolower((string) ($request->query('tipe') ?? $request->query('type') ?? ''));
        $isTakeaway = in_array($typeParam, ['take_away', 'takeaway', 'take-away'], true)
            || strtolower((string) $request->query('meja')) === 'takeaway'
            || strtolower((string) $request->query('meja')) === 'take_away';

        if ($isTakeaway) {
            $tableNumber = null;
            $orderType = 'take_away';
        } else {
            $tableNumber = $this->resolveTableNumber($request->query('meja'));

            if ($tableNumber === null) {
                return response()->view('tampilan.meja-tidak-valid', [
                    'tableCount' => (int) config('cafe.table_count', 19),
                ], 422);
            }

            $orderType = 'dine_in';
        }

        $categories = Category::query()
            ->withCount('menus')
            ->orderBy('id')
            ->get();

        $menus = Menu::query()
            ->with('category')
            ->orderBy('category_id')
            ->orderBy('name')
            ->get();

        return view('tampilan.pemesanan', compact('categories', 'menus', 'tableNumber', 'orderType'));
    }

    /**
     * Simpan pesanan. Nomor meja divalidasi ulang di server, bukan dari hidden input.
     */
    public function store(Request $request): JsonResponse
    {
        $maxTable = (int) config('cafe.table_count', 19);

        if (! $request->has('order_type')) {
            $request->merge([
                'order_type' => $request->filled('table_number') ? 'dine_in' : 'take_away',
            ]);
        }

        $data = $request->validate([
            'order_type' => ['required', 'string', 'in:dine_in,take_away'],
            'table_number' => [
                'nullable',
                'integer',
                'min:1',
                'max:'.$maxTable,
                'required_if:order_type,dine_in',
            ],
            'payment_method' => ['required', 'in:qris,kasir'],
            'note' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1', 'max:50'],
            'items.*.menu_id' => ['required', 'integer', 'distinct', 'exists:menus,id'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $order = DB::transaction(function () use ($data): Order {
            $menus = Menu::query()
                ->whereIn('id', collect($data['items'])->pluck('menu_id'))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotal = 0.0;
            $lines = [];

            foreach ($data['items'] as $item) {
                $menu = $menus->get($item['menu_id']);

                if (! $menu || ! $menu->is_available) {
                    throw ValidationException::withMessages([
                        'items' => 'Salah satu menu tidak tersedia.',
                    ]);
                }

                if ($menu->stock < $item['qty']) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$menu->name} tidak mencukupi.",
                    ]);
                }

                $price = (float) $menu->price;
                $lineTotal = $price * $item['qty'];
                $subtotal += $lineTotal;

                $lines[] = [
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'price' => $price,
                    'qty' => $item['qty'],
                    'line_total' => $lineTotal,
                ];
            }

            $tax = round($subtotal * 0.1, 2);
            $discount = 0;
            $total = max($subtotal + $tax - $discount, 0);

            $status = $data['payment_method'] === 'qris' ? 'verifikasi' : 'pending';

            $order = Order::query()->create([
                'order_code' => $this->generateOrderCode(),
                'table_number' => $data['table_number'] ?? null,
                'order_type' => $data['order_type'],
                'status' => $status,
                'payment_method' => $data['payment_method'],
                'payment_status' => 'unpaid',
                'subtotal' => $subtotal,
                'tax' => $tax,
                'discount' => $discount,
                'total' => $total,
                'note' => $data['note'] ?? null,
            ]);

            $order->items()->createMany($lines);

            foreach ($data['items'] as $item) {
                Menu::query()->whereKey($item['menu_id'])->decrement('stock', $item['qty']);
            }

            return $order;
        });

        return response()->json([
            'ok' => true,
            'order_code' => $order->order_code,
            'table_number' => $order->table_number,
            'total' => (float) $order->total,
            'redirect' => $data['payment_method'] === 'qris'
                ? route('pembayaran-qris', ['order' => $order->order_code])
                : route('pesanan-diterima', ['order' => $order->order_code]),
        ]);
    }

    /**
     * Daftar pesanan untuk monitor kasir (dari database).
     */
    public function index(Request $request): JsonResponse
    {
        $query = Order::query()
            ->with('items')
            ->orderByDesc('created_at');

        if ($request->filled('status')) {
            $status = $request->query('status');
            if ($status === 'verifikasi') {
                $query->whereIn('status', ['pending', 'verifikasi']);
            } else {
                $query->where('status', $status);
            }
        }

        $orders = $query->get();

        return response()->json($orders->map(function ($order) {
            return [
                'order_code' => $order->order_code,
                'table_number' => $order->table_number,
                'status' => $order->status,
                'payment_method' => $order->payment_method,
                'payment_status' => $order->payment_status,
                'subtotal' => (float) $order->subtotal,
                'tax' => (float) $order->tax,
                'discount' => (float) $order->discount,
                'total' => (float) $order->total,
                'note' => $order->note,
                'order_type' => $order->order_type,
                'created_at' => $order->created_at?->toIso8601String() ?? now()->toIso8601String(),
                'items' => $order->items->map(function ($item) {
                    return [
                        'menu_id' => $item->menu_id,
                        'menu_name' => $item->menu_name,
                        'price' => (float) $item->price,
                        'qty' => $item->qty,
                        'line_total' => (float) $item->line_total,
                    ];
                }),
            ];
        }));
    }

    /**
     * Detail satu pesanan untuk kasir.
     */
    public function show(Order $order): JsonResponse
    {
        $order->load('items');

        return response()->json([
            'order_code' => $order->order_code,
            'table_number' => $order->table_number,
            'status' => $order->status,
            'payment_method' => $order->payment_method,
            'payment_status' => $order->payment_status,
            'total' => (float) $order->total,
            'order_type' => $order->order_type,
            'note' => $order->note,
            'created_at' => $order->created_at?->toIso8601String() ?? now()->toIso8601String(),
            'items' => $order->items->map(function ($item) {
                return [
                    'menu_id' => $item->menu_id,
                    'menu_name' => $item->menu_name,
                    'price' => (float) $item->price,
                    'qty' => $item->qty,
                    'line_total' => (float) $item->line_total,
                ];
            }),
        ]);
    }

    /**
     * Update status pesanan (verifikasi -> dapur -> siap -> selesai).
     */
    public function updateStatus(Request $request, Order $order): JsonResponse
    {
        $data = $request->validate([
            'status' => ['required', 'string', 'in:pending,verifikasi,dapur,siap,selesai,batal'],
        ]);

        $updates = ['status' => $data['status']];

        // Jika pesanan diteruskan ke dapur/siap/selesai, pastikan payment_status menjadi lunas
        if (in_array($data['status'], ['dapur', 'siap', 'selesai'], true) && $order->payment_status !== 'lunas') {
            $updates['payment_status'] = 'lunas';
        }

        $order->update($updates);

        return response()->json([
            'ok' => true,
            'order_code' => $order->order_code,
            'status' => $order->status,
            'payment_status' => $order->payment_status,
        ]);
    }

    /**
     * Kasir verifikasi pembayaran QRIS / tunai dari customer.
     */
    public function verifikasiPembayaranKasir(Request $request, Order $order): JsonResponse
    {
        $data = $request->validate([
            'payment_status' => ['required', 'string', 'in:lunas,batal'],
        ]);

        $updates = ['payment_status' => $data['payment_status']];

        if ($data['payment_status'] === 'lunas') {
            $updates['status'] = 'dapur';
        } elseif ($data['payment_status'] === 'batal') {
            $updates['status'] = 'batal';
        }

        $order->update($updates);

        return response()->json([
            'ok' => true,
            'order_code' => $order->order_code,
            'payment_status' => $order->payment_status,
            'status' => $order->status,
        ]);
    }

    /**
     * Customer mengkonfirmasi pembayaran QRIS langsung (tidak perlu verifikasi kasir).
     */
    public function verifikasiPembayaran(Request $request): JsonResponse
    {
        $data = $request->validate([
            'order_code' => ['required', 'string', 'exists:orders,order_code'],
            'payment_status' => ['required', 'string', 'in:lunas,batal'],
        ]);

        $order = Order::query()->where('order_code', $data['order_code'])->first();

        $order->update([
            'payment_status' => $data['payment_status'],
            'status' => $data['payment_status'] === 'lunas' ? 'dapur' : 'pending',
        ]);

        return response()->json([
            'ok' => true,
            'order_code' => $order->order_code,
            'payment_status' => $order->payment_status,
            'status' => $order->status,
        ]);
    }

    /**
     * Validasi parameter ?meja= menjadi angka 1..N. Mengembalikan null jika tidak valid.
     */
    private function resolveTableNumber(mixed $value): ?int
    {
        if (! is_string($value) || ! ctype_digit($value)) {
            return null;
        }

        $number = (int) $value;
        $max = (int) config('cafe.table_count', 19);

        return $number >= 1 && $number <= $max ? $number : null;
    }

    private function generateOrderCode(): string
    {
        return 'HQ-'.now()->format('Ymd').'-'.Str::upper(Str::random(5));
    }
}
