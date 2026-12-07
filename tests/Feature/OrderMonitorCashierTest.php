<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderMonitorCashierTest extends TestCase
{
    use RefreshDatabase;

    private function createMenu(): Menu
    {
        $category = Category::query()->create([
            'name' => 'Signature Coffee',
            'slug' => 'signature-coffee',
        ]);

        return Menu::query()->create([
            'category_id' => $category->id,
            'name' => 'HQ Latte Aren',
            'price' => 22000,
            'stock' => 20,
            'is_available' => true,
        ]);
    }

    public function test_customer_can_place_order_and_it_appears_in_cashier_monitor_api(): void
    {
        $kasir = User::factory()->create(['role' => 'kasir']);
        $menu = $this->createMenu();

        // 1. Customer places an order via QRIS
        $response = $this->postJson(route('orders.store'), [
            'order_type' => 'dine_in',
            'table_number' => 5,
            'payment_method' => 'qris',
            'note' => 'Less sugar',
            'items' => [
                ['menu_id' => $menu->id, 'qty' => 2],
            ],
        ]);

        $response->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('table_number', 5);

        $orderCode = $response->json('order_code');
        $this->assertNotNull($orderCode);

        // 2. Order enters database with status 'verifikasi'
        $order = Order::query()->where('order_code', $orderCode)->firstOrFail();
        $this->assertSame('verifikasi', $order->status);
        $this->assertSame('unpaid', $order->payment_status);
        $this->assertSame('dine_in', $order->order_type);
        $this->assertSame(5, $order->table_number);
        $this->assertSame('44000.00', $order->subtotal);

        // 3. Cashier visits /kasir-order-monitor
        $this->actingAs($kasir)
            ->get(route('kasir-order-monitor'))
            ->assertOk();

        // 4. Cashier fetches orders from /api/orders
        $feed = $this->actingAs($kasir)
            ->getJson(route('api.orders.index'))
            ->assertOk();

        $feed->assertJsonFragment(['order_code' => $orderCode]);
        $feed->assertJsonFragment(['table_number' => 5]);
        $feed->assertJsonFragment(['status' => 'verifikasi']);
    }

    public function test_cashier_can_confirm_order(): void
    {
        $kasir = User::factory()->create(['role' => 'kasir']);
        $menu = $this->createMenu();

        $this->postJson(route('orders.store'), [
            'order_type' => 'dine_in',
            'table_number' => 2,
            'payment_method' => 'kasir',
            'items' => [
                ['menu_id' => $menu->id, 'qty' => 1],
            ],
        ])->assertOk();

        $order = Order::query()->firstOrFail();
        $this->assertSame('pending', $order->status);
        $this->assertSame('unpaid', $order->payment_status);

        // Cashier confirms order payment
        $response = $this->actingAs($kasir)
            ->patchJson(route('api.orders.verifikasi', $order), [
                'payment_status' => 'lunas',
            ]);

        $response->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('payment_status', 'lunas')
            ->assertJsonPath('status', 'dapur');

        $order->refresh();
        $this->assertSame('lunas', $order->payment_status);
        $this->assertSame('dapur', $order->status);
    }

    public function test_cashier_can_advance_order_status_to_siap_and_selesai(): void
    {
        $kasir = User::factory()->create(['role' => 'kasir']);
        $menu = $this->createMenu();

        $this->postJson(route('orders.store'), [
            'order_type' => 'dine_in',
            'table_number' => 3,
            'payment_method' => 'qris',
            'items' => [
                ['menu_id' => $menu->id, 'qty' => 1],
            ],
        ])->assertOk();

        $order = Order::query()->firstOrFail();

        // Kasir konfirmasi ke dapur
        $this->actingAs($kasir)
            ->patchJson(route('api.orders.verifikasi', $order), ['payment_status' => 'lunas'])
            ->assertOk();

        // Kasir ubah status ke siap
        $this->actingAs($kasir)
            ->patchJson(route('api.orders.status', $order), ['status' => 'siap'])
            ->assertOk()
            ->assertJsonPath('status', 'siap');

        $this->assertSame('siap', $order->fresh()->status);

        // Kasir ubah status ke selesai
        $this->actingAs($kasir)
            ->patchJson(route('api.orders.status', $order), ['status' => 'selesai'])
            ->assertOk()
            ->assertJsonPath('status', 'selesai');

        $this->assertSame('selesai', $order->fresh()->status);
    }

    public function test_guest_can_poll_order_status_by_order_code(): void
    {
        $menu = $this->createMenu();

        $createRes = $this->postJson(route('orders.store'), [
            'order_type' => 'dine_in',
            'table_number' => 4,
            'payment_method' => 'qris',
            'items' => [
                ['menu_id' => $menu->id, 'qty' => 1],
            ],
        ]);

        $orderCode = $createRes->json('order_code');

        // Guest polling without login
        $pollRes = $this->getJson(route('api.orders.show', ['order' => $orderCode]));

        $pollRes->assertOk()
            ->assertJsonPath('order_code', $orderCode)
            ->assertJsonPath('status', 'verifikasi')
            ->assertJsonPath('payment_status', 'unpaid');
    }

    public function test_cashier_can_cancel_order(): void
    {
        $kasir = User::factory()->create(['role' => 'kasir']);
        $menu = $this->createMenu();

        $this->postJson(route('orders.store'), [
            'order_type' => 'dine_in',
            'table_number' => 1,
            'payment_method' => 'kasir',
            'items' => [
                ['menu_id' => $menu->id, 'qty' => 1],
            ],
        ])->assertOk();

        $order = Order::query()->firstOrFail();

        $this->actingAs($kasir)
            ->patchJson(route('api.orders.status', $order), ['status' => 'batal'])
            ->assertOk()
            ->assertJsonPath('status', 'batal');

        $this->assertSame('batal', $order->fresh()->status);
    }

    public function test_take_away_page_loads_and_order_can_be_stored_and_processed(): void
    {
        $kasir = User::factory()->create(['role' => 'kasir']);
        $menu = $this->createMenu();

        // 1. Customer opens take away page
        $this->get('/pemesanan?tipe=take_away')
            ->assertOk()
            ->assertSee('Take Away HQ Coffee')
            ->assertSee('Bawa Pulang / Bungkus');

        // 2. Customer places take away order (table_number null)
        $response = $this->postJson(route('orders.store'), [
            'order_type' => 'take_away',
            'table_number' => null,
            'payment_method' => 'kasir',
            'items' => [
                ['menu_id' => $menu->id, 'qty' => 1],
            ],
        ])->assertOk();

        $orderCode = $response->json('order_code');
        $order = Order::query()->where('order_code', $orderCode)->firstOrFail();
        $this->assertSame('take_away', $order->order_type);
        $this->assertNull($order->table_number);

        // 3. Appears in cashier API as take_away
        $feed = $this->actingAs($kasir)->getJson(route('api.orders.index'))->assertOk();
        $feed->assertJsonFragment([
            'order_code' => $orderCode,
            'order_type' => 'take_away',
            'table_number' => null,
        ]);

        // 4. Kasir can verify and advance take away order
        $this->actingAs($kasir)
            ->patchJson(route('api.orders.verifikasi', $order), ['payment_status' => 'lunas'])
            ->assertOk()
            ->assertJsonPath('status', 'dapur');
    }
}
