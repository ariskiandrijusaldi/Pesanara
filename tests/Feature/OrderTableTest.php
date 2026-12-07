<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTableTest extends TestCase
{
    use RefreshDatabase;

    private function makeMenu(array $overrides = []): Menu
    {
        $category = Category::query()->create([
            'name' => 'Coffee Based',
            'slug' => 'coffee-based',
        ]);

        return Menu::query()->create(array_merge([
            'category_id' => $category->id,
            'name' => 'Americano',
            'price' => 17000,
            'stock' => 10,
            'is_available' => true,
        ], $overrides));
    }

    public function test_self_order_page_accepts_valid_table_number(): void
    {
        $this->get('/pemesanan?meja=7')
            ->assertOk()
            ->assertSee('MEJA')
            ->assertSee('07')
            ->assertSee('value="7"', false);
    }

    public function test_self_order_page_accepts_max_table_number(): void
    {
        $this->get('/pemesanan?meja=19')
            ->assertOk()
            ->assertSee('MEJA')
            ->assertSee('19')
            ->assertSee('value="19"', false);
    }

    public function test_self_order_page_rejects_missing_table_number(): void
    {
        $this->get('/pemesanan')
            ->assertStatus(422)
            ->assertSee('Nomor Meja Tidak Valid');
    }

    public function test_self_order_page_rejects_out_of_range_table_number(): void
    {
        $this->get('/pemesanan?meja=20')
            ->assertStatus(422)
            ->assertSee('Nomor Meja Tidak Valid');
    }

    public function test_self_order_page_rejects_non_numeric_table_number(): void
    {
        $this->get('/pemesanan?meja=1abc')
            ->assertStatus(422)
            ->assertSee('Nomor Meja Tidak Valid');
    }

    public function test_order_is_stored_with_table_number_and_server_side_prices(): void
    {
        $menu = $this->makeMenu(['price' => 20000, 'stock' => 10]);

        $response = $this->postJson('/orders', [
            'table_number' => 3,
            'payment_method' => 'qris',
            'items' => [
                ['menu_id' => $menu->id, 'qty' => 2],
            ],
        ]);

        $response->assertOk()->assertJson(['ok' => true, 'table_number' => 3]);

        $order = Order::query()->with('items')->firstOrFail();

        $this->assertSame(3, $order->table_number);
        $this->assertSame('qris', $order->payment_method);
        $this->assertSame('40000.00', $order->subtotal);
        $this->assertSame('4000.00', $order->tax);
        $this->assertSame('0.00', $order->discount);
        $this->assertSame('44000.00', $order->total);
        $this->assertSame(2, $order->items->first()->qty);
        $this->assertSame('Americano', $order->items->first()->menu_name);
        $this->assertSame(8, $menu->fresh()->stock);
    }

    public function test_order_rejects_invalid_table_number(): void
    {
        $menu = $this->makeMenu();

        $this->postJson('/orders', [
            'table_number' => 20,
            'payment_method' => 'qris',
            'items' => [
                ['menu_id' => $menu->id, 'qty' => 1],
            ],
        ])->assertStatus(422)->assertJsonValidationErrors('table_number');
    }

    public function test_order_rejects_unavailable_menu(): void
    {
        $menu = $this->makeMenu(['is_available' => false]);

        $this->postJson('/orders', [
            'table_number' => 1,
            'payment_method' => 'qris',
            'items' => [
                ['menu_id' => $menu->id, 'qty' => 1],
            ],
        ])->assertStatus(422);
    }
}
